<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE account_requests (
  id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  last_name        VARCHAR(100) NOT NULL,
  first_name       VARCHAR(100) NOT NULL,
  email            VARCHAR(191) NOT NULL,
  phone            VARCHAR(20)  NOT NULL,
  birth_date       DATE NOT NULL,
  gender           ENUM('female','male') NOT NULL,
  status           ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  reviewed_by      BIGINT UNSIGNED NULL,
  reviewed_at      DATETIME NULL,
  rejection_reason VARCHAR(255) NULL,
  created_at       TIMESTAMP NULL,
  updated_at       TIMESTAMP NULL,
  INDEX idx_account_requests_status (status),
  INDEX idx_account_requests_email (email),
  CONSTRAINT fk_account_requests_reviewer FOREIGN KEY (reviewed_by)
    REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE patients (
  id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id    BIGINT UNSIGNED NOT NULL UNIQUE,
  birth_date DATE NOT NULL,
  gender     ENUM('female','male') NOT NULL,
  phone      VARCHAR(20) NULL,
  address    VARCHAR(255) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT fk_patients_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE medical_records (                      -- champs à chiffrer côté Laravel (casts encrypted)
  id                 BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  patient_id         BIGINT UNSIGNED NOT NULL UNIQUE,
  medical_history    TEXT NULL,                     -- antécédents
  allergies          TEXT NULL,                     -- dont produits de contraste
  current_treatments TEXT NULL,
  contraindications  TEXT NULL,                     -- pacemaker, grossesse, implants, claustrophobie
  created_at         TIMESTAMP NULL,
  updated_at         TIMESTAMP NULL,
  CONSTRAINT fk_records_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
) ENGINE=InnoDB
SQL);
    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS medical_records');
        DB::statement('DROP TABLE IF EXISTS patients');
        DB::statement('DROP TABLE IF EXISTS account_requests');
    }
};
