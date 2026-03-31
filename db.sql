-- Database for ISESOD Student Registration
CREATE DATABASE IF NOT EXISTS isesod;
USE isesod;

-- Students table
CREATE TABLE IF NOT EXISTS students (
    
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(25) NOT NULL,
    email VARCHAR(52) UNIQUE NOT NULL,
    phone VARCHAR(20),
    faculty VARCHAR(100) NOT NULL,
    address TEXT,
    document_path VARCHAR(255),
    status ENUM('pending', 'verified', 'rejected') DEFAULT 'pending',
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Faculties table (optional, for dropdown)
CREATE TABLE IF NOT EXISTS faculties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL
);

-- Insert default faculties
INSERT IGNORE INTO faculties (name) VALUES
('RIT'),
('Gestion'),
('Informatique'),
('Droit'),
('Communication'),
('Économie');
