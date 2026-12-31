<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE specialties (
  id   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE services (
  id   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE doctors (                              -- radiologues
  id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id      BIGINT UNSIGNED NOT NULL UNIQUE,
  specialty_id BIGINT UNSIGNED NOT NULL,
  created_at   TIMESTAMP NULL,
  updated_at   TIMESTAMP NULL,
  CONSTRAINT fk_doctors_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_doctors_specialty FOREIGN KEY (specialty_id) REFERENCES specialties(id)
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE nurses (                          -- infirmiers
  id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id    BIGINT UNSIGNED NOT NULL UNIQUE,
  service_id BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_nurses_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_nurses_service FOREIGN KEY (service_id) REFERENCES services(id)
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE nurse_patient (                   -- patients assignés aux infirmiers
  nurse_id BIGINT UNSIGNED NOT NULL,
  patient_id    BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (nurse_id, patient_id),
  CONSTRAINT fk_np_nurse FOREIGN KEY (nurse_id) REFERENCES nurses(id) ON DELETE CASCADE,
  CONSTRAINT fk_np_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE rooms (
  id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(120) NOT NULL UNIQUE,
  device_type VARCHAR(50) NOT NULL,                 -- mri, ct, ultrasound, dxa, ...
  service_id  BIGINT UNSIGNED NOT NULL,
  status      ENUM('active','maintenance','inactive') NOT NULL DEFAULT 'active',
  INDEX idx_rooms_device_type (device_type),
  CONSTRAINT fk_rooms_service FOREIGN KEY (service_id) REFERENCES services(id)
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE exam_types (
  id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name             VARCHAR(120) NOT NULL UNIQUE,
  duration_minutes SMALLINT UNSIGNED NOT NULL,
  preparation      TEXT NULL,
  specialty_id     BIGINT UNSIGNED NOT NULL,        -- spécialité requise du radiologue
  device_type      VARCHAR(50) NOT NULL,            -- type de salle requis
  is_active        TINYINT(1) NOT NULL DEFAULT 1,
  CONSTRAINT fk_exam_types_specialty FOREIGN KEY (specialty_id) REFERENCES specialties(id)
) ENGINE=InnoDB
SQL);
    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS exam_types');
        DB::statement('DROP TABLE IF EXISTS rooms');
        DB::statement('DROP TABLE IF EXISTS nurse_patient');
        DB::statement('DROP TABLE IF EXISTS nurses');
        DB::statement('DROP TABLE IF EXISTS doctors');
        DB::statement('DROP TABLE IF EXISTS services');
        DB::statement('DROP TABLE IF EXISTS specialties');
    }
};
