-- Hello Shikalbaha database schema (MySQL 5.7+ / MariaDB 10.3+).
-- Safe to run on an empty database. Use database/seed.sql afterwards for the starting content.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS settings (
  k VARCHAR(64) NOT NULL PRIMARY KEY,
  v TEXT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  last_login_at DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Failed admin sign-ins, for throttling. Only a salted hash of the IP is kept.
CREATE TABLE IF NOT EXISTS login_attempts (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  ip_hash CHAR(64) NOT NULL,
  email VARCHAR(190) NOT NULL,
  created_at DATETIME NOT NULL,
  KEY ip_time (ip_hash, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Public form rate limiting. Only a salted hash of the IP is kept.
CREATE TABLE IF NOT EXISTS rate_hits (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  ip_hash CHAR(64) NOT NULL,
  bucket VARCHAR(32) NOT NULL,
  created_at DATETIME NOT NULL,
  KEY ip_bucket_time (ip_hash, bucket, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- "চালু হলে জানান" sign-ups for the missing child alert. Phone is always 01XXXXXXXXX.
CREATE TABLE IF NOT EXISTS alert_signups (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  phone CHAR(11) NOT NULL UNIQUE,
  page VARCHAR(120) NULL,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Stories from the contact page (story) and the home page quick form (story-quick).
CREATE TABLE IF NOT EXISTS stories (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  source ENUM('story','story-quick') NOT NULL,
  name VARCHAR(190) NULL,
  contact VARCHAR(190) NOT NULL,
  message TEXT NULL,
  page VARCHAR(120) NULL,
  status ENUM('new','read','archived') NOT NULL DEFAULT 'new',
  admin_note TEXT NULL,
  created_at DATETIME NOT NULL,
  KEY status_time (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Problem reports. Photos live in storage/uploads/problems as {id}-before.jpg / {id}-after.jpg.
-- A problem shows on the public "সমাধান হয়েছে" list when status = 'fixed', is_public = 1
-- and both photos exist.
CREATE TABLE IF NOT EXISTS problems (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(190) NULL,
  contact VARCHAR(190) NOT NULL,
  place VARCHAR(255) NULL,
  message TEXT NOT NULL,
  public_title VARCHAR(255) NULL,
  public_text TEXT NULL,
  status ENUM('new','in_progress','fixed','rejected') NOT NULL DEFAULT 'new',
  is_public TINYINT(1) NOT NULL DEFAULT 0,
  has_before TINYINT(1) NOT NULL DEFAULT 0,
  has_after TINYINT(1) NOT NULL DEFAULT 0,
  admin_note TEXT NULL,
  page VARCHAR(120) NULL,
  created_at DATETIME NOT NULL,
  fixed_at DATETIME NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY status_time (status, created_at),
  KEY public_list (is_public, status, fixed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS mosques (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  ward TINYINT UNSIGNED NOT NULL,
  name VARCHAR(255) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY ward_order (ward, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- খতিব, ইমাম, পেশ ইমাম ... for each mosque.
CREATE TABLE IF NOT EXISTS mosque_contacts (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  mosque_id INT UNSIGNED NOT NULL,
  role VARCHAR(60) NOT NULL,
  name VARCHAR(190) NOT NULL,
  phone VARCHAR(20) NULL,
  phone_note VARCHAR(120) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  KEY mosque (mosque_id, sort_order),
  CONSTRAINT fk_mc_mosque FOREIGN KEY (mosque_id) REFERENCES mosques(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS schools (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  eiin VARCHAR(20) NULL,
  detail_label VARCHAR(60) NULL,
  detail_value VARCHAR(190) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Cards on the মানুষ page. Photo lives in storage/uploads/people/{photo}.
CREATE TABLE IF NOT EXISTS people (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(190) NOT NULL,
  summary TEXT NULL,
  photo VARCHAR(80) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Real page views per day (admin dashboard only). No IPs or cookies are stored.
CREATE TABLE IF NOT EXISTS page_views (
  day DATE NOT NULL,
  path VARCHAR(64) NOT NULL,
  views INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (day, path)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS schema_migrations (
  version VARCHAR(32) NOT NULL PRIMARY KEY,
  applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO schema_migrations (version) VALUES ('2026_12_17_initial');
