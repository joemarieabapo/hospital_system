-- Hospital Management System Database
-- Run this in phpMyAdmin or MySQL command line

CREATE DATABASE IF NOT EXISTS hospital_db;
USE hospital_db;

-- Users table (for authentication)
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'doctor', 'nurse') NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Doctors table (detailed info)
CREATE TABLE IF NOT EXISTS doctors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE,
    specialization VARCHAR(100),
    phone VARCHAR(20),
    experience_years INT,
    consultation_fee DECIMAL(10,2),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Patients table
CREATE TABLE IF NOT EXISTS patients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other'),
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    blood_group VARCHAR(5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Appointments table
CREATE TABLE IF NOT EXISTS appointments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status ENUM('scheduled', 'completed', 'cancelled') DEFAULT 'scheduled',
    symptoms TEXT,
    diagnosis TEXT,
    prescription TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
);

-- Bills table
CREATE TABLE IF NOT EXISTS bills (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    appointment_id INT,
    bill_date DATE NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    paid_amount DECIMAL(10,2) DEFAULT 0,
    payment_status ENUM('pending', 'partial', 'paid') DEFAULT 'pending',
    payment_method ENUM('cash', 'card', 'insurance', 'online') NULL,
    description TEXT,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL
);

-- Sample Users (passwords are hashed: 'admin123', 'doctor123', 'nurse123')
INSERT INTO users (username, password, role, full_name, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'John Administrator', 'admin@hospital.com'),
('dr_smith', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor', 'Dr. Sarah Smith', 'sarah.smith@hospital.com'),
('nurse_johnson', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'nurse', 'Nurse Emily Johnson', 'emily.j@hospital.com');

-- Sample Doctors
INSERT INTO doctors (user_id, specialization, phone, experience_years, consultation_fee) VALUES
(2, 'Cardiologist', '+1234567890', 12, 150.00);

-- Add another doctor without user account
INSERT INTO doctors (specialization, phone, experience_years, consultation_fee) VALUES
('Pediatrician', '+1234567891', 8, 100.00),
('Dermatologist', '+1234567892', 5, 120.00);

-- Sample Patients
INSERT INTO patients (first_name, last_name, date_of_birth, gender, phone, email, address, blood_group) VALUES
('John', 'Doe', '1985-03-15', 'Male', '+123456789', 'john.doe@email.com', '123 Main St, New York', 'O+'),
('Jane', 'Smith', '1990-07-22', 'Female', '+123456788', 'jane.smith@email.com', '456 Oak Ave, Los Angeles', 'A+'),
('Bob', 'Johnson', '1978-11-05', 'Male', '+123456787', 'bob.j@email.com', '789 Pine Rd, Chicago', 'B+'),
('Alice', 'Williams', '1995-01-30', 'Female', '+123456786', 'alice.w@email.com', '321 Elm St, Houston', 'AB+');

-- Sample Appointments
INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status, symptoms) VALUES
(1, 1, CURDATE(), '09:00:00', 'scheduled', 'Chest pain and shortness of breath'),
(2, 2, CURDATE(), '10:30:00', 'scheduled', 'Fever and cough for 3 days'),
(3, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '14:00:00', 'scheduled', 'Routine checkup'),
(1, 3, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '11:00:00', 'scheduled', 'Skin rash on arms');

-- Sample Bills
INSERT INTO bills (patient_id, appointment_id, bill_date, total_amount, paid_amount, payment_status, description) VALUES
(1, 1, CURDATE(), 150.00, 150.00, 'paid', 'Consultation fee'),
(2, 2, CURDATE(), 100.00, 50.00, 'partial', 'Consultation + Medicine'),
(3, 3, CURDATE(), 120.00, 0, 'pending', 'Dermatology consultation');
