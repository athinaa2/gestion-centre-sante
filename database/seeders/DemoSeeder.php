<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\ExamType;
use App\Models\Nurse;
use App\Models\Patient;
use App\Models\Service;
use App\Models\Specialty;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Données FICTIVES pour le catalogue et les rendez-vous, sur un poste de développement.
class DemoSeeder extends Seeder
{
    public const PASSWORD = 'DemoLocal2027!';

    public function run(): void
    {
        // Comptes au mot de passe connu : jamais en production.
        if (app()->isProduction()) {
            return;
        }

        foreach (Specialty::orderBy('id')->get() as $i => $specialty) {
            $user = $this->user('medecin'.($i + 1), 'doctor', 'Médecin', 'Démo '.($i + 1));
            $doctor = Doctor::firstOrCreate(['user_id' => $user->id], ['specialty_id' => $specialty->id]);

            foreach (range(1, 5) as $weekday) {
                $doctor->availabilities()->firstOrCreate(['weekday' => $weekday], ['start_time' => '09:00', 'end_time' => '17:00']);
            }
        }

        foreach (Service::orderBy('id')->get() as $i => $service) {
            $user = $this->user('infirmier'.($i + 1), 'nurse', 'Infirmier', 'Démo '.($i + 1));
            Nurse::firstOrCreate(['user_id' => $user->id], ['service_id' => $service->id]);
        }

        $user = $this->user('patient', 'patient', 'Patient', 'Démo');
        DB::table('patients')->updateOrInsert(['user_id' => $user->id], ['birth_date' => '1990-01-01', 'gender' => 'female']);
        $this->appointments(Patient::where('user_id', $user->id)->firstOrFail());
    }

    private function user(string $login, string $role, string $first, string $last): User
    {
        return User::unguarded(fn () => User::firstOrCreate(['email' => "$login@demo.test"], [
            'first_name' => $first, 'last_name' => $last, 'role' => $role,
            'is_active' => true, 'password' => self::PASSWORD,
        ]));
    }

    // Trois rendez-vous sur de vrais créneaux libres.
    private function appointments(Patient $patient): void
    {
        if ($patient->appointments()->exists()) {
            return;
        }

        $booking = app(BookingService::class);
        $exams = ExamType::orderBy('id')->take(3)->get();

        foreach ($exams as $i => $exam) {
            $doctor = Doctor::with('user')->where('specialty_id', $exam->specialty_id)->first();

            for ($day = 2 + $i; $doctor && $day < 20; $day++) {
                $date = now()->addDays($day)->startOfDay();
                $slot = collect($booking->slots($doctor, $exam, $date, $patient->id))->first(fn ($s) => $s['room_id']);

                if ($slot) {
                    (new Appointment)->forceFill([
                        'patient_id' => $patient->id, 'doctor_id' => $doctor->id,
                        'exam_type_id' => $exam->id, 'room_id' => $slot['room_id'],
                        'starts_at' => $slot['start'],
                        'ends_at' => $slot['start']->copy()->addMinutes($exam->duration_minutes),
                        'status' => $i === 0 ? 'confirmed' : 'pending', 'reason' => 'Exemple fictif',
                    ])->save();
                    break;
                }
            }
        }
    }
}
