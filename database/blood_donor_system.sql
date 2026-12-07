-- ============================================================
-- Blood Donor Management System
-- Redesigned database structure
-- Import this file in phpMyAdmin (XAMPP) to create the database
-- ============================================================

CREATE DATABASE IF NOT EXISTS `blood_donor_system` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `blood_donor_system`;

-- ------------------------------------------------------------
-- Table: admin  (Administrator accounts)
-- ------------------------------------------------------------
CREATE TABLE `admin` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin login -> username: admin | password: admin123
-- Sample records intentionally omitted from this public repository.
-- ------------------------------------------------------------
-- Table: donor  (Donor accounts / identity details)
-- ------------------------------------------------------------
CREATE TABLE `donor` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `guardian_name` VARCHAR(100) NOT NULL,
  `gender` ENUM('Male','Female') NOT NULL,
  `dob` DATE NOT NULL,
  `weight` INT(11) NOT NULL,
  `blood_group` VARCHAR(3) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `address` VARCHAR(150) NOT NULL,
  `contact` VARCHAR(15) NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Demo donor login -> username: demo | password: donor123
-- Sample records intentionally omitted from this public repository.
-- ------------------------------------------------------------
-- Table: blood  (Blood collection / inventory records)
-- ------------------------------------------------------------
CREATE TABLE `blood` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `donor_id` INT(11) NULL,
  `donor_name` VARCHAR(100) NOT NULL,
  `gender` ENUM('Male','Female') NOT NULL,
  `dob` DATE NOT NULL,
  `weight` INT(11) NOT NULL,
  `blood_group` VARCHAR(3) NOT NULL,
  `address` VARCHAR(150) NOT NULL,
  `contact` VARCHAR(15) NOT NULL,
  `quantity_ml` INT(11) NOT NULL,
  `collection_date` DATE NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `donor_id` (`donor_id`),
  CONSTRAINT `fk_blood_donor` FOREIGN KEY (`donor_id`) REFERENCES `donor` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample records intentionally omitted from this public repository.
-- ------------------------------------------------------------
-- Table: campaigns  (Blood donation campaigns / drives)
-- ------------------------------------------------------------
CREATE TABLE `campaigns` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `campaign_name` VARCHAR(150) NOT NULL,
  `organizer_name` VARCHAR(100) NOT NULL,
  `contact_phone` VARCHAR(15) NOT NULL,
  `campaign_date` DATE NOT NULL,
  `venue` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample records intentionally omitted from this public repository.
-- ------------------------------------------------------------
-- Table: announcements  (Urgent notices / general announcements)
-- ------------------------------------------------------------
CREATE TABLE `announcements` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(150) NOT NULL,
  `blood_group_needed` VARCHAR(3) NOT NULL,
  `announcement_date` DATE NOT NULL,
  `organizer` VARCHAR(100) NOT NULL,
  `requirements` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample records intentionally omitted from this public repository.
