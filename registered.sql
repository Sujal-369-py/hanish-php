create database registered;
use registered;

CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(30) NOT NULL UNIQUE, 
  `email` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL, 
  `reg_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);