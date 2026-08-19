-- Run this in phpMyAdmin (SQL tab) on your existing database
-- if the tables are not already set up with these exact columns.

CREATE TABLE IF NOT EXISTS `register` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `org_name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `first_name` VARCHAR(100) NOT NULL,
  `last_name` VARCHAR(100) NOT NULL,
  `mobile` VARCHAR(15) NOT NULL,
  `reg_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `add_internship` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `company_id` INT(11) NOT NULL,
  `internship_name` VARCHAR(150) NOT NULL,
  `location` VARCHAR(150) NOT NULL,
  `duration` VARCHAR(50) NOT NULL,
  `stipend` VARCHAR(50) NOT NULL,
  `last_date` DATE NOT NULL,
  `posted_by` VARCHAR(150) DEFAULT NULL,
  `posted_on` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_add_internship_company` (`company_id`),
  CONSTRAINT `fk_add_internship_company` FOREIGN KEY (`company_id`) REFERENCES `register` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
