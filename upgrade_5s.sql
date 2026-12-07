-- ============================================================
-- Upgrade fitur 5S (temuan/follow-up + audit).
-- Untuk database yang SUDAH berisi data (mis. di hosting).
-- Cara: phpMyAdmin -> pilih database -> tab Import -> pilih file ini.
-- Aman dijalankan ulang (CREATE TABLE IF NOT EXISTS). Data lama tidak disentuh.
-- ============================================================

CREATE TABLE IF NOT EXISTS `findings` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `asset_id`      INT UNSIGNED NULL,
  `submission_id` INT UNSIGNED NULL,
  `audit_id`      INT UNSIGNED NULL,
  `title`         VARCHAR(255) NOT NULL,
  `detail`        TEXT NULL,
  `due_date`      DATE NOT NULL,
  `status`        VARCHAR(10) NOT NULL DEFAULT 'open', -- open | done
  `created_by`    VARCHAR(100) NOT NULL,
  `created_at`    DATETIME NOT NULL,
  `closed_at`     DATETIME NULL,
  `closed_by`     VARCHAR(100) NULL,
  PRIMARY KEY (`id`),
  KEY `status_due_date` (`status`,`due_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `audits` (
  `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `audit_date`      DATE NOT NULL,
  `auditor_name`    VARCHAR(100) NOT NULL,
  `s_seiri`         TINYINT UNSIGNED NOT NULL,
  `s_seiton`        TINYINT UNSIGNED NOT NULL,
  `s_seiso`         TINYINT UNSIGNED NOT NULL,
  `s_seiketsu`      TINYINT UNSIGNED NOT NULL,
  `s_shitsuke`      TINYINT UNSIGNED NOT NULL,
  `score_pct`       TINYINT UNSIGNED NOT NULL,
  `notes`           TEXT NULL,
  `next_audit_date` DATE NULL,
  `created_at`      DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_date` (`audit_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
