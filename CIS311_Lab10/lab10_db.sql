-- Name: Dana Alessa
-- Student ID: 2250030158
-- Lab 10 database

CREATE DATABASE IF NOT EXISTS `lab10_db`;
USE `lab10_db`;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id`       INT NOT NULL AUTO_INCREMENT,
  `name`     VARCHAR(50) NOT NULL,
  `email`    VARCHAR(100) NOT NULL,
  `postcode` CHAR(5) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

INSERT INTO `users` (`name`, `email`, `postcode`) VALUES
('Nora',  'nora@company.com',  '11111'),
('Sarra', 'sarra@company.com', '22222'),
('Dana',  'dana@company.com',  '33333');

DROP TABLE IF EXISTS `grades`;
CREATE TABLE `grades` (
  `student_id` CHAR(5) NOT NULL,
  `midterm`    DECIMAL(5,2) NOT NULL,
  `lab`        DECIMAL(5,2) NOT NULL,
  `project`    DECIMAL(5,2) NOT NULL,
  `final`      DECIMAL(5,2) NOT NULL,
  `total`      DECIMAL(5,2) NOT NULL,
  `grade`      VARCHAR(2) NOT NULL,
  PRIMARY KEY (`student_id`)
) ENGINE=InnoDB;
