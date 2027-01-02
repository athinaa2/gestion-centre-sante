<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Notification;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinitionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DemoSeeder::class);
    }

    public function test_les_donnees_de_demonstration_ne_se_dupliquent_pas(): void
    {
        $counts = [User::count(), Appointment::count()];
        $this->seed(DemoSeeder::class);

        $this->assertSame($counts, [User::count(), Appointment::count()]);
        $this->assertSame(3, Appointment::count());
    }

    public function test_un_seul_rappel_la_veille(): void
    {
        $appointment = Appointment::where('status', 'confirmed')->firstOrFail();
        $this->travelTo($appointment->starts_at->copy()->subDay());

        $this->artisan('rendezvous:rappels')->assertSuccessful();
        $this->artisan('rendezvous:rappels')->assertSuccessful();

        $this->assertSame(1, Notification::where('type', 'reminder')->count());
    }

    public function test_les_filtres_de_l_historique(): void
    {
        $patient = User::where('email', 'patient@demo.test')->firstOrFail();
        $first = Appointment::orderBy('id')->firstOrFail();
        $this->actingAs($patient);

        $this->get('/patient/appointments?from=2000-01-01&to=2000-01-02')->assertOk()->assertSee('Aucun rendez-vous.');
        $this->get("/patient/appointments?exam_type_id={$first->exam_type_id}")->assertOk()->assertDontSee('Aucun rendez-vous.');
        $this->get('/patient/appointments?from=2027-02-02&to=2027-01-01')->assertSessionHasErrors('to');
    }
}
