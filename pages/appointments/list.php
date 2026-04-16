<?php
require_once '../../includes/config.php';
requireLogin();

$db = Database::getConnection(); // Move this to the top
$role = $_SESSION['role'];
$is_admin = ($role == 'admin');
$is_doctor = ($role == 'doctor');
$is_nurse = ($role == 'nurse');

// For doctors, show only their appointments
if ($is_doctor) {
    $doctor_id = getCurrentDoctorId();
    if ($doctor_id) {
        $stmt = $db->prepare("
            SELECT a.*, p.first_name, p.last_name, d.specialization 
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            JOIN doctors d ON a.doctor_id = d.id
            WHERE a.doctor_id = ?
            ORDER BY a.appointment_date DESC, a.appointment_time DESC
        ");
        $stmt->execute([$doctor_id]);
        $appointments = $stmt->fetchAll();
    } else {
        $appointments = [];
    }
} else {
    // For admin and nurse, show all appointments
    $stmt = $db->query("
        SELECT a.*, p.first_name, p.last_name, d.specialization 
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        JOIN doctors d ON a.doctor_id = d.id
        ORDER BY a.appointment_date DESC, a.appointment_time DESC
    ");
    $appointments = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments - Hospital Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../../css/style.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🏥</text></svg>">
<meta name="theme-color" content="#0052A4">
<meta name="description" content="City Hospital Management System - Complete Healthcare Solution">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark" style="min-height: 60px;">
        <div class="container-fluid">
            <a class="navbar-brand">
                <i class="fas fa-heartbeat"></i> City Hospital
            </a>
        </div>
    </nav>
    
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 p-0">
                <?php include '../../includes/sidebar.php'; ?>
            </div>
            
            <div class="col-md-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Appointment Management</h2>
                    <?php if($is_admin || $is_nurse): ?>
                        <a href="create.php" class="btn btn-primary">+ Schedule Appointment</a>
                    <?php endif; ?>
                </div>
                
                <div class="card">
                    <div class="card-header">All Appointments</div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(count($appointments) > 0): ?>
                                    <?php foreach($appointments as $app): ?>
                                    <tr>
                                        <td><?php echo $app['id']; ?></td>
                                        <td><?php echo htmlspecialchars($app['first_name'] . ' ' . $app['last_name']); ?></td>
                                        <td><?php echo $app['specialization']; ?></td>
                                        <td><?php echo $app['appointment_date']; ?></td>
                                        <td><?php echo $app['appointment_time']; ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $app['status'] == 'scheduled' ? 'primary' : ($app['status'] == 'completed' ? 'success' : 'danger'); ?>">
                                                <?php echo $app['status']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="view.php?id=<?php echo $app['id']; ?>" class="btn btn-info btn-sm">View</a>
                                            
                                            <?php if($is_admin || ($is_doctor && $app['status'] != 'completed')): ?>
                                                <a href="edit.php?id=<?php echo $app['id']; ?>" class="btn btn-warning btn-sm">
                                                    <?php echo $is_doctor ? 'Add Medical Info' : 'Edit'; ?>
                                                </a>
                                            <?php endif; ?>
                                            
                                            <?php if($is_admin || ($is_nurse && $app['status'] == 'scheduled')): ?>
                                                <a href="cancel.php?id=<?php echo $app['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Cancel this appointment?')">Cancel</a>
                                            <?php endif; ?>
                                            
                                            <?php if($is_admin): ?>
                                                <a href="delete.php?id=<?php echo $app['id']; ?>" class="btn btn-dark btn-sm" onclick="return confirm('Permanently delete?')">Delete</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No appointments found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>