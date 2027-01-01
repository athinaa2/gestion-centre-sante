<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE doctor_availabilities (
  id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  doctor_id  BIGINT UNSIGNED NOT NULL,
  weekday    TINYINT UNSIGNED NOT NULL,             -- 1 = lundi ... 7 = dimanche
  start_time TIME NOT NULL,
  end_time   TIME NOT NULL,
  CONSTRAINT chk_availability_time CHECK (end_time > start_time),
  CONSTRAINT chk_availability_day CHECK (weekday BETWEEN 1 AND 7),
  INDEX idx_availability_doctor (doctor_id, weekday),
  CONSTRAINT fk_availability_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE doctor_unavailabilities (              -- congés, absences
  id        BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  doctor_id BIGINT UNSIGNED NOT NULL,
  starts_at DATETIME NOT NULL,
  ends_at   DATETIME NOT NULL,
  reason    VARCHAR(255) NULL,
  CONSTRAINT chk_unavailability_time CHECK (ends_at > starts_at),
  INDEX idx_unavailability_doctor (doctor_id, starts_at),
  CONSTRAINT fk_unavailability_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE closure_periods (                      -- fermetures et maintenance (room_id NULL = tout le centre)
  id        BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  starts_at DATETIME NOT NULL,
  ends_at   DATETIME NOT NULL,
  reason    VARCHAR(255) NOT NULL,
  room_id   BIGINT UNSIGNED NULL,
  CONSTRAINT chk_closure_time CHECK (ends_at > starts_at),
  INDEX idx_closure_dates (starts_at, ends_at),
  CONSTRAINT fk_closure_room FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE appointments (
  id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  patient_id           BIGINT UNSIGNED NOT NULL,
  doctor_id            BIGINT UNSIGNED NOT NULL,
  exam_type_id         BIGINT UNSIGNED NOT NULL,
  room_id              BIGINT UNSIGNED NOT NULL,
  starts_at            DATETIME NOT NULL,
  ends_at              DATETIME NOT NULL,
  reason               VARCHAR(255) NULL,
  status               ENUM('pending','confirmed','cancelled','completed','refused','postponed')
                         NOT NULL DEFAULT 'pending',
  status_justification VARCHAR(255) NULL,           -- obligatoire si refus ou report
  created_at           TIMESTAMP NULL,
  updated_at           TIMESTAMP NULL,
  CONSTRAINT chk_appointment_time CHECK (ends_at > starts_at),
  INDEX idx_appt_doctor (doctor_id, starts_at),
  INDEX idx_appt_room (room_id, starts_at),
  INDEX idx_appt_patient (patient_id, starts_at),
  INDEX idx_appt_status (status),
  CONSTRAINT fk_appt_patient FOREIGN KEY (patient_id) REFERENCES patients(id),
  CONSTRAINT fk_appt_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id),
  CONSTRAINT fk_appt_exam FOREIGN KEY (exam_type_id) REFERENCES exam_types(id),
  CONSTRAINT fk_appt_room FOREIGN KEY (room_id) REFERENCES rooms(id)
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_appointments_bi BEFORE INSERT ON appointments FOR EACH ROW
BEGIN
  IF NEW.status IN ('pending','confirmed') AND EXISTS (
    SELECT 1 FROM appointments a
    WHERE a.status IN ('pending','confirmed')
      AND (a.doctor_id = NEW.doctor_id OR a.room_id = NEW.room_id OR a.patient_id = NEW.patient_id)
      AND a.starts_at < NEW.ends_at AND a.ends_at > NEW.starts_at
  ) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Creneau indisponible : radiologue, salle ou patient deja reserve';
  END IF;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_appointments_bu BEFORE UPDATE ON appointments FOR EACH ROW
BEGIN
  IF NEW.status IN ('pending','confirmed') AND EXISTS (
    SELECT 1 FROM appointments a
    WHERE a.id <> NEW.id AND a.status IN ('pending','confirmed')
      AND (a.doctor_id = NEW.doctor_id OR a.room_id = NEW.room_id OR a.patient_id = NEW.patient_id)
      AND a.starts_at < NEW.ends_at AND a.ends_at > NEW.starts_at
  ) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Creneau indisponible : radiologue, salle ou patient deja reserve';
  END IF;
END
SQL);
    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS appointments');
        DB::statement('DROP TABLE IF EXISTS closure_periods');
        DB::statement('DROP TABLE IF EXISTS doctor_unavailabilities');
        DB::statement('DROP TABLE IF EXISTS doctor_availabilities');
    }
};
