<?php

namespace Tests\Feature;

use App\Models\Solution;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Lancer sur une base en mémoire (ne touche pas database.sqlite) :
 *   DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan test --filter=SolutionAdminTest
 */
class SolutionAdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $role->givePermissionTo(['view solutions', 'create solutions', 'edit solutions', 'delete solutions']);

        return tap(User::factory()->create(['password' => 'password']))->assignRole($role);
    }

    protected function tearDown(): void
    {
        foreach (File::glob(public_path(Solution::UPLOAD_DIR . '/test-*')) as $f) {
            File::delete($f);
        }
        parent::tearDown();
    }

    public function test_existing_solutions_are_seeded_and_shown_publicly(): void
    {
        $this->assertSame(['Maintenance IT', 'Tigmma', 'Callcenter'], Solution::ordered()->pluck('name')->all());

        $this->get('/nos-solutions')->assertOk()->assertSee('Simplifie vos opérations et votre gestion');
        $this->get('/')->assertOk()->assertSee('Nos Solutions et Produits');
    }

    public function test_admin_can_create_update_and_delete_a_solution(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/solutions')->assertOk()->assertSee('Tigmma');
        $this->actingAs($admin)->get('/admin/solutions/create')->assertOk();

        $this->actingAs($admin)->post('/admin/solutions', [
            'name' => 'Test Produit',
            'title' => 'Un titre de test',
            'description' => "Premier point\nDeuxième point",
            'image' => UploadedFile::fake()->image('photo.png', 800, 500),
            'link' => 'https://exemple.com',
            'position' => 9,
            'is_active' => '1',
        ])->assertRedirect('/admin/solutions')->assertSessionHasNoErrors();

        $solution = Solution::where('name', 'Test Produit')->firstOrFail();
        $this->assertSame('test-produit', $solution->slug);
        $this->assertSame(['Premier point', 'Deuxième point'], $solution->paragraphs);
        $this->assertFileExists(public_path($solution->image));
        $firstImage = $solution->image;

        $this->get('/nos-solutions')->assertSee('Un titre de test')->assertSee('https://exemple.com');

        // Modification avec nouvelle photo : l'ancienne est supprimée
        $this->actingAs($admin)->put("/admin/solutions/{$solution->id}", [
            'name' => 'Test Produit',
            'title' => 'Titre modifié',
            'description' => 'Un seul point',
            'image' => UploadedFile::fake()->image('nouvelle.jpg', 800, 500),
            'link' => '/contact',
            'position' => 9,
            'is_active' => '0',
        ])->assertRedirect('/admin/solutions')->assertSessionHasNoErrors();

        $solution->refresh();
        $this->assertSame('Titre modifié', $solution->title);
        $this->assertFalse($solution->is_active);
        $this->assertFileDoesNotExist(public_path($firstImage));
        $this->get('/nos-solutions')->assertDontSee('Titre modifié'); // masquée

        $image = $solution->image;
        $this->actingAs($admin)->delete("/admin/solutions/{$solution->id}")->assertRedirect('/admin/solutions');
        $this->assertDatabaseMissing('solutions', ['id' => $solution->id]);
        $this->assertFileDoesNotExist(public_path($image));
    }

    public function test_seeded_images_are_never_deleted(): void
    {
        $admin = $this->admin();
        $tigmma = Solution::where('slug', 'tigmma')->firstOrFail();

        $this->actingAs($admin)->delete("/admin/solutions/{$tigmma->id}")->assertRedirect();
        $this->assertFileExists(public_path('images/solutions/Graphics-4.webp'));
    }

    public function test_validation_rejects_bad_link_and_missing_photo(): void
    {
        $this->actingAs($this->admin())->post('/admin/solutions', [
            'name' => 'X',
            'title' => 'Y',
            'description' => 'Z',
            'link' => 'javascript:alert(1)',
        ])->assertSessionHasErrors(['link', 'image']);
    }

    public function test_guests_and_users_without_permission_are_blocked(): void
    {
        $this->get('/admin/solutions')->assertRedirect();
        $this->actingAs(User::factory()->create(['password' => 'password']))->get('/admin/solutions')->assertForbidden();
    }
}
