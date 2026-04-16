<?php
// Get current page for active highlighting
$current_file = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));

// Determine active page
$is_dashboard = ($current_file == 'dashboard.php');
$is_patients = ($current_dir == 'patients' && $current_file == 'list.php');
$is_doctors = ($current_dir == 'doctors' && $current_file == 'list.php');
$is_appointments = ($current_dir == 'appointments' && $current_file == 'list.php');
$is_bills = ($current_dir == 'bills' && $current_file == 'list.php');
?>

<div class="sidebar">
    <div class="sidebar-header">
        <h4>🏥 HMS</h4>
        <p><?php echo ucfirst($_SESSION['role']); ?> Panel</p>
    </div>
    
    <div class="nav-section">MAIN</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?php echo $is_dashboard ? 'active' : ''; ?>" href="/hospital_system/dashboard.php">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
    </ul>
    
    <div class="nav-section">MANAGEMENT</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?php echo $is_patients ? 'active' : ''; ?>" href="/hospital_system/pages/patients/list.php">
                <i class="fas fa-users"></i> Patients
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo $is_doctors ? 'active' : ''; ?>" href="/hospital_system/pages/doctors/list.php">
                <i class="fas fa-user-md"></i> Doctors
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo $is_appointments ? 'active' : ''; ?>" href="/hospital_system/pages/appointments/list.php">
                <i class="fas fa-calendar-alt"></i> Appointments
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo $is_bills ? 'active' : ''; ?>" href="/hospital_system/pages/bills/list.php">
                <i class="fas fa-file-invoice-dollar"></i> Bills
            </a>
        </li>
    </ul>
    
    <div class="nav-section">ACCOUNT</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link" href="/hospital_system/logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</div>