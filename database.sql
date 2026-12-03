-- ============================================================
-- Eventra — Event Management System
-- MySQL database dump for phpMyAdmin import
-- ============================================================
-- HOW TO USE:
--   1. Open phpMyAdmin
--   2. Click the "Import" tab (do NOT manually create the DB first;
--      this script creates it for you)
--   3. Choose this file (database.sql) and click "Go"
--   4. Make sure your includes/db.php has matching credentials
--      (default: host=localhost, user=root, password='', db=eventra)
-- ============================================================

CREATE DATABASE IF NOT EXISTS `eventra`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `eventra`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `contact_messages`;
DROP TABLE IF EXISTS `offers`;
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `bookings`;
DROP TABLE IF EXISTS `events`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- Table: users
-- ------------------------------------------------------------
CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `phone` VARCHAR(20) DEFAULT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('user','admin') NOT NULL DEFAULT 'user',
  `security_question` VARCHAR(255) NOT NULL,
  `security_answer_hash` VARCHAR(255) NOT NULL,
  `profile_pic` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: events
-- ------------------------------------------------------------
CREATE TABLE `events` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `category` VARCHAR(80) NOT NULL,
  `description` TEXT NOT NULL,
  `venue` VARCHAR(200) NOT NULL,
  `event_date` DATETIME NOT NULL,
  `price` DECIMAL(10,2) NOT NULL DEFAULT 0,
  `capacity` INT(11) NOT NULL DEFAULT 100,
  `image` VARCHAR(500) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: bookings
-- ------------------------------------------------------------
CREATE TABLE `bookings` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `event_id` INT(11) NOT NULL,
  `tickets` INT(11) NOT NULL,
  `total` DECIMAL(10,2) NOT NULL,
  `booking_code` VARCHAR(40) NOT NULL UNIQUE,
  `status` ENUM('confirmed','cancelled') NOT NULL DEFAULT 'confirmed',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_bookings_user` (`user_id`),
  KEY `fk_bookings_event` (`event_id`),
  CONSTRAINT `fk_bookings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_bookings_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: reviews
-- ------------------------------------------------------------
CREATE TABLE `reviews` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `event_id` INT(11) NOT NULL,
  `rating` INT(11) NOT NULL,
  `comment` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_reviews_user` (`user_id`),
  KEY `fk_reviews_event` (`event_id`),
  CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: offers
-- ------------------------------------------------------------
CREATE TABLE `offers` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `description` TEXT NOT NULL,
  `discount_percent` INT(11) NOT NULL,
  `valid_until` DATE NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: contact_messages
-- ------------------------------------------------------------
CREATE TABLE `contact_messages` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Default users
-- Login credentials:
--   admin@events.com / Admin@123   (security answer: blue)
--   user@events.com  / User@123    (security answer: tommy)
INSERT INTO `users` (`name`, `email`, `phone`, `password_hash`, `role`, `security_question`, `security_answer_hash`) VALUES
('Site Admin', 'admin@events.com', '9999999999',
 '$2y$12$rHCtlm8wU02eVr1ugzdZ.eiUY8bjVqmPFHel8wOPbTqhODoSw64Ci', 'admin',
 'What is your favourite color?',
 '$2y$12$1dy2dlrH7KcEwtE.wPcBzeESlGNif.61Htaw8kH65a1OLkNl.KHQS'),
('Demo User', 'user@events.com', '8888888888',
 '$2y$12$cTFLEyNIWflTt1DFjExpkegV4BsAejXKZARmaoiR8CHb8xlwqDQua', 'user',
 'What is your pet name?',
 '$2y$12$zJ7LYaX.TEhFcLAZFL5H.e4Bf51A1DKURvXj9lr8MFGDGeyUfbIRu');

-- Sample events
INSERT INTO `events` (`title`, `category`, `description`, `venue`, `event_date`, `price`, `capacity`, `image`) VALUES
('Royal Wedding Gala', 'Wedding', 'A grand royal-style wedding celebration with live music, floral decor and gourmet dining.', 'Grand Palace, Mumbai', '2026-06-15 18:00:00', 4500.00, 250, 'https://picsum.photos/seed/wedding1/800/500'),
('Sunset Birthday Bash', 'Birthday', 'Beach-side birthday party with DJ, bonfire, games and a custom cake.', 'Sunset Beach, Goa', '2026-05-20 17:30:00', 1200.00, 80, 'https://picsum.photos/seed/birthday1/800/500'),
('Rockstorm Live Concert', 'Concert', 'Feel the energy with India\'s top rock bands performing live under the stars.', 'NSCI Dome, Mumbai', '2026-07-10 19:00:00', 1999.00, 1200, 'https://picsum.photos/seed/concert1/800/500'),
('Corporate Summit 2026', 'Corporate', 'A premium business networking summit featuring leaders from across industries.', 'Hyatt Regency, Delhi', '2026-08-05 09:30:00', 2500.00, 300, 'https://picsum.photos/seed/corporate1/800/500'),
('Royal Anniversary Night', 'Anniversary', 'Celebrate love with candlelight dinner, live violin and personalised surprises.', 'Taj Lake View, Udaipur', '2026-09-12 20:00:00', 3500.00, 60, 'https://picsum.photos/seed/anniv1/800/500'),
('Diwali Cultural Fest', 'Festival', 'A vibrant night of dance, music, fireworks and authentic Indian cuisine.', 'City Convention Center, Pune', '2026-10-30 18:30:00', 800.00, 500, 'https://picsum.photos/seed/festival1/800/500');

-- Sample offers
INSERT INTO `offers` (`title`, `description`, `discount_percent`, `valid_until`) VALUES
('Early Bird 20% OFF', 'Book any event 30 days in advance and get a flat 20% discount.', 20, '2026-12-31'),
('Festive Special 15%', 'Special discount on all festival category events this season.', 15, '2026-11-30'),
('Group Booking 10%', 'Book 5 or more tickets together and unlock an instant 10% discount.', 10, '2026-12-31');

-- ============================================================
-- DONE — refresh phpMyAdmin to see the new "eventra" database.
-- ============================================================

-- ------------------------------------------------------------
-- ALREADY IMPORTED THE OLD VERSION? Run just this single line
-- in phpMyAdmin → SQL tab to add the new profile picture column
-- without losing your existing data:
--
--   ALTER TABLE `users`
--     ADD COLUMN `profile_pic` VARCHAR(255) DEFAULT NULL AFTER `security_answer_hash`;
-- ------------------------------------------------------------
