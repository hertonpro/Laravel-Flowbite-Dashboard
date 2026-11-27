<?php

namespace Tests\Feature;

use App\Models\Award;
use App\Models\Blog;
use App\Models\Realization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Réalisations, Reconnaissances & Awards, blog public.
 * Lancer sur une base en mémoire (ne touche pas database.sqlite) :
 *   DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan test --filter=ContentAdminTest
 */
class ContentAdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $role->givePermissionTo([
            'view realizations', 'create realizations', 'edit realizations', 'delete realizations',
            'view awards', 'create awards', 'edit awards', 'delete awards',
        ]);

        return tap(User::factory()->create(['password' => 'password']))->assignRole($role);
    }

    protected function tearDown(): void
    {
        foreach ([Realization::UPLOAD_DIR, Award::UPLOAD_DIR] as $dir) {
            foreach (File::glob(public_path($dir . '/test-*')) as $f) {
                File::delete($f);
            }
        }
        parent::tearDown();
    }

    public function test_existing_content_is_imported(): void
    {
        $this->assertSame(3, Realization::count());
        $this->assertSame(6, Award::count());

        $this->get('/realizations')->assertOk()->assertSee('Système de Sécurité Physique');
        $this->get('/realizations/systeme-securite-physique')->assertOk()->assertSee('Hikvision')->assertSee('Autres réalisations');
        $this->get('/realizations/inconnue')->assertNotFound();
        $this->get('/a-propos')->assertOk()->assertSee('alt="Fun MOOC"', false);
    }

    public function test_admin_manages_realizations(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->get('/admin/realizations')->assertOk();
        $this->actingAs($admin)->get('/admin/realizations/create')->assertOk();

        $this->actingAs($admin)->post('/admin/realizations', [
            'title' => 'Test Projet Fibre',
            'summary' => 'Déploiement fibre',
            'content' => "Premier paragraphe\nSecond paragraphe",
            'categories' => 'Réseaux, Fibre',
            'technologies' => 'Huawei, Cisco',
            'services' => "Étude\nInstallation",
            'image' => UploadedFile::fake()->image('p.jpg', 800, 500),
            'position' => 5,
            'is_active' => '1',
        ])->assertRedirect('/admin/realizations')->assertSessionHasNoErrors();

        $r = Realization::where('slug', 'test-projet-fibre')->firstOrFail();
        $this->assertSame(['Réseaux', 'Fibre'], $r->category_list);
        $this->assertSame(['Étude', 'Installation'], $r->service_list);
        $this->assertFileExists(public_path($r->image));

        $this->get('/realizations/test-projet-fibre')->assertOk()->assertSee('Second paragraphe')->assertSee('Huawei');

        // Retirer la photo
        $image = $r->image;
        $this->actingAs($admin)->put("/admin/realizations/{$r->id}", [
            'title' => 'Test Projet Fibre', 'summary' => 'Déploiement fibre', 'content' => 'X',
            'remove_image' => '1', 'is_active' => '0',
        ])->assertSessionHasNoErrors();
        $this->assertNull($r->fresh()->image);
        $this->assertFileDoesNotExist(public_path($image));
        $this->get('/realizations/test-projet-fibre')->assertNotFound(); // masquée

        $this->actingAs($admin)->delete("/admin/realizations/{$r->id}")->assertRedirect('/admin/realizations');
        $this->assertDatabaseMissing('realizations', ['id' => $r->id]);
    }

    public function test_admin_manages_awards(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->get('/admin/awards')->assertOk()->assertSee('Fun MOOC');

        $this->actingAs($admin)->post('/admin/awards', [
            'name' => 'Test Prix Innovation',
            'year' => 2025,
            'link' => 'https://exemple.com/prix',
            'image' => UploadedFile::fake()->image('logo.png', 300, 150),
            'is_active' => '1',
        ])->assertRedirect('/admin/awards')->assertSessionHasNoErrors();

        $award = Award::where('name', 'Test Prix Innovation')->firstOrFail();
        $this->get('/a-propos')->assertSee('alt="Test Prix Innovation"', false)->assertSee('https://exemple.com/prix');

        $this->actingAs($admin)->post('/admin/awards', ['name' => 'Sans logo', 'link' => 'pas-une-url'])
            ->assertSessionHasErrors(['image', 'link']);

        // Les logos d'origine ne sont jamais supprimés du disque
        $original = Award::where('name', 'Fun MOOC')->firstOrFail();
        $this->actingAs($admin)->delete("/admin/awards/{$original->id}");
        $this->assertFileExists(public_path('images/awards/Fun MOOC.webp'));

        $image = $award->image;
        $this->actingAs($admin)->delete("/admin/awards/{$award->id}");
        $this->assertFileDoesNotExist(public_path($image));
    }

    public function test_users_without_permission_are_blocked(): void
    {
        $user = User::factory()->create(['password' => 'password']);
        $this->actingAs($user)->get('/admin/realizations')->assertForbidden();
        $this->actingAs($user)->get('/admin/awards')->assertForbidden();
    }

    public function test_public_blog_only_shows_published_posts(): void
    {
        $author = User::factory()->create(['password' => 'password', 'name' => 'Équipe Herton']);
        $make = fn (array $attrs) => Blog::create($attrs + [
            'excerpt' => null, 'content' => '<p>Contenu <strong>riche</strong> de l’article.</p>', 'user_id' => $author->id,
        ]);

        $make(['title' => 'Article publié', 'slug' => 'article-publie', 'status' => 'published', 'published_at' => now()->subDay()]);
        $make(['title' => 'Brouillon secret', 'slug' => 'brouillon-secret', 'status' => 'draft']);
        $make(['title' => 'Programmé demain', 'slug' => 'programme-demain', 'status' => 'published', 'published_at' => now()->addDay()]);

        $this->get('/blog')->assertOk()->assertSee('Article publié')->assertDontSee('Brouillon secret')->assertDontSee('Programmé demain');
        $this->get('/blog/article-publie')->assertOk()->assertSee('<strong>riche</strong>', false)->assertSee('Équipe Herton');
        $this->get('/blog/brouillon-secret')->assertNotFound();
        $this->get('/blog/programme-demain')->assertNotFound();
    }
}
