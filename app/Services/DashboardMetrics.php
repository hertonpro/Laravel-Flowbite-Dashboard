<?php

namespace App\Services;

use App\Models\Analytics\ContentStat;
use App\Models\Analytics\PageView;
use App\Models\Award;
use App\Models\Blog;
use App\Models\Contact;
use App\Models\Realization;
use App\Models\Solution;
use Carbon\CarbonImmutable;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Chiffres du tableau de bord : audience du site public (hors admin et robots),
 * contacts reçus et état du contenu.
 */
class DashboardMetrics
{
    public const PERIODS = [7, 30, 90];

    /** Noms lisibles des pages du site. */
    private const PAGE_LABELS = [
        '/' => 'Accueil',
        '/infra' => 'Infrastructures',
        '/networks' => 'Réseaux',
        '/phone' => 'Téléphonie',
        '/security' => 'Smart security',
        '/cloud' => 'Cloud',
        '/development' => 'Développement',
        '/a-propos' => 'À propos',
        '/communaute' => 'Communauté',
        '/contact' => 'Contact',
        '/realizations' => 'Réalisations',
        '/nos-solutions' => 'Nos solutions',
        '/blog' => 'Blog',
        '/solutions/smart-mining' => 'Smart Mining',
    ];

    public function for(int $days): array
    {
        $days = in_array($days, self::PERIODS, true) ? $days : 30;

        $data = Cache::remember("dashboard_metrics_{$days}", 300, fn () => $this->compute($days));

        // L'état des messages change dès qu'on en ouvre un : jamais mis en cache.
        $data['kpis']['contacts']['unread'] = Contact::where('status', 'new')->count();
        $data['recent_contacts'] = Contact::latest()->limit(5)->get();

        return $data;
    }

    private function compute(int $days): array
    {
        $end = CarbonImmutable::now();
        $start = $end->subDays($days - 1)->startOfDay();
        $prevStart = $start->subDays($days);
        $prevEnd = $start->subSecond();

        $current = $this->totals($start, $end);
        $previous = $this->totals($prevStart, $prevEnd);

        $newContacts = Contact::whereBetween('created_at', [$start, $end])->count();
        $prevContacts = Contact::whereBetween('created_at', [$prevStart, $prevEnd])->count();

        return [
            'days' => $days,
            'start' => $start,
            'end' => $end,
            'kpis' => [
                'visitors' => ['value' => $current['visitors'], 'delta' => $this->delta($current['visitors'], $previous['visitors'])],
                'views' => ['value' => $current['views'], 'delta' => $this->delta($current['views'], $previous['views'])],
                'pages_per_visitor' => [
                    'value' => $current['visitors'] ? round($current['views'] / $current['visitors'], 1) : 0,
                    'delta' => null,
                ],
                'contacts' => [
                    'value' => $newContacts,
                    'delta' => $this->delta($newContacts, $prevContacts),
                ],
            ],
            'daily' => $this->daily($start, $end),
            'top_pages' => $this->topPages($start, $end),
            'sources' => $this->sources($start, $end),
            'devices' => $this->devices($start, $end),
            'top_posts' => $this->topPosts($start, $end),
            'content' => [
                ['label' => 'Articles publiés', 'value' => Blog::published()->count(), 'extra' => Blog::where('status', 'draft')->count() . ' brouillon(s)', 'route' => 'admin.blogs.index', 'can' => 'view blogs'],
                ['label' => 'Solutions', 'value' => Solution::active()->count(), 'extra' => null, 'route' => 'admin.solutions.index', 'can' => 'view solutions'],
                ['label' => 'Réalisations', 'value' => Realization::active()->count(), 'extra' => Realization::active()->whereNull('image')->count() . ' sans photo', 'route' => 'admin.realizations.index', 'can' => 'view realizations'],
                ['label' => 'Reconnaissances', 'value' => Award::active()->count(), 'extra' => null, 'route' => 'admin.awards.index', 'can' => 'view awards'],
                ['label' => 'Logos clients', 'value' => count(glob(public_path('images/clients/*.{webp,png,jpg,jpeg}'), GLOB_BRACE) ?: []), 'extra' => null, 'route' => null, 'can' => null],
            ],
        ];
    }

