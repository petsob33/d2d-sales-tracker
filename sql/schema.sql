-- D2D Sales Tracker Database Schema
-- Compatible with MySQL 5.7+

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- Create database (uncomment if needed)
-- CREATE DATABASE IF NOT EXISTS d2d_sales_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE d2d_sales_tracker;

-- Table: users (single user for now)
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: scenarios
CREATE TABLE IF NOT EXISTS `scenarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: objections
CREATE TABLE IF NOT EXISTS `objections` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: doors
CREATE TABLE IF NOT EXISTS `doors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL DEFAULT 1,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `door_number` varchar(50) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `building_name` varchar(255) DEFAULT NULL,
  `result` enum('no_answer','not_interested','busy','aggressive','neutral','interested','follow_up','sale_closed') NOT NULL,
  `scenario_id` int(11) DEFAULT NULL,
  `objection_id` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `date` (`date`),
  KEY `result` (`result`),
  KEY `scenario_id` (`scenario_id`),
  KEY `objection_id` (`objection_id`),
  CONSTRAINT `doors_ibfk_1` FOREIGN KEY (`scenario_id`) REFERENCES `scenarios` (`id`) ON DELETE SET NULL,
  CONSTRAINT `doors_ibfk_2` FOREIGN KEY (`objection_id`) REFERENCES `objections` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: sales
CREATE TABLE IF NOT EXISTS `sales` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `door_id` int(11) NOT NULL,
  `product_type` varchar(255) DEFAULT NULL,
  `commission_value` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `door_id` (`door_id`),
  CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`door_id`) REFERENCES `doors` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: goals
CREATE TABLE IF NOT EXISTS `goals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL DEFAULT 1,
  `goal_type` enum('doors','conversations','sales','revenue') NOT NULL,
  `goal_value` decimal(10,2) NOT NULL,
  `period_type` enum('daily','weekly','monthly') NOT NULL,
  `period_value` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `goal_type` (`goal_type`),
  KEY `period_type` (`period_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: milestones
CREATE TABLE IF NOT EXISTS `milestones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `requirement_type` enum('doors_count','sales_count','revenue_amount') NOT NULL,
  `requirement_value` decimal(10,2) NOT NULL,
  `achieved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `requirement_type` (`requirement_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default scenarios (ignore duplicates)
INSERT IGNORE INTO `scenarios` (`name`) VALUES
('Cold contact'),
('Existing customer'),
('Internet discussion'),
('Tariff discussion'),
('Follow up'),
('Technical consultation');

-- Insert default objections (ignore duplicates)
INSERT IGNORE INTO `objections` (`name`) VALUES
('No interest'),
('Already satisfied'),
('Too expensive'),
('Contract concern'),
('Not the decision maker'),
('Bad experience with provider');

-- Insert default milestones (ignore duplicates)
INSERT IGNORE INTO `milestones` (`name`, `requirement_type`, `requirement_value`) VALUES
('First Sale', 'sales_count', 1),
('10 Sales', 'sales_count', 10),
('100 Doors', 'doors_count', 100),
('500 Doors', 'doors_count', 500),
('1000 Doors', 'doors_count', 1000),
('$1000 Earned', 'revenue_amount', 1000),
('$5000 Earned', 'revenue_amount', 5000),
('$10000 Earned', 'revenue_amount', 10000);

-- Insert default user (password: 'admin123' - CHANGE THIS!)
-- Password hash for 'admin123' (generated with password_hash('admin123', PASSWORD_DEFAULT))
-- Use INSERT IGNORE to avoid duplicate key errors if user already exists
-- Note: This hash will be regenerated each time schema is imported, use fix-password.php to update existing users
INSERT IGNORE INTO `users` (`email`, `password_hash`) VALUES
('admin@example.com', '$2y$12$B1xEMse.k.0KmQiSOGOzk.6pYghLBsWkORbG0GzK/XdtgQnfMDmii');
