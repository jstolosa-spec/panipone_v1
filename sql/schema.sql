-- PanipOne — Barangay Management System
-- MySQL schema + seed data

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS users (
    id            VARCHAR(64) PRIMARY KEY,
    email         VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('admin','captain','secretary','tanod','kagawad','resident') NOT NULL,
    name          VARCHAR(190) NOT NULL,
    resident_id   VARCHAR(64) NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_users_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS residents (
    id              VARCHAR(64) PRIMARY KEY,
    first_name      VARCHAR(120) NOT NULL,
    middle_name     VARCHAR(120) NULL,
    last_name       VARCHAR(120) NOT NULL,
    birth_date      DATE NULL,
    gender          ENUM('Male','Female','Other') NULL,
    civil_status    ENUM('Single','Married','Widowed','Separated','Divorced') NULL,
    address         VARCHAR(255) NULL,
    household_id    VARCHAR(64) NULL,
    is_voter        TINYINT(1) NOT NULL DEFAULT 0,
    is_senior       TINYINT(1) NOT NULL DEFAULT 0,
    is_pwd          TINYINT(1) NOT NULL DEFAULT 0,
    is_solo_parent  TINYINT(1) NOT NULL DEFAULT 0,
    contact_number  VARCHAR(32) NULL,
    status          ENUM('active','deceased','moved') NOT NULL DEFAULT 'active',
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_residents_name (last_name, first_name),
    INDEX idx_residents_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS certificates (
    id            VARCHAR(64) PRIMARY KEY,
    type          ENUM('clearance','residency','indigency','business') NOT NULL,
    resident_id   VARCHAR(64) NOT NULL,
    purpose       VARCHAR(255) NULL,
    issued_by     VARCHAR(64) NULL,
    issued_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status        ENUM('pending','processing','ready','released','rejected') NOT NULL DEFAULT 'pending',
    CONSTRAINT fk_cert_resident FOREIGN KEY (resident_id) REFERENCES residents(id) ON DELETE CASCADE,
    INDEX idx_cert_status (status),
    INDEX idx_cert_type (type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS blotters (
    id              VARCHAR(64) PRIMARY KEY,
    complainant     VARCHAR(190) NOT NULL,
    respondent_name VARCHAR(190) NOT NULL,
    incident_type   VARCHAR(120) NOT NULL,
    description     TEXT NULL,
    location        VARCHAR(255) NULL,
    incident_date   DATETIME NULL,
    status          ENUM('new','ongoing','resolved','closed') NOT NULL DEFAULT 'new',
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_blotter_status (status),
    INDEX idx_blotter_date (incident_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS businesses (
    id            VARCHAR(64) PRIMARY KEY,
    owner_id      VARCHAR(64) NULL,
    business_name VARCHAR(190) NOT NULL,
    business_type VARCHAR(120) NULL,
    address       VARCHAR(255) NULL,
    permit_number VARCHAR(64) NULL,
    expiry_date   DATE NULL,
    status        ENUM('active','expired','revoked') NOT NULL DEFAULT 'active',
    INDEX idx_businesses_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS service_listings (
    id           VARCHAR(64) PRIMARY KEY,
    provider_id  VARCHAR(64) NOT NULL,
    category     VARCHAR(64) NOT NULL,
    skill_name   VARCHAR(190) NOT NULL,
    description  TEXT NULL,
    price_range  VARCHAR(16) NOT NULL DEFAULT 'PP',
    availability ENUM('Available','Busy','Offline') NOT NULL DEFAULT 'Available',
    is_hirable   TINYINT(1) NOT NULL DEFAULT 1,
    rating       DECIMAL(3,2) NOT NULL DEFAULT 0.00,
    reviews      INT NOT NULL DEFAULT 0,
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_service_provider FOREIGN KEY (provider_id) REFERENCES residents(id) ON DELETE CASCADE,
    INDEX idx_service_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS appointments (
    id               VARCHAR(64) PRIMARY KEY,
    resident_id      VARCHAR(64) NOT NULL,
    service_type     VARCHAR(120) NOT NULL,
    appointment_date DATETIME NOT NULL,
    status           ENUM('scheduled','completed','cancelled') NOT NULL DEFAULT 'scheduled',
    notes            TEXT NULL,
    CONSTRAINT fk_appt_resident FOREIGN KEY (resident_id) REFERENCES residents(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS attendance (
    id                  BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    personnel_id        VARCHAR(64) NOT NULL,
    timestamp           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    type                ENUM('IN','OUT') NOT NULL,
    verification_method VARCHAR(64) NOT NULL DEFAULT 'facial_recognition',
    INDEX idx_attendance_personnel (personnel_id),
    INDEX idx_attendance_ts (timestamp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS announcements (
    id           VARCHAR(64) PRIMARY KEY,
    title        VARCHAR(190) NOT NULL,
    content      TEXT NOT NULL,
    type         ENUM('emergency','news','event') NOT NULL DEFAULT 'news',
    published_by VARCHAR(64) NULL,
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_announcements_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
