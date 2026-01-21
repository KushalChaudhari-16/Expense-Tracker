-- Expense Tracker - Starter schema (MySQL/MariaDB)
-- Create DB in phpMyAdmin first: expense_tracker
-- Then import this file.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- ----------------------------
-- users
-- ----------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `userid` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `salary` INT DEFAULT 0,
  PRIMARY KEY (`userid`),
  UNIQUE KEY `uniq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- expense
-- ----------------------------
CREATE TABLE IF NOT EXISTS `expense` (
  `Expense_id` INT NOT NULL AUTO_INCREMENT,
  `userid` INT NOT NULL,
  `Expense_name` VARCHAR(150) NOT NULL,
  `Category` VARCHAR(50) NOT NULL,
  `Expense_Amount` INT NOT NULL DEFAULT 0,
  `Expense_Description` TEXT,
  `Expense_Date` DATE NOT NULL,
  `AddTime` INT NOT NULL,
  PRIMARY KEY (`Expense_id`),
  KEY `idx_expense_user_date` (`userid`, `Expense_Date`),
  CONSTRAINT `fk_expense_user` FOREIGN KEY (`userid`) REFERENCES `users` (`userid`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- income
-- ----------------------------
CREATE TABLE IF NOT EXISTS `income` (
  `Income_id` INT NOT NULL AUTO_INCREMENT,
  `userid` INT NOT NULL,
  `Income_name` VARCHAR(150) NOT NULL,
  `Category` VARCHAR(50) NOT NULL,
  `Income_Amount` INT NOT NULL DEFAULT 0,
  `Income_Description` TEXT,
  `Income_Date` DATE NOT NULL,
  `AddTime` INT NOT NULL,
  PRIMARY KEY (`Income_id`),
  KEY `idx_income_user_date` (`userid`, `Income_Date`),
  CONSTRAINT `fk_income_user` FOREIGN KEY (`userid`) REFERENCES `users` (`userid`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- category (used to render icons on dashboard/history)
-- category_icon is typically an HTML snippet (e.g. Font Awesome <i> tag)
-- ----------------------------
CREATE TABLE IF NOT EXISTS `category` (
  `category_id` INT NOT NULL AUTO_INCREMENT,
  `category_name` VARCHAR(50) NOT NULL,
  `category_icon` TEXT NOT NULL,
  PRIMARY KEY (`category_id`),
  UNIQUE KEY `uniq_category_name` (`category_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Basic seed data (edit icons as you like)
INSERT IGNORE INTO `category` (`category_name`, `category_icon`) VALUES
('Groccery', '<i class="fa-solid fa-cart-shopping"></i>'),
('Finance', '<i class="fa-solid fa-coins"></i>'),
('Clothes', '<i class="fa-solid fa-shirt"></i>'),
('Medical', '<i class="fa-solid fa-briefcase-medical"></i>'),
('Education', '<i class="fa-solid fa-graduation-cap"></i>'),
('Insurance', '<i class="fa-solid fa-shield-halved"></i>'),
('Entertainment', '<i class="fa-solid fa-film"></i>'),
('Utilities', '<i class="fa-solid fa-bolt"></i>'),
('Others', '<i class="fa-solid fa-ellipsis"></i>'),
('Salary', '<i class="fa-solid fa-money-check-dollar"></i>');

