<?php
// Check if already logged in, redirect to dashboard
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>City Hospital - Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🏥</text></svg>">
<meta name="theme-color" content="#0052A4">
<meta name="description" content="City Hospital Management System - Complete Healthcare Solution">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .hero {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 100px 0;
            margin-bottom: 50px;
        }
        
        .feature-card {
            padding: 30px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            transition: transform 0.3s;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
        }
        
        .feature-icon {
            font-size: 3rem;
            color: var(--secondary-color);
            margin-bottom: 20px;
        }
        
        .btn-login {
            background-color: var(--secondary-color);
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: bold;
        }
        
        .btn-login:hover {
            background-color: #2980b9;
            color: white;
        }
        
        footer {
            background-color: var(--primary-color);
            color: white;
            padding: 30px 0;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-hospital"></i> City Hospital
            </a>
            <div class="ms-auto">
                <a href="login.php" class="btn btn-outline-light">Login</a>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <div class="hero">
        <div class="container text-center">
            <h1 class="display-4 mb-4">Welcome to City Hospital</h1>
            <p class="lead mb-4">Advanced Hospital Management System for Modern Healthcare</p>
            <a href="login.php" class="btn btn-login">
                <i class="fas fa-sign-in-alt"></i> Access System
            </a>
        </div>
    </div>
    
    <!-- Features Section -->
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>Patient Management</h4>
                    <p>Complete patient records, medical history, and contact information management.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <h4>Doctor Management</h4>
                    <p>Manage doctor profiles, specializations, schedules, and consultation fees.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h4>Appointment System</h4>
                    <p>Easy appointment scheduling, tracking, and management for patients and doctors.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <h4>Billing System</h4>
                    <p>Comprehensive billing with payment tracking and insurance management.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4>Analytics Dashboard</h4>
                    <p>Real-time statistics and insights about hospital operations.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4>Secure System</h4>
                    <p>Role-based access control with encrypted data storage.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Section -->
    <div class="container mt-5">
        <div class="row text-center">
            <div class="col-md-3">
                <h2 class="text-primary">5000+</h2>
                <p>Happy Patients</p>
            </div>
            <div class="col-md-3">
                <h2 class="text-primary">50+</h2>
                <p>Expert Doctors</p>
            </div>
            <div class="col-md-3">
                <h2 class="text-primary">10000+</h2>
                <p>Appointments</p>
            </div>
            <div class="col-md-3">
                <h2 class="text-primary">24/7</h2>
                <p>Emergency Support</p>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <p>&copy; 2024 City Hospital Management System. All rights reserved.</p>
            <p class="small">Secure Healthcare Management Solution</p>
        </div>
    </footer>
</body>
</html>