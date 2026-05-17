-- WAMP/XAMPP Database Schema Setup
-- Database: project

CREATE DATABASE IF NOT EXISTS `project`;
USE `project`;

-- Table structure for students
CREATE TABLE IF NOT EXISTS `students` (
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `dob` varchar(30) NOT NULL,
  `branch` varchar(50) NOT NULL,
  `year` int(11) NOT NULL,
  `cpi` decimal(4,2) NOT NULL,
  `12p` decimal(5,2) NOT NULL,
  `10p` decimal(5,2) NOT NULL,
  `pwd` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `degree` varchar(50) NOT NULL,
  `resume` varchar(255) DEFAULT ' ',
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for companys
CREATE TABLE IF NOT EXISTS `companys` (
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pwd` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `location` varchar(100) NOT NULL,
  `ceo` varchar(100) NOT NULL,
  `cto` varchar(100) NOT NULL,
  `hr` varchar(100) NOT NULL,
  `worth` varchar(100) NOT NULL,
  `founded` varchar(50) NOT NULL,
  `founder` varchar(100) NOT NULL,
  `resume` varchar(255) DEFAULT ' ',
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for vacancy
CREATE TABLE IF NOT EXISTS `vacancy` (
  `job_id` int(11) NOT NULL AUTO_INCREMENT,
  `company_name` varchar(100) NOT NULL,
  `job_title` varchar(100) NOT NULL,
  `salary` decimal(10,2) NOT NULL,
  `location` varchar(100) NOT NULL,
  `deadline` date DEFAULT NULL,
  `bond` int(11) DEFAULT NULL,
  `age_e` int(11) DEFAULT NULL,
  `degree_e` varchar(50) DEFAULT NULL,
  `cpi_e` decimal(4,2) DEFAULT NULL,
  `year_e` int(11) DEFAULT NULL,
  `12p_e` decimal(5,2) DEFAULT NULL,
  `10p_e` decimal(5,2) DEFAULT NULL,
  PRIMARY KEY (`job_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for applications
CREATE TABLE IF NOT EXISTS `applications` (
  `app_id` int(11) NOT NULL AUTO_INCREMENT,
  `job_id` int(11) NOT NULL,
  `s_mail` varchar(100) NOT NULL,
  `c_mail` varchar(100) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`app_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- New table structure for ai_evaluations
CREATE TABLE IF NOT EXISTS `ai_evaluations` (
  `email` varchar(100) NOT NULL,
  `resume_score` int(11) DEFAULT NULL,
  `resume_verdict` varchar(50) DEFAULT NULL,
  `resume_summary` text DEFAULT NULL,
  `aptitude_score` int(11) DEFAULT NULL,
  `technical_score` int(11) DEFAULT NULL,
  `feedback_json` longtext DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`email`),
  FOREIGN KEY (`email`) REFERENCES `students` (`email`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
