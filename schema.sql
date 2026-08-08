CREATE DATABASE IF NOT EXISTS `tolmon_dental` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `tolmon_dental`;

CREATE TABLE IF NOT EXISTS `users` (
  `user_id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `phone` VARCHAR(20) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'dentist', 'receptionist', 'patient') NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `patients` (
  `patient_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `gender` ENUM('Male', 'Female', 'Other') NOT NULL,
  `dob` DATE NOT NULL,
  `address` TEXT NULL,
  `medical_history` TEXT NULL,
  `allergies` TEXT NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `dentists` (
  `dentist_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `specialization` VARCHAR(100) NOT NULL,
  `license_number` VARCHAR(50) NOT NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `appointments` (
  `appointment_id` INT AUTO_INCREMENT PRIMARY KEY,
  `patient_id` INT NOT NULL,
  `dentist_id` INT NOT NULL,
  `appointment_date` DATE NOT NULL,
  `appointment_time` TIME NOT NULL,
  `status` ENUM('Pending', 'Confirmed', 'Checked-In', 'Completed', 'Cancelled') DEFAULT 'Pending',
  `reason` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`patient_id`) ON DELETE CASCADE,
  FOREIGN KEY (`dentist_id`) REFERENCES `dentists`(`dentist_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `treatments` (
  `treatment_id` INT AUTO_INCREMENT PRIMARY KEY,
  `appointment_id` INT NOT NULL,
  `diagnosis` TEXT NOT NULL,
  `treatment_plan` TEXT NOT NULL,
  `cost` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `xray_image` VARCHAR(255) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`appointment_id`) REFERENCES `appointments`(`appointment_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `prescriptions` (
  `prescription_id` INT AUTO_INCREMENT PRIMARY KEY,
  `treatment_id` INT NOT NULL,
  `medicine_name` VARCHAR(100) NOT NULL,
  `dosage` VARCHAR(50) NOT NULL,
  `instructions` TEXT NOT NULL,
  FOREIGN KEY (`treatment_id`) REFERENCES `treatments`(`treatment_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `inventory` (
  `item_id` INT AUTO_INCREMENT PRIMARY KEY,
  `item_name` VARCHAR(100) NOT NULL,
  `category` ENUM('Equipment', 'Instrument', 'Medicine', 'Consumable') NOT NULL,
  `quantity` INT NOT NULL DEFAULT 0,
  `min_stock_level` INT NOT NULL DEFAULT 5,
  `expiry_date` DATE NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default password for all accounts: Password123
INSERT INTO `users` (`user_id`, `full_name`, `email`, `phone`, `password`, `role`) VALUES
(1, 'System Administrator', 'admin@tolmon.co.ke', '+254711000000', '$2y$10$wT33Zz96b.Cg1/gWfE/Rvu3s1j/N6LqXv.Hq5D9C4qgM9Z7M3hS6G', 'admin'),
(2, 'Dr. Hassan Mohamed', 'dr.hassan@tolmon.co.ke', '+254722111222', '$2y$10$wT33Zz96b.Cg1/gWfE/Rvu3s1j/N6LqXv.Hq5D9C4qgM9Z7M3hS6G', 'dentist'),
(3, 'Mercy Wanjiku', 'reception@tolmon.co.ke', '+254733333444', '$2y$10$wT33Zz96b.Cg1/gWfE/Rvu3s1j/N6LqXv.Hq5D9C4qgM9Z7M3hS6G', 'receptionist'),
(4, 'John Otieno', 'john.otieno@gmail.com', '+254700555666', '$2y$10$wT33Zz96b.Cg1/gWfE/Rvu3s1j/N6LqXv.Hq5D9C4qgM9Z7M3hS6G', 'patient');

INSERT INTO `dentists` (`dentist_id`, `user_id`, `specialization`, `license_number`) VALUES
(1, 2, 'Orthodontics & General Dentistry', 'KMPDC/DENT/8841');

INSERT INTO `patients` (`patient_id`, `user_id`, `gender`, `dob`, `address`, `medical_history`, `allergies`) VALUES
(1, 4, 'Male', '1995-04-12', 'Parklands, Nairobi', 'None', 'Penicillin');

INSERT INTO `inventory` (`item_name`, `category`, `quantity`, `min_stock_level`, `expiry_date`) VALUES
('Amoxicillin 500mg', 'Medicine', 120, 20, '2027-12-31'),
('Dental Examination Kits', 'Instrument', 15, 5, NULL),
('Latex Medical Gloves (Box)', 'Consumable', 4, 10, '2028-05-01');

-- Password for Admin: admin123
-- Password for Dentist, Receptionist, Patient: Password123
INSERT INTO `users` (`user_id`, `full_name`, `email`, `phone`, `password`, `role`) VALUES
(1, 'System Administrator', 'admin@tolmon.co.ke', '+254711000000', '$2y$10$8k0b9/4G04PzD0d2G/bJ2.QzPZ1R3v3/6G7g4x/h2dK9K.9G8wH/.', 'admin'),
(2, 'Dr. Hassan Mohamed', 'dr.hassan@tolmon.co.ke', '+254722111222', '$2y$10$wT33Zz96b.Cg1/gWfE/Rvu3s1j/N6LqXv.Hq5D9C4qgM9Z7M3hS6G', 'dentist'),
(3, 'Mercy Wanjiku', 'reception@tolmon.co.ke', '+254733333444', '$2y$10$wT33Zz96b.Cg1/gWfE/Rvu3s1j/N6LqXv.Hq5D9C4qgM9Z7M3hS6G', 'receptionist'),
(4, 'John Otieno', 'john.otieno@gmail.com', '+254700555666', '$2y$10$wT33Zz96b.Cg1/gWfE/Rvu3s1j/N6LqXv.Hq5D9C4qgM9Z7M3hS6G', 'patient');