    /** Vues de pages du site public uniquement (sans admin, connexion, Livewire ni robots). */
    private function publicViews(): Builder
    {
        $query = PageView::query();

        foreach (['/admin', '/livewire', '/login', '/logout', '/register', '/password', '/test-', '/analytics', '/settings', '/dashboard'] as $path) {
            $query->where('url', 'not like', '%' . $path . '%');
        }

        return $query->where(function ($q) {
            $q->whereNull('user_agent')->orWhere(function ($q) {
                foreach (['bot', 'crawl', 'spider', 'slurp', 'Lighthouse', 'PageSpeed', 'Headless', 'curl', 'Wget', 'python'] as $needle) {
                    $q->where('user_agent', 'not like', '%' . $needle . '%');
                }
            });
        });
    }

    private function totals($from, $to): array
    {
        $base = fn () => $this->publicViews()->whereBetween('visited_at', [$from, $to]);

        return [
            'views' => $base()->count(),
            'visitors' => $base()->distinct('ip_address')->count('ip_address'),
        ];
    }

    private function delta(int|float $current, int|float $previous): ?float
    {
        if ($previous == 0) {
            return $current > 0 ? null : 0.0; // pas de base de comparaison
        }

        return round(($current - $previous) / $previous * 100, 1);
    }

    /** Une ligne par jour, jours sans visite inclus (valeur 0). */
    private function daily($from, $to): array
    {
        $rows = $this->publicViews()
            ->whereBetween('visited_at', [$from, $to])
            ->selectRaw('DATE(visited_at) as day, COUNT(*) as views, COUNT(DISTINCT ip_address) as visitors')
            ->groupBy('day')
            ->get()
            ->keyBy(fn ($r) => (string) $r->day);

        return collect(CarbonPeriod::create($from->startOfDay(), $to->startOfDay()))
            ->map(function ($date) use ($rows) {
                $key = $date->format('Y-m-d');

                return [
                    'date' => $key,
                    'label' => $date->translatedFormat('d M'),
                    'long' => $date->translatedFormat('l d F'),
                    'visitors' => (int) ($rows[$key]->visitors ?? 0),
                    'views' => (int) ($rows[$key]->views ?? 0),
                ];
            })
            ->values()
            ->all();
    }

    private function topPages($from, $to, int $limit = 8): array
    {
        return $this->publicViews()
            ->whereBetween('visited_at', [$from, $to])
            ->select('url', DB::raw('COUNT(*) as views'))
            ->groupBy('url')
            ->get()
            // Regroupe les URL qui ne diffèrent que par l'hôte (127.0.0.1, www, https…)
            ->groupBy(fn ($row) => $this->pathOf($row->url))
            ->map(fn (Collection $rows, string $path) => [
                'label' => $this->pageLabel($path),
                'path' => $path,
                'value' => (int) $rows->sum('views'),
            ])
            ->sortByDesc('value')
            ->take($limit)
            ->values()
            ->all();
    }

