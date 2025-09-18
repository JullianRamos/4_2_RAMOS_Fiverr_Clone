-- database.sql
-- Fiverr Clone minimal schema with one-offer-per-client-per-proposal rule
-- Import this via phpMyAdmin or mysql CLI if you prefer manual setup.

CREATE DATABASE IF NOT EXISTS `fiverr_clone` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `fiverr_clone`;

-- Clients
CREATE TABLE IF NOT EXISTS `clients` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Proposals from freelancers
CREATE TABLE IF NOT EXISTS `proposals` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `freelancer_name` VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Offers submitted by clients to proposals
CREATE TABLE IF NOT EXISTS `offers` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `proposal_id` INT UNSIGNED NOT NULL,
  `client_id` INT UNSIGNED NOT NULL,
  `amount` DECIMAL(10,2) UNSIGNED NOT NULL,
  `message` TEXT,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_offer` (`proposal_id`, `client_id`),
  INDEX `idx_offer_proposal` (`proposal_id`),
  INDEX `idx_offer_client` (`client_id`),
  CONSTRAINT `fk_offers_proposal` FOREIGN KEY (`proposal_id`) REFERENCES `proposals`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_offers_client` FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed demo data
INSERT INTO `clients` (`name`) VALUES ('Acme Corp'), ('Globex LLC')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `proposals` (`title`, `description`, `freelancer_name`) VALUES
  ('Build a Marketing Website', 'I will build a modern responsive marketing website.', 'Jane Freelancer'),
  ('Mobile App UI/UX Design', 'I will design a sleek UI/UX for your mobile app.', 'John Designer')
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `description` = VALUES(`description`), `freelancer_name` = VALUES(`freelancer_name`);
