<?php

namespace Tests\Feature\Admin;

use App\Models\Specialty;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpecialtyTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visiteur_est_redirige_vers_la_connexion(): void
    {
        $this->get('/admin/specialties')->assertRedirect('/login');
    }

    public function test_un_patient_est_refuse(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/admin/specialties', ['name' => 'Test'])
            ->assertForbidden();

        $this->assertDatabaseMissing('specialties', ['name' => 'Test']);
    }

    public function test_un_admin_ajoute_modifie_et_supprime(): void
    {
        $this->actingAs(User::factory()->role('admin')->create());

        $this->get('/admin/specialties')->assertOk();
        $this->get('/admin/specialties/create')->assertOk();
        $this->post('/admin/specialties', ['name' => 'Test'])->assertRedirect('/admin/specialties');

        $specialty = Specialty::where('name', 'Test')->firstOrFail();

        $this->get("/admin/specialties/{$specialty->id}/edit")->assertOk();
        $this->put("/admin/specialties/{$specialty->id}", ['name' => 'Test 2'])->assertSessionHasNoErrors();
        $this->delete("/admin/specialties/{$specialty->id}");

        $this->assertDatabaseMissing('specialties', ['id' => $specialty->id]);
    }

    public function test_un_nom_vide_ou_en_double_est_refuse(): void
    {
        $this->actingAs(User::factory()->role('admin')->create());
        Specialty::create(['name' => 'Test']);

        $this->post('/admin/specialties', ['name' => ''])->assertSessionHasErrors('name');
        $this->post('/admin/specialties', ['name' => 'Test'])->assertSessionHasErrors('name');
    }
}
