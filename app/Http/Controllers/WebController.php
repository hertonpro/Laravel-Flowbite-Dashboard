<?php

namespace App\Http\Controllers;

use App\Models\Award;
use App\Models\Blog;
use App\Models\Realization;
use App\Models\Solution;

class WebController extends Controller
{
    public function home()
    {
        return view('public.home');
    }

    public function infra()
    {
        return view('public.infrastructure');
    }

    public function networks()
    {
        return view('public.networks');
    }

    public function phone()
    {
        return view('public.phone');
    }

    public function security()
    {
        return view('public.security');
    }

    public function cloud()
    {
        return view('public.cloud');
    }

    public function development()
    {
        return view('public.development');
    }

    public function about()
    {
        $awards = Award::active()->ordered()->get();

        return view('public.about', compact('awards'));
    }

    public function solutions()
    {
        $solutions = Solution::active()->ordered()->get();

        return view('public.solutions', compact('solutions'));
    }

    public function community()
    {
        return view('public.community');
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function realizations()
    {
        $realizations = Realization::active()->ordered()->get();

        return view('public.realizations', compact('realizations'));
    }

    public function showRealization(string $slug)
    {
        $realization = Realization::active()->where('slug', $slug)->firstOrFail();

        $others = Realization::active()->ordered()->whereKeyNot($realization->id)->limit(3)->get();

        return view('public.realization-detail', compact('realization', 'others'));
    }

    public function blog()
    {
        $posts = Blog::published()->with('user')
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->paginate(9);

        return view('public.blog.index', compact('posts'));
    }

    public function showBlog(string $slug)
    {
        $post = Blog::published()->with('user')->where('slug', $slug)->firstOrFail();

        $recent = Blog::published()->whereKeyNot($post->id)
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->limit(3)->get();

        return view('public.blog.show', compact('post', 'recent'));
    }

    /** Sitemap XML : pages fixes + articles publiés + réalisations actives. */
    public function sitemap()
    {
        $static = [
            ['home', 'weekly', '1.0'],
            ['infra', 'monthly', '0.8'],
            ['networks', 'monthly', '0.8'],
            ['phone', 'monthly', '0.8'],
            ['security', 'monthly', '0.8'],
            ['cloud', 'monthly', '0.8'],
            ['development', 'monthly', '0.8'],
            ['solutions.index', 'monthly', '0.8'],
            ['solutions.smart-mining', 'monthly', '0.7'],
            ['about', 'monthly', '0.6'],
            ['community', 'monthly', '0.6'],
            ['realizations', 'weekly', '0.7'],
            ['blog.index', 'weekly', '0.7'],
            ['contact', 'yearly', '0.5'],
        ];

        $urls = collect($static)->map(fn ($p) => [
            'loc' => route($p[0]),
            'lastmod' => null,
            'changefreq' => $p[1],
            'priority' => $p[2],
        ]);

        foreach (Blog::published()->get(['slug', 'updated_at']) as $post) {
            $urls->push([
                'loc' => route('blog.show', $post->slug),
                'lastmod' => $post->updated_at,
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ]);
        }

        foreach (Realization::active()->get(['slug', 'updated_at']) as $realization) {
            $urls->push([
                'loc' => route('realizations.show', $realization->slug),
                'lastmod' => $realization->updated_at,
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ]);
        }

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
