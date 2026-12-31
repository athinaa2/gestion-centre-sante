<?php

namespace Tests\Feature\Admin;

use App\Models\Doctor;
use App\Models\Nurse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_patient_est_refuse(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/doctors')->assertForbidden();
        $this->get('/admin/nurses')->assertForbidden();
    }

    public function test_un_admin_gere_les_medecins_et_infirmiers(): void
    {
        $this->actingAs(User::factory()->role('admin')->create());

        foreach (['doctor' => ['specialty_id', Doctor::class], 'nurse' => ['service_id', Nurse::class]] as $role => [$field, $model]) {
            $page = "/admin/{$role}s";
            $user = User::factory()->role($role)->create();

            $this->get("$page/create")->assertOk()->assertSee($user->email);
            $this->post($page, ['user_id' => $user->id, $field => 1])->assertSessionHasNoErrors();
            $record = $model::where('user_id', $user->id)->firstOrFail();

            $this->get($page)->assertOk()->assertSee($user->last_name);
            $this->get("$page/{$record->id}/edit")->assertOk();
            $this->put("$page/{$record->id}", [$field => 2])->assertSessionHasNoErrors();
            $this->assertEquals(2, $record->fresh()->$field);
            $this->delete("$page/{$record->id}");
            $this->assertModelMissing($record);
            $this->assertModelExists($user);
        }
    }

    public function test_un_compte_patient_ne_devient_pas_medecin(): void
    {
        $this->actingAs(User::factory()->role('admin')->create());
        $patient = User::factory()->create();

        $this->post('/admin/doctors', ['user_id' => $patient->id, 'specialty_id' => 1])
            ->assertSessionHasErrors('user_id');
        $this->assertDatabaseMissing('doctors', ['user_id' => $patient->id]);
    }
}
