<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
INSERT INTO settings (setting_key, value, description) VALUES
  ('cancellation_hours',  '24', 'Délai minimum avant l''examen pour annuler (heures)'),
  ('booking_min_hours',   '24', 'Délai minimum avant un rendez-vous (heures)'),
  ('booking_max_days',    '90', 'Réservation possible jusqu''à (jours)'),
  ('code_expiry_minutes', '10', 'Durée de validité d''un code de vérification (minutes)'),
  ('code_max_attempts',   '3',  'Essais maximum par code')
SQL);

        DB::unprepared(<<<'SQL'
INSERT INTO specialties (name) VALUES
  ('Imagerie par coupes (IRM, scanner)'),
  ('Échographie'),
  ('Imagerie de la femme'),
  ('Radiologie interventionnelle'),
  ('Radiologie standard et osseuse'),
  ('Imagerie dentaire')
SQL);

        DB::unprepared(<<<'SQL'
INSERT INTO services (name) VALUES
  ('Imagerie par coupes'),
  ('Échographie et sénologie'),
  ('Radiologie conventionnelle'),
  ('Radiologie interventionnelle')
SQL);

        DB::unprepared(<<<'SQL'
INSERT INTO rooms (name, device_type, service_id) VALUES
  ('Salle IRM',                  'mri',            1),
  ('Salle scanner',              'ct',             1),
  ('Salle d''échographie',       'ultrasound',     2),
  ('Salle d''ostéodensitométrie','dxa',            3),
  ('Salle interventionnelle',    'interventional', 4),
  ('Salle de mammographie',      'mammography',    2),
  ('Salle de radiographie',      'xray',           3),
  ('Salle d''imagerie dentaire', 'dental',         3)
SQL);

        DB::unprepared(<<<'SQL'
INSERT INTO exam_types (name, duration_minutes, preparation, specialty_id, device_type) VALUES
  ('IRM',                          45, 'Retirer tous les objets métalliques.', 1, 'mri'),
  ('Scanner',                      20, 'Jeûne possible si injection d''un produit de contraste.', 1, 'ct'),
  ('Échographie',                  30, 'Selon la région examinée (à jeun, vessie pleine).', 2, 'ultrasound'),
  ('Ostéodensitométrie',           15, 'Aucune préparation particulière.', 5, 'dxa'),
  ('Radiologie interventionnelle', 90, 'À jeun, suivre les consignes du radiologue.', 4, 'interventional'),
  ('Mammographie Tomosynthèse',    30, 'Ni déodorant ni crème le jour de l''examen.', 3, 'mammography'),
  ('Radiographie Standard',        15, 'Aucune préparation.', 5, 'xray'),
  ('Imagerie Dentaire',            15, 'Aucune préparation.', 6, 'dental')
SQL);
    }

    public function down(): void
    {
        DB::table('exam_types')->delete();
        DB::table('rooms')->delete();
        DB::table('services')->delete();
        DB::table('specialties')->delete();
        DB::table('settings')->delete();
    }
};
