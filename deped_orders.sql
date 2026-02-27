-- deped_orders.sql
-- Import this file in phpMyAdmin or run via MySQL CLI.

CREATE DATABASE IF NOT EXISTS `deped_orders`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `deped_orders`;

CREATE TABLE IF NOT EXISTS `assignment_orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_date` DATE NOT NULL,
  `order_number` VARCHAR(20) NOT NULL,
  `order_year` YEAR NOT NULL,
  `district` VARCHAR(150) NOT NULL,
  `teacher` VARCHAR(200) NOT NULL,
  `school` VARCHAR(200) NOT NULL,
  `conforme_name` VARCHAR(200) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optional sample data (safe to remove if not needed)
INSERT INTO `assignment_orders`
  (`order_date`, `order_number`, `order_year`, `district`, `teacher`, `school`, `conforme_name`)
VALUES
  ('2026-01-15', '001', 2026, 'Southern Leyte II', 'Jean Abarzosa, Teacher I', 'ABC Elementary School', 'John Doe'),
  ('2026-01-21', '002', 2026, 'Southern Leyte I', 'Maria Santos, Teacher II', 'San Roque National High School', 'Jane Cruz'),
  ('2026-02-03', '003', 2026, 'Southern Leyte III', 'Carlos Reyes, Master Teacher I', 'Hingatungan Central School', 'Pedro Lim');
