<?php

namespace Tests\Feature;

use App\Models\Analytics\PageView;
use App\Models\Contact;
use App\Models\User;
use App\Services\DashboardMetrics;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 *   DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan test --filter=DashboardTest
 */
class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private const CHROME = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/130.0 Safari/537.36';
    private const IPHONE = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148';

    private function visit(string $path, string $ip, string $ua = self::CHROME, ?string $referer = null, $at = null): void
    {
        PageView::create([
            'url' => 'http://herton.test' . $path,
            'ip_address' => $ip,
            'user_agent' => $ua,
            'referer' => $referer,
            'visited_at' => $at ?? now()->subHours(2),
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_metrics_count_only_real_public_visits(): void
    {
        $this->visit('/', '1.1.1.1', referer: 'https://www.google.com/');
        $this->visit('/networks', '1.1.1.1', referer: 'http://herton.test/');      // navigation interne
        $this->visit('/', '2.2.2.2', self::IPHONE, 'https://l.facebook.com/');
        $this->visit('/a-propos', '2.2.2.2', self::IPHONE);
        $this->visit('/admin/dashboard', '1.1.1.1');                               // admin : exclu
        $this->visit('/', '9.9.9.9', 'Mozilla/5.0 (compatible; Googlebot/2.1)');   // robot : exclu
        $this->visit('/', '3.3.3.3', at: now()->subDays(40));                      // hors période 30 j
        Contact::create(['name' => 'Awa', 'email' => 'a@ex.com', 'message' => 'Bonjour', 'status' => 'new']);

        $m = app(DashboardMetrics::class)->for(30);

        $this->assertSame(2, $m['kpis']['visitors']['value']);
        $this->assertSame(4, $m['kpis']['views']['value']);
        $this->assertSame(2.0, $m['kpis']['pages_per_visitor']['value']);
        $this->assertSame(1, $m['kpis']['contacts']['unread']);
        $this->assertCount(30, $m['daily']);
        $this->assertSame(4, collect($m['daily'])->sum('views'));

        $this->assertSame(['label' => 'Accueil', 'path' => '/', 'value' => 2], $m['top_pages'][0]);
        $this->assertNotContains('/admin/dashboard', array_column($m['top_pages'], 'path'));

        $sources = collect($m['sources'])->pluck('value', 'label');
        $this->assertSame(1, $sources['Google']);
        $this->assertSame(1, $sources['Facebook']);
        $this->assertSame(1, $sources['Accès direct']);

        $devices = collect($m['devices'])->pluck('value', 'label');
        $this->assertSame(1, $devices['Mobile']);
        $this->assertSame(1, $devices['Ordinateur']);
    }

    public function test_dashboard_page_renders_for_each_period(): void
    {
        $role = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $admin = tap(User::factory()->create(['password' => 'password']))->assignRole($role);
        $this->visit('/', '1.1.1.1');

        foreach ([7, 30, 90, 12345] as $period) {
            $this->actingAs($admin)->get("/admin/dashboard?period={$period}")
                ->assertOk()
                ->assertSee('Évolution de l\'audience', false)
                ->assertSee('Pages les plus consultées');
        }
    }
}
