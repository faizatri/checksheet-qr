-- ============================================================
-- Checksheet QR - skema database (MySQL / MariaDB)
-- Pilih SALAH SATU: import file ini, ATAU jalankan `php spark migrate`.
-- Jangan dua-duanya (tabel akan bentrok).
-- Login awal: admin / admin123  (segera ganti setelah login)
-- ============================================================

CREATE DATABASE IF NOT EXISTS `checksheet`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `checksheet`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `findings`;
DROP TABLE IF EXISTS `audits`;
DROP TABLE IF EXISTS `submission_answers`;
DROP TABLE IF EXISTS `submissions`;
DROP TABLE IF EXISTS `assets`;
DROP TABLE IF EXISTS `template_items`;
DROP TABLE IF EXISTS `templates`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `users` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`          VARCHAR(100) NOT NULL,
  `username`      VARCHAR(50)  NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role`          VARCHAR(20)  NOT NULL DEFAULT 'supervisor',
  `is_active`     TINYINT(1)   NOT NULL DEFAULT 1,
  `created_at`    DATETIME NULL,
  `updated_at`    DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `templates` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(150) NOT NULL,
  `description` TEXT NULL,
  `created_at`  DATETIME NULL,
  `updated_at`  DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `template_items` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `template_id` INT UNSIGNED NOT NULL,
  `label`       VARCHAR(255) NOT NULL,
  `type`        VARCHAR(20)  NOT NULL DEFAULT 'ok_ng', -- ok_ng | number | text | photo
  `unit`        VARCHAR(20)  NULL,
  `min_value`   DECIMAL(12,3) NULL,
  `max_value`   DECIMAL(12,3) NULL,
  `is_required` TINYINT(1)   NOT NULL DEFAULT 1,
  `sort_order`  INT          NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `template_id` (`template_id`),
  CONSTRAINT `fk_items_template` FOREIGN KEY (`template_id`)
    REFERENCES `templates` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `assets` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code`        VARCHAR(50)  NOT NULL,
  `name`        VARCHAR(150) NOT NULL,
  `location`    VARCHAR(150) NULL,
  `description` TEXT NULL,
  `template_id` INT UNSIGNED NULL,
  `is_active`   TINYINT(1)   NOT NULL DEFAULT 1,
  `created_at`  DATETIME NULL,
  `updated_at`  DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `template_id` (`template_id`),
  CONSTRAINT `fk_assets_template` FOREIGN KEY (`template_id`)
    REFERENCES `templates` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `submissions` (
  `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `asset_id`       INT UNSIGNED NOT NULL,
  `template_id`    INT UNSIGNED NULL,
  `submitter_name` VARCHAR(100) NOT NULL,
  `notes`          TEXT NULL,
  `overall_status` VARCHAR(5)  NOT NULL DEFAULT 'OK', -- OK | NG
  `submitted_at`   DATETIME NOT NULL,
  `ip_address`     VARCHAR(45) NULL,
  PRIMARY KEY (`id`),
  KEY `asset_id` (`asset_id`),
  KEY `submitted_at` (`submitted_at`),
  CONSTRAINT `fk_sub_asset` FOREIGN KEY (`asset_id`)
    REFERENCES `assets` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `submission_answers` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `submission_id` INT UNSIGNED NOT NULL,
  `item_id`       INT UNSIGNED NULL,
  `item_label`    VARCHAR(255) NOT NULL,
  `item_type`     VARCHAR(20)  NOT NULL,
  `item_unit`     VARCHAR(20)  NULL,
  `value`         TEXT NULL,
  `status`        VARCHAR(5)   NULL, -- OK | NG | NULL
  `photo_path`    VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  KEY `submission_id` (`submission_id`),
  CONSTRAINT `fk_ans_sub` FOREIGN KEY (`submission_id`)
    REFERENCES `submissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `findings` (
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

CREATE TABLE `audits` (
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

-- ------------------------------------------------------------
-- Data awal: akun admin (password: admin123)
-- ------------------------------------------------------------
INSERT INTO `users` (`name`,`username`,`password_hash`,`role`,`is_active`,`created_at`,`updated_at`)
VALUES ('Administrator','admin','$2y$10$6kanQpM2PHe8M.oNDQFOSOZIN0gvI/fP6n8mWrH5b9F4.fXDxMB6e','admin',1,NOW(),NOW());

-- ------------------------------------------------------------
-- Data contoh (opsional, boleh dihapus)
-- ------------------------------------------------------------
INSERT INTO `templates` (`id`,`name`,`description`,`created_at`,`updated_at`)
VALUES (1,'Pemeriksaan Harian Mesin','Contoh template checksheet harian.',NOW(),NOW());

INSERT INTO `template_items` (`template_id`,`label`,`type`,`unit`,`min_value`,`max_value`,`is_required`,`sort_order`) VALUES
(1,'Kondisi mesin bersih','ok_ng',NULL,NULL,NULL,1,1),
(1,'Tidak ada kebocoran oli','ok_ng',NULL,NULL,NULL,1,2),
(1,'Suhu mesin','number','C',40,90,1,3),
(1,'Tekanan angin','number','bar',5,8,1,4),
(1,'Catatan kondisi lain','text',NULL,NULL,NULL,0,5),
(1,'Foto kondisi mesin','photo',NULL,NULL,NULL,0,6);

INSERT INTO `assets` (`code`,`name`,`location`,`description`,`template_id`,`is_active`,`created_at`,`updated_at`)
VALUES ('MESIN-001','Mesin Press 01','Line 1','Objek contoh.',1,1,NOW(),NOW());
