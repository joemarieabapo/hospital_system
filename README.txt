# Hospital Management System

## Installation Instructions

### Prerequisites
- XAMPP/WAMP with PHP 7.4+ and MySQL
- Web browser

### Setup Steps

1. Copy the 'hospital_system' folder to your web server directory:
   - XAMPP: C:\xampp\htdocs\
   - WAMP: C:\wamp\www\
   - Linux: /opt/lampp/htdocs/

2. Start Apache and MySQL services

3. Import the database:
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Click on "Import" tab
   - Select the 'database.sql' file
   - Click "Go"

4. Configure database connection (if needed):
   - Edit 'includes/config.php' if your MySQL credentials are different
   - Default: username 'root', password empty

5. Access the system:
   - Open browser and go to: http://localhost/hospital_system/

### Login Credentials

| Role   | Username       | Password  |
|--------|---------------|-----------|
| Admin  | admin         | admin123  |
| Doctor | dr_smith      | doctor123 |
| Nurse  | nurse_johnson | nurse123  |

### Features

- Role-based authentication (Admin, Doctor, Nurse)
- Complete CRUD operations for:
  - Patients
  - Doctors
  - Appointments
  - Bills
- SQL Injection protection using PDO prepared statements
- Responsive Bootstrap 5 UI
- Dashboard with statistics

### Folder Structure

hospital_system/
├── index.php (login)
├── dashboard.php
├── logout.php
├── database.sql
├── css/
│   └── style.css
├── includes/
│   └── config.php
└── pages/
    ├── patients/ (CRUD)
    ├── doctors/ (CRUD)
    ├── appointments/ (CRUD)
    └── bills/ (CRUD)

### Security Features

- Password hashing (bcrypt)
- Prepared statements for all database queries
- Session-based authentication
- Role-based access control

### Notes

- Only Admin can add/edit/delete doctors
- All users can view and manage patients, appointments, and bills
- The system uses Bootstrap CDN (internet connection required for styling)
