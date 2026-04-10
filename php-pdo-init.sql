-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 17 mars 2026 à 17:34
-- Version du serveur : 8.2.0
-- Version de PHP : 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `php-pdo-init`
--
CREATE DATABASE IF NOT EXISTS `portfolio` DEFAULT CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci;
USE `portfolio`;
  

-- --------------------------------------------------------
-- Table `portfolio`.`users`
--
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` INT NOT NULL UNIQUE AUTO_INCREMENT,
  `firstName` VARCHAR(45) NOT NULL,
  `lastName` VARCHAR(45) NOT NULL,
  `email` VARCHAR(45) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` INT NOT NULL,
  `formation` varchar(255),
  `goal` varchar(255),
  PRIMARY KEY (`id_user`))
ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `image` (
  `id_image` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id_image`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id_user`) ON DELETE CASCADE
)
ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `project` (
  `id_project` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `constraints` TEXT NOT NULL,
  `technologies` TEXT NOT NULL,
  PRIMARY KEY (`id_project`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
)
ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `portfolio` (
  `id_portfolio` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `user_name` VARCHAR(255) NOT NULL,
  `short_description` TEXT NOT NULL,
  `description` TEXT NOT NULL,
  PRIMARY KEY (`id_portfolio`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id_user`) ON DELETE CASCADE
)
ENGINE=InnoDB;


CREATE TABLE link (
  `id_link` INT AUTO_INCREMENT PRIMARY KEY,
  `portfolio_id` INT,
  `url` VARCHAR(255),
  `type` VARCHAR(50),
  FOREIGN KEY (`portfolio_id`) REFERENCES `portfolio`(`id_portfolio`) ON DELETE CASCADE
)
ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `contact` (
  `id_contact` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  PRIMARY KEY (`id_contact`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id_user`) ON DELETE CASCADE
)
ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `experience` (
  `id_experience` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `company_name` VARCHAR(255),
  `description` TEXT,
  `position` VARCHAR(255),
  `start_date` DATE,
  `end_date` DATE, 
  PRIMARY KEY (`id_experience`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id_user`) ON DELETE CASCADE
)
ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `skills` (
  `id_skills` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `competence_name` VARCHAR(255),
  `category` VARCHAR(255),
  PRIMARY KEY (`id_skills`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id_user`) ON DELETE CASCADE
)
ENGINE = InnoDB;


--------------------------------------------------------
-- Contraintes pour les tables exportées
--

