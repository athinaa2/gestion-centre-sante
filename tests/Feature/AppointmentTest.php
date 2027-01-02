<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\ExamType;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AppointmentTest extends TestCase
{
    use RefreshDatabase;

    private Doctor $doctor;
    private ExamType $exam;
    private string $day;

    protected function setUp(): void
    {
        parent::setUp();

        $this->exam = ExamType::firstOrFail();
        $this->doctor = Doctor::create([
            'user_id' => User::factory()->role('doctor')->create()->id,
            'specialty_id' => $this->exam->specialty_id,
        ]);
        $date = now()->addDays(5);
        $this->day = $date->format('Y-m-d');
        $this->doctor->availabilities()->create(['weekday' => $date->dayOfWeekIso, 'start_time' => '09:00', 'end_time' => '17:00']);
    }

    private function patient(): Patient
    {
        $user = User::factory()->create();
        DB::table('patients')->insert(['user_id' => $user->id, 'birth_date' => '1990-01-01', 'gender' => 'female']);

        return Patient::where('user_id', $user->id)->firstOrFail();
    }

    private function book(Patient $patient, string $time = '09:00')
    {
        return $this->actingAs($patient->user)->post('/patient/appointments', [
            'exam_type_id' => $this->exam->id, 'doctor_id' => $this->doctor->id, 'starts_at' => "{$this->day} $time",
        ]);
    }

    public function test_demande_puis_approbation(): void
    {
        $patient = $this->patient();
        $this->book($patient)->assertSessionHasNoErrors();
        $appointment = Appointment::firstOrFail();
        $this->assertSame('pending', $appointment->status);

        $this->get('/patient/appointments')->assertOk()->assertSee($this->exam->name);
        $this->get("/patient/appointments/create?exam_type_id={$this->exam->id}&doctor_id={$this->doctor->id}&date={$this->day}")->assertOk();

        $this->actingAs($this->doctor->user)->get('/doctor/requests')->assertOk()->assertSee($patient->user->last_name);
        $this->patch("/doctor/requests/{$appointment->id}", ['decision' => 'approve'])->assertSessionHasNoErrors();
        $this->assertSame('confirmed', $appointment->fresh()->status);

        $this->actingAs($patient->user)->get('/notifications')->assertOk()->assertSee('confirmé');
    }

    public function test_un_creneau_pris_est_refuse(): void
    {
        $this->book($this->patient());
        $this->book($this->patient())->assertSessionHasErrors('starts_at');
        $this->assertSame(1, Appointment::count());
    }

    public function test_un_refus_exige_une_justification_et_un_report_se_confirme(): void
    {
        $patient = $this->patient();
        $this->book($patient);
        $appointment = Appointment::firstOrFail();
        $this->actingAs($this->doctor->user);

        $this->patch("/doctor/requests/{$appointment->id}", ['decision' => 'refuse'])->assertSessionHasErrors('justification');
        $this->patch("/doctor/requests/{$appointment->id}", [
            'decision' => 'postpone', 'justification' => 'Urgence', 'starts_at' => "{$this->day} 14:00",
        ])->assertSessionHasNoErrors();
        $this->assertSame('postponed', $appointment->fresh()->status);

        $this->actingAs($patient->user)->patch("/patient/appointments/{$appointment->id}/accept");
        $this->assertSame('confirmed', $appointment->fresh()->status);
    }

    public function test_un_patient_n_annule_pas_le_rendez_vous_d_un_autre(): void
    {
        $owner = $this->patient();
        $this->book($owner);
        $appointment = Appointment::firstOrFail();

        $this->actingAs($this->patient()->user)->patch("/patient/appointments/{$appointment->id}/cancel")->assertForbidden();
        $this->actingAs($owner->user)->patch("/patient/appointments/{$appointment->id}/cancel");
        $this->assertSame('cancelled', $appointment->fresh()->status);
    }

    public function test_annulation_trop_tardive_refusee(): void
    {
        $patient = $this->patient();
        $this->book($patient);
        $appointment = Appointment::firstOrFail();
        $this->travelTo($appointment->starts_at->copy()->subHours(2));

        $this->actingAs($patient->user)->patch("/patient/appointments/{$appointment->id}/cancel")
            ->assertSessionHasErrors('appointment');
        $this->assertSame('pending', $appointment->fresh()->status);
    }
}
