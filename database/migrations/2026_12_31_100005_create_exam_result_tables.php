<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE vitals (
  id                 BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  patient_id         BIGINT UNSIGNED NOT NULL,
  nurse_id      BIGINT UNSIGNED NOT NULL,
  appointment_id     BIGINT UNSIGNED NULL,
  systolic_pressure  SMALLINT UNSIGNED NULL,        -- tension systolique (mmHg)
  diastolic_pressure SMALLINT UNSIGNED NULL,        -- tension diastolique (mmHg)
  temperature        DECIMAL(4,1) NULL,             -- °C
  weight_kg          DECIMAL(5,2) NULL,
  height_cm          SMALLINT UNSIGNED NULL,
  heart_rate         SMALLINT UNSIGNED NULL,        -- battements par minute
  measured_at        DATETIME NOT NULL,
  created_at         TIMESTAMP NULL,
  INDEX idx_vitals_patient (patient_id, measured_at),
  CONSTRAINT fk_vitals_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
  CONSTRAINT fk_vitals_nurse FOREIGN KEY (nurse_id) REFERENCES nurses(id),
  CONSTRAINT fk_vitals_appointment FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE reports (                              -- comptes rendus radiologiques (versionnés)
  id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  appointment_id BIGINT UNSIGNED NOT NULL,
  doctor_id      BIGINT UNSIGNED NOT NULL,
  version        SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  indication     TEXT NULL,
  technique      TEXT NULL,
  findings       TEXT NULL,                         -- résultats
  conclusion     TEXT NULL,
  status         ENUM('draft','validated') NOT NULL DEFAULT 'draft',
  validated_at   DATETIME NULL,
  created_at     TIMESTAMP NULL,
  updated_at     TIMESTAMP NULL,
  UNIQUE KEY uq_report_version (appointment_id, version),
  CONSTRAINT fk_reports_appointment FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
  CONSTRAINT fk_reports_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id)
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE documents (                            -- fichiers stockés hors du dossier public
  id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  owner_user_id  BIGINT UNSIGNED NOT NULL,
  appointment_id BIGINT UNSIGNED NULL,
  report_id      BIGINT UNSIGNED NULL,
  type           ENUM('prescription','result','report_pdf','other') NOT NULL,
  original_name  VARCHAR(255) NOT NULL,
  stored_path    VARCHAR(255) NOT NULL,             -- nom aléatoire généré par le serveur
  mime_type      VARCHAR(100) NOT NULL,
  size_bytes     INT UNSIGNED NOT NULL,
  created_at     TIMESTAMP NULL,
  CONSTRAINT fk_documents_owner FOREIGN KEY (owner_user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_documents_appointment FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL,
  CONSTRAINT fk_documents_report FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE SET NULL
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE prescriptions (                        -- ordonnances rédigées par le médecin
  id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  patient_id     BIGINT UNSIGNED NOT NULL,
  doctor_id      BIGINT UNSIGNED NOT NULL,
  appointment_id BIGINT UNSIGNED NULL,
  type           VARCHAR(80) NOT NULL,
  comment        TEXT NULL,                         -- commentaire pour le patient
  created_at     TIMESTAMP NULL,
  updated_at     TIMESTAMP NULL,
  CONSTRAINT fk_prescriptions_patient FOREIGN KEY (patient_id) REFERENCES patients(id),
  CONSTRAINT fk_prescriptions_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id),
  CONSTRAINT fk_prescriptions_appointment FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE prescription_lines (
  id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  prescription_id BIGINT UNSIGNED NOT NULL,
  position        SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  content         VARCHAR(255) NOT NULL,
  CONSTRAINT fk_lines_prescription FOREIGN KEY (prescription_id) REFERENCES prescriptions(id) ON DELETE CASCADE
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE appointment_checklists (               -- liste de vérification de l'infirmier
  appointment_id             BIGINT UNSIGNED NOT NULL PRIMARY KEY,
  nurse_id                   BIGINT UNSIGNED NOT NULL,
  identity_checked           TINYINT(1) NOT NULL DEFAULT 0,
  history_reviewed           TINYINT(1) NOT NULL DEFAULT 0,
  contraindications_reviewed TINYINT(1) NOT NULL DEFAULT 0,
  metal_removed              TINYINT(1) NOT NULL DEFAULT 0,
  instructions_followed      TINYINT(1) NOT NULL DEFAULT 0,
  ready_at                   DATETIME NULL,         -- non NULL = patient prêt
  created_at                 TIMESTAMP NULL,
  updated_at                 TIMESTAMP NULL,
  CONSTRAINT fk_checklist_appointment FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
  CONSTRAINT fk_checklist_nurse FOREIGN KEY (nurse_id) REFERENCES nurses(id)
) ENGINE=InnoDB
SQL);
    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS appointment_checklists');
        DB::statement('DROP TABLE IF EXISTS prescription_lines');
        DB::statement('DROP TABLE IF EXISTS prescriptions');
        DB::statement('DROP TABLE IF EXISTS documents');
        DB::statement('DROP TABLE IF EXISTS reports');
        DB::statement('DROP TABLE IF EXISTS vitals');
    }
};
