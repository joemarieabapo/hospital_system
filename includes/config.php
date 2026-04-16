<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'hospital_db');
define('DB_USER', 'root');
define('DB_PASS', '');

class Database {
    private static $instance = null;
    private $conn;
    
    private function __construct() {
        try {
            // First connect without database to create it if needed
            $this->createDatabaseIfNotExists();
            
            // Then connect to the specific database
            $this->conn = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                array(
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                )
            );
            
            // Create tables if they don't exist
            $this->createTablesIfNotExists();
            
        } catch(PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
    
    private function createDatabaseIfNotExists() {
        try {
            // Connect without database name
            $tempConn = new PDO(
                "mysql:host=" . DB_HOST . ";charset=utf8mb4",
                DB_USER,
                DB_PASS
            );
            $tempConn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Create database if not exists
            $tempConn->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
            $tempConn = null;
            
        } catch(PDOException $e) {
            die("Failed to create database: " . $e->getMessage());
        }
    }
    
    private function createTablesIfNotExists() {
        try {
            // Users table
            $this->conn->exec("CREATE TABLE IF NOT EXISTS users (
                id INT PRIMARY KEY AUTO_INCREMENT,
                username VARCHAR(50) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL,
                role ENUM('admin', 'doctor', 'nurse') NOT NULL,
                full_name VARCHAR(100) NOT NULL,
                email VARCHAR(100),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");
            
            // Doctors table
            $this->conn->exec("CREATE TABLE IF NOT EXISTS doctors (
                id INT PRIMARY KEY AUTO_INCREMENT,
                user_id INT UNIQUE,
                specialization VARCHAR(100),
                phone VARCHAR(20),
                experience_years INT,
                consultation_fee DECIMAL(10,2),
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )");
            
            // Patients table
            $this->conn->exec("CREATE TABLE IF NOT EXISTS patients (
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
            )");
            
            // Appointments table
            $this->conn->exec("CREATE TABLE IF NOT EXISTS appointments (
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
            )");
            
            // Bills table
            $this->conn->exec("CREATE TABLE IF NOT EXISTS bills (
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
            )");
            
            // Insert sample data if tables are empty
            $this->insertSampleDataIfNeeded();
            
        } catch(PDOException $e) {
            die("Failed to create tables: " . $e->getMessage());
        }
    }
    
    private function insertSampleDataIfNeeded() {
        try {
            // Check if users table is empty
            $stmt = $this->conn->query("SELECT COUNT(*) as count FROM users");
            $count = $stmt->fetch()['count'];
            
            if ($count == 0) {
                // Insert sample users with password = 'password' for all
                $this->conn->exec("INSERT INTO users (username, password, role, full_name, email) VALUES
                    ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'John Administrator', 'admin@hospital.com'),
                    ('dr_smith', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor', 'Dr. Sarah Smith', 'sarah.smith@hospital.com'),
                    ('dr_johnson', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor', 'Dr. Michael Johnson', 'michael.johnson@hospital.com'),
                    ('dr_williams', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor', 'Dr. Emily Williams', 'emily.williams@hospital.com'),
                    ('dr_brown', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor', 'Dr. Robert Brown', 'robert.brown@hospital.com'),
                    ('dr_davis', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doctor', 'Dr. Lisa Davis', 'lisa.davis@hospital.com'),
                    ('nurse_johnson', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'nurse', 'Emily Johnson', 'emily.j@hospital.com'),
                    ('nurse_martinez', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'nurse', 'Maria Martinez', 'maria.m@hospital.com'),
                    ('nurse_patel', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'nurse', 'Raj Patel', 'raj.p@hospital.com')");
                
                // Insert doctors (ALL linked to user accounts - no NULLs)
                $this->conn->exec("INSERT INTO doctors (user_id, specialization, phone, experience_years, consultation_fee) VALUES
                    (2, 'Cardiologist', '+1234567890', 12, 150.00),
                    (3, 'Pediatrician', '+1234567891', 8, 100.00),
                    (4, 'Dermatologist', '+1234567892', 5, 120.00),
                    (5, 'Neurologist', '+1234567893', 10, 175.00),
                    (6, 'Orthopedic Surgeon', '+1234567894', 7, 140.00)");
                
                // Insert sample patients (15 patients)
                $this->conn->exec("INSERT INTO patients (first_name, last_name, date_of_birth, gender, phone, email, address, blood_group) VALUES
                    ('John', 'Doe', '1985-03-15', 'Male', '+123456789', 'john.doe@email.com', '123 Main St, New York', 'O+'),
                    ('Jane', 'Smith', '1990-07-22', 'Female', '+123456788', 'jane.smith@email.com', '456 Oak Ave, Los Angeles', 'A+'),
                    ('Bob', 'Johnson', '1978-11-05', 'Male', '+123456787', 'bob.j@email.com', '789 Pine Rd, Chicago', 'B+'),
                    ('Alice', 'Williams', '1995-01-30', 'Female', '+123456786', 'alice.w@email.com', '321 Elm St, Houston', 'AB+'),
                    ('Charlie', 'Brown', '1982-09-12', 'Male', '+123456785', 'charlie.b@email.com', '555 Maple Dr, Phoenix', 'O-'),
                    ('Diana', 'Prince', '1992-04-18', 'Female', '+123456784', 'diana.p@email.com', '777 Amazon Ave, Philadelphia', 'A-'),
                    ('Edward', 'Norton', '1975-12-03', 'Male', '+123456783', 'edward.n@email.com', '888 Fight Rd, San Antonio', 'B-'),
                    ('Fiona', 'Gallagher', '1988-06-25', 'Female', '+123456782', 'fiona.g@email.com', '999 Chicago St, San Diego', 'O+'),
                    ('George', 'Costanza', '1969-02-14', 'Male', '+123456781', 'george.c@email.com', '111 Queens Blvd, Dallas', 'AB-'),
                    ('Hannah', 'Montana', '1998-11-09', 'Female', '+123456780', 'hannah.m@email.com', '222 Hollywood Ln, San Jose', 'A+'),
                    ('Ian', 'Malcolm', '1960-07-07', 'Male', '+123456779', 'ian.m@email.com', '333 Jurassic Park, Austin', 'O+'),
                    ('Julia', 'Roberts', '1987-10-28', 'Female', '+123456778', 'julia.r@email.com', '444 Pretty Woman Way, Jacksonville', 'B+'),
                    ('Kevin', 'McCallister', '1993-12-25', 'Male', '+123456777', 'kevin.m@email.com', '555 Home Alone Ave, Fort Worth', 'A-'),
                    ('Lisa', 'Simpson', '2001-05-09', 'Female', '+123456776', 'lisa.s@email.com', '666 Evergreen Terrace, Columbus', 'AB+'),
                    ('Mike', 'Ross', '1989-08-21', 'Male', '+123456775', 'mike.r@email.com', '777 Pearson Hardman, Charlotte', 'O-')");
                
                // Insert sample appointments (past, present, future)
                $this->conn->exec("INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status, symptoms, diagnosis, prescription) VALUES
                    -- Completed appointments (past)
                    (1, 1, DATE_SUB(CURDATE(), INTERVAL 7 DAY), '09:00:00', 'completed', 'Chest pain and shortness of breath', 'Mild hypertension', 'Lisinopril 10mg daily'),
                    (2, 2, DATE_SUB(CURDATE(), INTERVAL 5 DAY), '10:30:00', 'completed', 'Fever and cough for 3 days', 'Common cold', 'Rest and fluids'),
                    (3, 3, DATE_SUB(CURDATE(), INTERVAL 3 DAY), '14:00:00', 'completed', 'Skin rash on arms', 'Contact dermatitis', 'Hydrocortisone cream'),
                    (4, 4, DATE_SUB(CURDATE(), INTERVAL 4 DAY), '11:00:00', 'completed', 'Severe headaches', 'Migraine', 'Sumatriptan 50mg'),
                    (5, 5, DATE_SUB(CURDATE(), INTERVAL 2 DAY), '15:30:00', 'completed', 'Knee injury', 'ACL sprain', 'Physical therapy'),
                    
                    -- Today's appointments
                    (6, 1, CURDATE(), '09:00:00', 'scheduled', 'Routine checkup', NULL, NULL),
                    (7, 2, CURDATE(), '10:30:00', 'scheduled', 'Child vaccination', NULL, NULL),
                    (8, 3, CURDATE(), '11:00:00', 'scheduled', 'Acne treatment', NULL, NULL),
                    (9, 4, CURDATE(), '13:00:00', 'scheduled', 'Memory issues', NULL, NULL),
                    (10, 5, CURDATE(), '14:30:00', 'scheduled', 'Back pain', NULL, NULL),
                    (11, 1, CURDATE(), '15:00:00', 'scheduled', 'Chest pain follow-up', NULL, NULL),
                    
                    -- Future appointments
                    (12, 2, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '09:00:00', 'scheduled', 'Follow-up on hypertension', NULL, NULL),
                    (13, 3, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '11:00:00', 'scheduled', 'Annual physical', NULL, NULL),
                    (14, 4, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '10:00:00', 'scheduled', 'Skin check', NULL, NULL),
                    (15, 5, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '14:00:00', 'scheduled', 'Neurology consultation', NULL, NULL),
                    (1, 1, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '09:30:00', 'scheduled', 'Orthopedic follow-up', NULL, NULL),
                    (2, 2, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '13:00:00', 'scheduled', 'Cardiology follow-up', NULL, NULL),
                    (3, 3, DATE_ADD(CURDATE(), INTERVAL 4 DAY), '10:00:00', 'scheduled', 'Pediatric checkup', NULL, NULL),
                    (4, 4, DATE_ADD(CURDATE(), INTERVAL 5 DAY), '11:30:00', 'scheduled', 'Dermatology follow-up', NULL, NULL),
                    (5, 5, DATE_ADD(CURDATE(), INTERVAL 5 DAY), '15:00:00', 'scheduled', 'Headache treatment', NULL, NULL),
                    
                    -- Cancelled appointments
                    (6, 3, DATE_SUB(CURDATE(), INTERVAL 2 DAY), '15:00:00', 'cancelled', 'Rash', NULL, NULL),
                    (7, 4, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '16:00:00', 'cancelled', 'Joint pain', NULL, NULL)");
                
                // Insert sample bills
                $this->conn->exec("INSERT INTO bills (patient_id, appointment_id, bill_date, total_amount, paid_amount, payment_status, payment_method, description) VALUES
                    -- Paid bills
                    (1, 1, DATE_SUB(CURDATE(), INTERVAL 7 DAY), 150.00, 150.00, 'paid', 'card', 'Cardiology consultation'),
                    (2, 2, DATE_SUB(CURDATE(), INTERVAL 5 DAY), 100.00, 100.00, 'paid', 'cash', 'Pediatric consultation'),
                    (3, 3, DATE_SUB(CURDATE(), INTERVAL 3 DAY), 120.00, 120.00, 'paid', 'insurance', 'Dermatology consultation'),
                    (4, 4, DATE_SUB(CURDATE(), INTERVAL 4 DAY), 175.00, 175.00, 'paid', 'card', 'Neurology consultation'),
                    (5, 5, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 140.00, 140.00, 'paid', 'cash', 'Orthopedic consultation'),
                    
                    -- Partial payments
                    (6, 6, CURDATE(), 150.00, 75.00, 'partial', 'card', 'Routine checkup - partial payment'),
                    (7, 7, CURDATE(), 100.00, 50.00, 'partial', 'cash', 'Vaccination - partial'),
                    (8, 8, CURDATE(), 120.00, 60.00, 'partial', 'insurance', 'Acne treatment - partial'),
                    
                    -- Pending bills
                    (9, 9, CURDATE(), 175.00, 0, 'pending', NULL, 'Neurology consultation'),
                    (10, 10, CURDATE(), 140.00, 0, 'pending', NULL, 'Orthopedic consultation'),
                    (11, 11, CURDATE(), 150.00, 0, 'pending', NULL, 'Cardiology follow-up'),
                    (12, 12, DATE_ADD(CURDATE(), INTERVAL 1 DAY), 100.00, 0, 'pending', NULL, 'Annual physical'),
                    (13, 13, DATE_ADD(CURDATE(), INTERVAL 1 DAY), 120.00, 0, 'pending', NULL, 'Skin check'),
                    (14, 14, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 175.00, 0, 'pending', NULL, 'Neurology consultation'),
                    (15, 15, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 140.00, 0, 'pending', NULL, 'Orthopedic follow-up'),
                    
                    -- Bills without appointments
                    (1, NULL, CURDATE(), 250.00, 0, 'pending', NULL, 'Laboratory tests'),
                    (2, NULL, CURDATE(), 500.00, 500.00, 'paid', 'insurance', 'Surgery deposit'),
                    (3, NULL, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 300.00, 0, 'pending', NULL, 'X-ray and MRI')");
            }
        } catch(PDOException $e) {
            // Silently fail - sample data might already exist
        }
    }

    public static function getConnection() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance->conn;
    }
}

// Start session if not started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check user role
function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] == $role;
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: index.php");
        exit();
    }
}

// Redirect if role doesn't match
function requireRole($role) {
    requireLogin();
    if (!hasRole($role) && $_SESSION['role'] != 'admin') {
        header("Location: dashboard.php");
        exit();
    }
}

// Role-based permission checks
function canDelete($resource) {
    if ($_SESSION['role'] == 'admin') return true;
    
    switch($resource) {
        case 'patient':
        case 'appointment':
        case 'bill':
            return false;
        default:
            return false;
    }
}

function canEdit($resource) {
    if ($_SESSION['role'] == 'admin') return true;
    
    switch($resource) {
        case 'patient':
            return $_SESSION['role'] == 'nurse';
        case 'appointment_medical': // diagnosis, prescription
            return $_SESSION['role'] == 'doctor';
        case 'appointment_schedule': // create, cancel
            return $_SESSION['role'] == 'nurse';
        case 'bill_payment':
            return $_SESSION['role'] == 'nurse';
        case 'doctor':
            return false;
        default:
            return false;
    }
}

function canCreate($resource) {
    if ($_SESSION['role'] == 'admin') return true;
    
    switch($resource) {
        case 'patient':
            return $_SESSION['role'] == 'nurse';
        case 'appointment':
            return $_SESSION['role'] == 'nurse';
        case 'bill':
            return false;
        default:
            return false;
    }
}

function canView($resource) {
    // Everyone can view everything in this system
    return true;
}

// Get doctor ID for current user if they're a doctor
function getCurrentDoctorId() {
    if ($_SESSION['role'] != 'doctor') return null;
    
    try {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT id FROM doctors WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $result = $stmt->fetch();
        return $result ? $result['id'] : null;
    } catch(PDOException $e) {
        return null;
    }
}
?>