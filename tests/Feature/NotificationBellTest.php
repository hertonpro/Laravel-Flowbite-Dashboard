<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * Cloche de notifications de l'admin (messages de contact non lus)
 * et absence des anciennes routes de test/debug publiques.
 */
class NotificationBellTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $role = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);

        return tap(User::factory()->create(['password' => 'password']))->assignRole($role);
    }

    private function contact(string $name, string $status = 'new'): Contact
    {
        return Contact::create(['name' => $name, 'email' => 'x@ex.com', 'subject' => "Sujet de {$name}", 'message' => 'Bonjour', 'status' => $status]);
    }

    public function test_debug_and_test_routes_are_gone(): void
    {
        foreach (['/analytics-debug', '/test-analytics', '/test-form', '/test-daily-metrics', '/test-content/1', '/test-blog/1'] as $path) {
            $this->get($path)->assertNotFound();
        }
        $this->post('/test-user-activity')->assertStatus(404);
    }

    public function test_bell_shows_real_unread_messages(): void
    {
        $this->contact('Awa Diallo');
        $this->contact('Paul Kabila');
        $this->contact('Déjà Lu', 'read');

        $this->actingAs($this->admin())->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Voir les notifications (2 non lue(s))', false)
            ->assertSee('Awa Diallo')
            ->assertSee('Sujet de Paul Kabila')
            ->assertSee('Tout marquer comme lu')
            ->assertSee('type="image/svg+xml" href="' . asset('icon.svg') . '"', false)
            ->assertDontSee('John Doe')
            ->assertDontSee('Jane Smith');
    }

    public function test_bell_empty_state(): void
    {
        $this->actingAs($this->admin())->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Aucune nouvelle notification')
            ->assertDontSee('Tout marquer comme lu');
    }

    public function test_opening_a_message_marks_it_as_read(): void
    {
        $contact = $this->contact('Awa Diallo');

        $this->actingAs($this->admin())->get(route('admin.contacts.show', $contact))->assertOk();

        $this->assertSame('read', $contact->fresh()->status);
    }

    public function test_opened_message_shows_read_and_dashboard_updates_immediately(): void
    {
        $admin = $this->admin();
        $contact = $this->contact('Awa Diallo');

        // Le tableau de bord est mis en cache avec 1 message non lu
        $this->actingAs($admin)->get('/admin/dashboard')->assertSee('1 non lu(s)');

        // Ouverture : la page affiche directement l'état « lu », sans bouton « marquer comme lu »
        $this->actingAs($admin)->get(route('admin.contacts.show', $contact))
            ->assertOk()
            ->assertSee('État')
            ->assertDontSee(route('admin.contacts.markAsRead', $contact))
            ->assertSee('Voir les notifications (0 non lue(s))', false);

        // Retour au tableau de bord : plus de message non lu, malgré le cache
        $this->actingAs($admin)->get('/admin/dashboard')
            ->assertDontSee('non lu(s) → répondre')
            ->assertSee('Aucune nouvelle notification');
    }

    public function test_mark_all_as_read(): void
    {
        $this->contact('A');
        $this->contact('B');
        $replied = $this->contact('C', 'replied');

        $this->actingAs($this->admin())->patch(route('admin.contacts.markAllAsRead'))->assertRedirect();

        $this->assertSame(0, Contact::where('status', 'new')->count());
        $this->assertSame('replied', $replied->fresh()->status);
    }

    public function test_guests_cannot_mark_all_as_read(): void
    {
        $this->contact('A');

        $this->patch(route('admin.contacts.markAllAsRead'))->assertRedirect('/login');

        $this->assertSame(1, Contact::where('status', 'new')->count());
    }
}
