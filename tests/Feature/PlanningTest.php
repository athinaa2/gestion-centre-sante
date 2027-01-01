<?php

namespace Tests\Feature;

use App\Models\ClosurePeriod;
use App\Models\Doctor;
use App\Models\DoctorUnavailability;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlanningTest extends TestCase
{
    use RefreshDatabase;

    private function medecin(): Doctor
    {
        return Doctor::create(['user_id' => User::factory()->role('doctor')->create()->id, 'specialty_id' => 1]);
    }

    public function test_les_autres_roles_sont_refuses(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/closures')->assertForbidden();
        $this->get('/doctor/planning')->assertForbidden();
    }

    public function test_un_admin_ajoute_et_supprime_une_fermeture(): void
    {
        $this->actingAs(User::factory()->role('admin')->create());
        $this->get('/admin/closures')->assertOk();

        $this->post('/admin/closures', [
            'reason' => 'Jour férié', 'starts_at' => now()->addDay()->toDateTimeString(),
            'ends_at' => now()->addDays(2)->toDateTimeString(), 'room_id' => '',
        ])->assertSessionHasNoErrors();

        $closure = ClosurePeriod::where('reason', 'Jour férié')->firstOrFail();
        $this->get('/admin/closures')->assertSee('Jour férié');
        $this->delete("/admin/closures/{$closure->id}");
        $this->assertModelMissing($closure);
    }

    public function test_un_medecin_enregistre_ses_horaires(): void
    {
        $doctor = $this->medecin();
        $this->actingAs($doctor->user);

        $this->get('/doctor/planning')->assertOk();
        $this->put('/doctor/planning', ['days' => [
            1 => ['open' => '1', 'start' => '09:00', 'end' => '12:00'],
            2 => ['start' => '08:30', 'end' => '17:00'],
        ]])->assertSessionHasNoErrors();

        $this->assertSame(1, $doctor->availabilities()->count());
        $this->get('/doctor/planning')->assertOk()->assertSee('09:00');

        $this->put('/doctor/planning', ['days' => [1 => ['open' => '1', 'start' => '12:00', 'end' => '09:00']]])
            ->assertSessionHasErrors('days.1.end');
        $this->assertSame(1, $doctor->availabilities()->count());
    }

    public function test_un_medecin_ne_supprime_pas_la_periode_d_un_autre(): void
    {
        $owner = $this->medecin();
        $this->actingAs($owner->user)->post('/doctor/unavailabilities', [
            'starts_at' => now()->addDay()->toDateTimeString(),
            'ends_at' => now()->addDays(2)->toDateTimeString(),
        ])->assertSessionHasNoErrors();
        $period = DoctorUnavailability::firstOrFail();

        $this->actingAs($this->medecin()->user)
            ->delete("/doctor/unavailabilities/{$period->id}")->assertForbidden();
        $this->assertModelExists($period);
    }
}
