<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// Données de test pour F4 (ne dépend ni de F1 ni de F2)
class F4Seeder extends Seeder
{
    public function run(): void
    {
        $compte = function (string $email, string $role, string $prenom): int {
            DB::table('users')->updateOrInsert(['email' => $email], [
                'first_name' => $prenom, 'last_name' => 'Test',
                'password' => Hash::make('MotDePasse123!'), 'role' => $role,
            ]);

            return DB::table('users')->where('email', $email)->value('id');
        };

        $medecin = $compte('medecin@test.ma', 'doctor', 'Médecin');
        $autre = $compte('medecin2@test.ma', 'doctor', 'Autre');
        $patient = $compte('patient@test.ma', 'patient', 'Patient');

        DB::table('doctors')->updateOrInsert(['user_id' => $medecin], ['specialty_id' => 1]);
        DB::table('doctors')->updateOrInsert(['user_id' => $autre], ['specialty_id' => 1]);
        DB::table('patients')->updateOrInsert(['user_id' => $patient], ['birth_date' => '1990-01-01', 'gender' => 'female']);

        DB::table('appointments')->updateOrInsert(
            [
                'patient_id' => DB::table('patients')->where('user_id', $patient)->value('id'),
                'starts_at' => '2026-12-01 10:00:00',
            ],
            [
                'doctor_id' => DB::table('doctors')->where('user_id', $medecin)->value('id'),
                'exam_type_id' => 1, 'room_id' => 1,
                'ends_at' => '2026-12-01 10:45:00', 'status' => 'completed',
            ],
        );
    }
}
