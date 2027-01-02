<?php

namespace Tests\Feature;

use App\Models\AccountRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemandeCompteTest extends TestCase
{
    use RefreshDatabase;

    private array $form = [
        'last_name' => 'Alami', 'first_name' => 'Nadia', 'email' => 'nadia@example.com',
        'phone' => '06 00 00 00 00', 'birth_date' => '1990-05-10', 'gender' => 'female',
    ];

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

    public function test_une_demande_est_en_attente_et_le_role_envoye_est_ignore(): void
    {
        $this->post('/demander-un-compte', $this->form + ['role' => 'admin', 'status' => 'approved'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('account_requests', ['email' => 'nadia@example.com', 'status' => 'pending']);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_une_demande_invalide_est_refusee(): void
    {
        $this->post('/demander-un-compte', ['email' => 'x'])->assertSessionHasErrors(['last_name', 'email', 'birth_date']);
    }

    public function test_seul_l_admin_accede_aux_demandes(): void
    {
        $this->get('/admin/demandes')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin/demandes')->assertForbidden();
        $this->actingAs($this->admin())->get('/admin/demandes')->assertOk();
    }

    public function test_l_approbation_cree_un_patient_une_seule_fois(): void
    {
        $demande = AccountRequest::create($this->form);
        $url = "/admin/demandes/{$demande->id}/approuver";

        $this->actingAs($this->admin())->post($url)->assertSessionHas('reset_link');
        $this->post($url)->assertSessionHas('error');

        $user = User::where('email', 'nadia@example.com')->sole();
        $this->assertSame('patient', $user->role);
        $this->assertDatabaseHas('patients', ['user_id' => $user->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'account_request_approved', 'resource_id' => $demande->id]);
    }

    public function test_le_refus_exige_un_motif(): void
    {
        $demande = AccountRequest::create($this->form);
        $url = "/admin/demandes/{$demande->id}/refuser";

        $this->actingAs($this->admin())->post($url)->assertSessionHasErrors('rejection_reason');
        $this->post($url, ['rejection_reason' => 'Dossier incomplet'])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('account_requests', ['id' => $demande->id, 'status' => 'rejected']);
        $this->assertDatabaseMissing('users', ['email' => 'nadia@example.com']);
    }
}