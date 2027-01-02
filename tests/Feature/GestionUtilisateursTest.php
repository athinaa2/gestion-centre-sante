<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GestionUtilisateursTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function admin(): User
    {
        $admin = User::factory()->role('admin')->create();
        $admin->forceFill(['two_factor_confirmed_at' => now()])->save();

        return $admin;
    }

    public function test_seul_l_admin_accede_a_la_liste(): void
    {
        $this->get('/admin/utilisateurs')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin/utilisateurs')->assertForbidden();
        $this->actingAs($this->admin())->get('/admin/utilisateurs')->assertOk();
    }

    public function test_l_admin_cree_un_technicien(): void
    {
        $data = ['last_name' => 'Alami', 'first_name' => 'Omar', 'email' => 'omar@example.com', 'role' => 'nurse'];

        $this->actingAs($this->admin())->post('/admin/utilisateurs', $data)->assertSessionHas('reset_link');

        $this->assertDatabaseHas('users', ['email' => 'omar@example.com', 'role' => 'nurse']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'user_created']);
    }

    public function test_la_modification_ne_change_pas_le_role(): void
    {
        $user = User::factory()->create();

        $this->actingAs($this->admin())->put("/admin/utilisateurs/{$user->id}", [
            'last_name' => 'Nouveau', 'first_name' => 'Nom', 'email' => $user->email, 'role' => 'admin',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', ['id' => $user->id, 'last_name' => 'Nouveau', 'role' => 'patient']);
    }

    public function test_la_desactivation_coupe_les_sessions(): void
    {
        $user = User::factory()->create();
        DB::table('sessions')->insert(['id' => 'abc', 'user_id' => $user->id, 'payload' => '', 'last_activity' => time()]);

        $this->actingAs($this->admin())->post("/admin/utilisateurs/{$user->id}/statut");

        $this->assertFalse($user->fresh()->is_active);
        $this->assertDatabaseMissing('sessions', ['user_id' => $user->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'user_deactivated', 'resource_id' => $user->id]);
    }

    public function test_l_admin_ne_peut_pas_se_desactiver(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post("/admin/utilisateurs/{$admin->id}/statut")->assertSessionHas('error');

        $this->assertTrue($admin->fresh()->is_active);
    }
}