    /** D'où viennent les visiteurs : référent externe, ou « Accès direct ». La navigation interne est ignorée. */
    private function sources($from, $to): array
    {
        $ownHosts = collect([parse_url(config('app.url'), PHP_URL_HOST), request()->getHost(), 'herton.pro', 'www.herton.pro'])
            ->filter()->map(fn ($h) => Str::lower($h))->unique()->all();

        return $this->publicViews()
            ->whereBetween('visited_at', [$from, $to])
            ->select('referer', 'ip_address')
            ->get()
            ->map(function ($row) use ($ownHosts) {
                $host = Str::lower((string) parse_url((string) $row->referer, PHP_URL_HOST));

                if ($host === '') {
                    return ['source' => 'Accès direct', 'ip' => $row->ip_address];
                }
                if (in_array($host, $ownHosts, true) || in_array($host, ['127.0.0.1', 'localhost'], true)) {
                    return null; // clic d'une page du site vers une autre
                }

                return ['source' => $this->sourceLabel($host), 'ip' => $row->ip_address];
            })
            ->filter()
            ->unique(fn ($r) => $r['source'] . '|' . $r['ip'])   // visiteurs uniques par source
            ->countBy('source')
            ->sortDesc()
            ->take(6)
            ->map(fn ($count, $label) => ['label' => $label, 'value' => $count])
            ->values()
            ->all();
    }

    private function devices($from, $to): array
    {
        $counts = ['Mobile' => 0, 'Ordinateur' => 0, 'Tablette' => 0];

        $this->publicViews()
            ->whereBetween('visited_at', [$from, $to])
            ->select('ip_address', 'user_agent')
            ->distinct()
            ->get()
            ->unique('ip_address')
            ->each(function ($row) use (&$counts) {
                $ua = (string) $row->user_agent;
                $type = match (true) {
                    (bool) preg_match('/iPad|Tablet|PlayBook|Silk|(Android(?!.*Mobile))/i', $ua) => 'Tablette',
                    (bool) preg_match('/Mobile|iPhone|iPod|Android|BlackBerry|Opera Mini|IEMobile/i', $ua) => 'Mobile',
                    default => 'Ordinateur',
                };
                $counts[$type]++;
            });

        arsort($counts);

        return collect($counts)->map(fn ($v, $k) => ['label' => $k, 'value' => $v])->values()->all();
    }

    /** Articles les plus lus sur la période (lectures comptées sur /blog/{slug}). */
    private function topPosts($from, $to): array
    {
        $stats = ContentStat::where('model_type', Blog::class)
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->select('model_id', DB::raw('SUM(views) as views'))
            ->groupBy('model_id')
            ->orderByDesc('views')
            ->limit(5)
            ->get();

        $titles = Blog::whereIn('id', $stats->pluck('model_id'))->pluck('title', 'id');

        return $stats->filter(fn ($s) => isset($titles[$s->model_id]))
            ->map(fn ($s) => ['label' => $titles[$s->model_id], 'value' => (int) $s->views])
            ->values()
            ->all();
    }

    private function pathOf(string $url): string
    {
        $path = '/' . trim((string) parse_url($url, PHP_URL_PATH), '/');

        return $path === '' ? '/' : $path;
    }

    private function pageLabel(string $path): string
    {
        if (isset(self::PAGE_LABELS[$path])) {
            return self::PAGE_LABELS[$path];
        }
        if (Str::startsWith($path, '/blog/')) {
            return 'Article : ' . Str::of($path)->after('/blog/')->replace('-', ' ')->ucfirst()->limit(40);
        }
        if (Str::startsWith($path, '/realizations/')) {
            return 'Projet : ' . Str::of($path)->after('/realizations/')->replace('-', ' ')->ucfirst()->limit(40);
        }

        return $path;
    }

    private function sourceLabel(string $host): string
    {
        $host = preg_replace('/^(www\.|m\.|l\.|lm\.)/', '', $host);

        return match (true) {
            str_contains($host, 'google') => 'Google',
            str_contains($host, 'bing') => 'Bing',
            str_contains($host, 'facebook') || $host === 'fb.com' => 'Facebook',
            str_contains($host, 'instagram') => 'Instagram',
            str_contains($host, 'linkedin') || $host === 'lnkd.in' => 'LinkedIn',
            str_contains($host, 'whatsapp') || $host === 'wa.me' => 'WhatsApp',
            in_array($host, ['t.co', 'twitter.com', 'x.com'], true) => 'X (Twitter)',
            str_contains($host, 'youtube') => 'YouTube',
            default => $host,
        };
    }
}
