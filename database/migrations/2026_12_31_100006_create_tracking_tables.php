<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE notifications (
  id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id        BIGINT UNSIGNED NOT NULL,
  type           VARCHAR(50) NOT NULL,              -- confirmation, reminder, cancellation, postponement, report_ready, slot_free
  message        VARCHAR(255) NOT NULL,
  appointment_id BIGINT UNSIGNED NULL,
  read_at        DATETIME NULL,
  created_at     TIMESTAMP NULL,
  INDEX idx_notifications_user (user_id, read_at),
  CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_notifications_appointment FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE incidents (
  id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reporter_id BIGINT UNSIGNED NOT NULL,
  appointment_id BIGINT UNSIGNED NULL,              -- rendez-vous concerné (facultatif)
  patient_id  BIGINT UNSIGNED NULL,
  room_id     BIGINT UNSIGNED NULL,                 -- salle ou appareil concerné
  type        ENUM('record_error','equipment','technical','medical','patient_alert','access_issue','other') NOT NULL,
  description TEXT NOT NULL,
  severity    ENUM('low','medium','high') NOT NULL DEFAULT 'low',
  status      ENUM('open','in_progress','resolved') NOT NULL DEFAULT 'open',
  handled_by  BIGINT UNSIGNED NULL,
  resolved_at DATETIME NULL,
  created_at  TIMESTAMP NULL,
  updated_at  TIMESTAMP NULL,
  INDEX idx_incidents_status (status),
  CONSTRAINT fk_incidents_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE SET NULL,
  CONSTRAINT fk_incidents_room FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE SET NULL,
  CONSTRAINT fk_incidents_reporter FOREIGN KEY (reporter_id) REFERENCES users(id),
  CONSTRAINT fk_incidents_appointment FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL,
  CONSTRAINT fk_incidents_handler FOREIGN KEY (handled_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE audit_logs (                           -- jamais modifiable depuis l'interface
  id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id       BIGINT UNSIGNED NULL,
  action        VARCHAR(60) NOT NULL,               -- login_success, login_failed, logout, record_view, access_denied, ...
  resource_type VARCHAR(60) NULL,
  resource_id   BIGINT UNSIGNED NULL,
  ip_address    VARCHAR(45) NULL,
  user_agent    VARCHAR(255) NULL,
  status        ENUM('success','failure') NOT NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_audit_user (user_id, created_at),
  INDEX idx_audit_action (action),
  INDEX idx_audit_resource (resource_type, resource_id),
  CONSTRAINT fk_audit_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE verification_codes (                   -- activation, réinitialisation, double authentification
  id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email      VARCHAR(191) NOT NULL,
  purpose    ENUM('activation','password_reset','mfa') NOT NULL,
  code_hash  VARCHAR(255) NOT NULL,                 -- jamais le code en clair
  expires_at DATETIME NOT NULL,                     -- ex. 10 minutes
  attempts   TINYINT UNSIGNED NOT NULL DEFAULT 0,   -- limiter les essais
  used_at    DATETIME NULL,                         -- usage unique
  created_at TIMESTAMP NULL,
  INDEX idx_codes_lookup (email, purpose, expires_at)
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE settings (                             -- règles paramétrables
  setting_key VARCHAR(100) NOT NULL PRIMARY KEY,
  value       VARCHAR(255) NOT NULL,
  description VARCHAR(255) NULL,
  updated_at  TIMESTAMP NULL
) ENGINE=InnoDB
SQL);

        DB::unprepared(<<<'SQL'
CREATE TABLE contact_messages (                     -- formulaire de contact du visiteur
  id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(150) NOT NULL,
  phone      VARCHAR(20) NULL,
  email      VARCHAR(191) NOT NULL,
  message    TEXT NOT NULL,
  is_handled TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL
) ENGINE=InnoDB
SQL);
    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS contact_messages');
        DB::statement('DROP TABLE IF EXISTS settings');
        DB::statement('DROP TABLE IF EXISTS verification_codes');
        DB::statement('DROP TABLE IF EXISTS audit_logs');
        DB::statement('DROP TABLE IF EXISTS incidents');
        DB::statement('DROP TABLE IF EXISTS notifications');
    }
};
