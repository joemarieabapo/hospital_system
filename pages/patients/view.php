<?php
require_once '../../includes/config.php';
requireLogin();

$id = $_GET['id'] ?? 0;
$db = Database::getConnection();

$stmt = $db->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->execute([$id]);
$patient = $stmt->fetch();

if (!$patient) {
    header("Location: list.php");
    exit();
}

// Get patient's appointments
$stmt = $db->prepare("
    SELECT a.*, d.specialization 
    FROM appointments a 
    JOIN doctors d ON a.doctor_id = d.id 
    WHERE a.patient_id = ? 
    ORDER BY a.appointment_date DESC
");
$stmt->execute([$id]);
$appointments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Patient - Hospital Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">Patient Details</div>
                    <div class="card-body">
                        <table class="table">
                            <tr><th>Full Name:</th><td><?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?></td></tr>
                            <tr><th>Date of Birth:</th><td><?php echo $patient['date_of_birth']; ?></td></tr>
                            <tr><th>Gender:</th><td><?php echo $patient['gender']; ?></td></tr>
                            <tr><th>Phone:</th><td><?php echo htmlspecialchars($patient['phone']); ?></td></tr>
                            <tr><th>Email:</th><td><?php echo htmlspecialchars($patient['email']); ?></td></tr>
                            <tr><th>Blood Group:</th><td><?php echo $patient['blood_group']; ?></td></tr>
                            <tr><th>Address:</th><td><?php echo nl2br(htmlspecialchars($patient['address'])); ?></td></tr>
                        </table>
                        <a href="list.php" class="btn btn-secondary">Back</a>
                        <a href="edit.php?id=<?php echo $patient['id']; ?>" class="btn btn-warning">Edit</a>
                    </div>
                </div>
                
                <div class="card mt-4">
                    <div class="card-header">Appointment History</div>
                    <div class="card-body">
                        <?php if(count($appointments) > 0): ?>
                            <table class="table">
                                <thead>
                                    <tr><th>Date</th><th>Doctor</th><th>Status</th><th>Symptoms</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach($appointments as $app): ?>
                                    <tr>
                                        <td><?php echo $app['appointment_date']; ?></td>
                                        <td><?php echo $app['specialization']; ?></td>
                                        <td><?php echo $app['status']; ?></td>
                                        <td><?php echo substr(htmlspecialchars($app['symptoms']), 0, 50); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p>No appointments found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>