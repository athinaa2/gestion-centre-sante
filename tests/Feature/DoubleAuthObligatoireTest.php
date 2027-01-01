<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DoubleAuthObligatoireTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_et_medecin_doivent_activer_la_double_authentification(): void
    {
        foreach (['admin', 'doctor'] as $role) {
            $this->actingAs(User::factory()->role($role)->create())
                ->get('/home')
                ->assertRedirect('/security/two-factor');
        }
    }

    public function test_le_patient_n_est_pas_oblige(): void
    {
        $this->actingAs(User::factory()->create())->get('/home')->assertOk();
    }

    public function test_l_acces_est_ouvert_apres_confirmation(): void
    {
        $admin = User::factory()->role('admin')->create();
        $admin->forceFill(['two_factor_confirmed_at' => now()])->save();

        $this->actingAs($admin)->get('/home')->assertOk();
    }
}
