<?php
require_once 'includes/config.php';
requireLogin();

$role = $_SESSION['role'];
$full_name = $_SESSION['full_name'];

// Get statistics
$db = Database::getConnection();

// Count patients
$stmt = $db->query("SELECT COUNT(*) as count FROM patients");
$patients_count = $stmt->fetch()['count'];

// Count doctors
$stmt = $db->query("SELECT COUNT(*) as count FROM doctors");
$doctors_count = $stmt->fetch()['count'];

// Count appointments today (filter for doctors)
if ($role == 'doctor') {
    $doctor_id = getCurrentDoctorId();
    if ($doctor_id) {
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM appointments WHERE appointment_date = CURDATE() AND doctor_id = ?");
        $stmt->execute([$doctor_id]);
        $today_appointments = $stmt->fetch()['count'];
    } else {
        $today_appointments = 0;
    }
} else {
    $stmt = $db->query("SELECT COUNT(*) as count FROM appointments WHERE appointment_date = CURDATE()");
    $today_appointments = $stmt->fetch()['count'];
}

// Count pending bills
$stmt = $db->query("SELECT COUNT(*) as count FROM bills WHERE payment_status = 'pending'");
$pending_bills = $stmt->fetch()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Hospital Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🏥</text></svg>">
    <meta name="theme-color" content="#0052A4">
    <meta name="description" content="City Hospital Management System - Complete Healthcare Solution">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark" style="min-height: 60px;">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-heartbeat"></i> City Hospital
            </a>
        </div>
    </nav>
    
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 p-0">
                <?php include 'includes/sidebar.php'; ?>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <h2>Dashboard</h2>
                <p>Welcome to the Hospital Management System</p>
                
                <div class="row">
                    <div class="col-md-3">
                        <div class="dashboard-stats">
                            <i class="fas fa-users"></i>
                            <h3><?php echo $patients_count; ?></h3>
                            <p>Total Patients</p>
                            <small class="text-muted">+12% this month</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="dashboard-stats">
                            <i class="fas fa-user-md"></i>
                            <h3><?php echo $doctors_count; ?></h3>
                            <p>Medical Staff</p>
                            <small class="text-muted">5 departments</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="dashboard-stats">
                            <i class="fas fa-calendar-check"></i>
                            <h3><?php echo $today_appointments; ?></h3>
                            <p>Today's Appointments</p>
                            <small class="text-muted"><?php echo date('F j, Y'); ?></small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="dashboard-stats">
                            <i class="fas fa-file-invoice-dollar"></i>
                            <h3>$<?php echo number_format($pending_bills * 100, 0); ?>K</h3>
                            <p>Pending Revenue</p>
                            <small class="text-muted"><?php echo $pending_bills; ?> unpaid bills</small>
                        </div>
                    </div>
                </div>
                
                <?php if ($role == 'doctor'): 
                    $doctor_id = getCurrentDoctorId();
                    if ($doctor_id):
                        $stmt = $db->prepare("
                            SELECT a.*, p.first_name, p.last_name 
                            FROM appointments a
                            JOIN patients p ON a.patient_id = p.id
                            WHERE a.doctor_id = ? AND a.appointment_date >= CURDATE()
                            ORDER BY a.appointment_date ASC, a.appointment_time ASC
                            LIMIT 5
                        ");
                        $stmt->execute([$doctor_id]);
                        $my_appointments = $stmt->fetchAll();
                    ?>
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">My Upcoming Appointments</div>
                                <div class="card-body">
                                    <?php if(count($my_appointments) > 0): ?>
                                        <table class="table">
                                            <thead>
                                                <tr><th>Date</th><th>Time</th><th>Patient</th><th>Status</th><th>Action</th></tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($my_appointments as $app): ?>
                                                <tr>
                                                    <td><?php echo $app['appointment_date']; ?></td>
                                                    <td><?php echo $app['appointment_time']; ?></td>
                                                    <td><?php echo htmlspecialchars($app['first_name'] . ' ' . $app['last_name']); ?></td>
                                                    <td>
                                                        <span class="badge bg-<?php echo $app['status'] == 'scheduled' ? 'primary' : ($app['status'] == 'completed' ? 'success' : 'danger'); ?>">
                                                            <?php echo $app['status']; ?>
                                                        </span>
                                                    </td>
                                                    <td><a href="pages/appointments/edit.php?id=<?php echo $app['id']; ?>" class="btn btn-sm btn-info">Manage</a></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    <?php else: ?>
                                        <p>No upcoming appointments.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>