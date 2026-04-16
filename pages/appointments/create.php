<?php
require_once '../../includes/config.php';
requireLogin();
// Only admin and nurse can create appointments
if (!canCreate('appointment')) {
    header("Location: list.php");
    exit();
}

$db = Database::getConnection();

// Get patients and doctors for dropdowns
$patients = $db->query("SELECT id, first_name, last_name FROM patients ORDER BY first_name")->fetchAll();
$doctors = $db->query("SELECT id, specialization FROM doctors ORDER BY specialization")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $symptoms = $_POST['symptoms'];
    
    $stmt = $db->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, symptoms) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$patient_id, $doctor_id, $appointment_date, $appointment_time, $symptoms]);
    header("Location: list.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Appointment - Hospital Management</title>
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
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header">Schedule New Appointment</div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label>Patient</label>
                                <select name="patient_id" class="form-control" required>
                                    <option value="">Select Patient</option>
                                    <?php foreach($patients as $patient): ?>
                                        <option value="<?php echo $patient['id']; ?>">
                                            <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Doctor</label>
                                <select name="doctor_id" class="form-control" required>
                                    <option value="">Select Doctor</option>
                                    <?php foreach($doctors as $doctor): ?>
                                        <option value="<?php echo $doctor['id']; ?>">
                                            <?php echo htmlspecialchars($doctor['specialization']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Date</label>
                                <input type="date" name="appointment_date" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Time</label>
                                <input type="time" name="appointment_time" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Symptoms</label>
                                <textarea name="symptoms" class="form-control" rows="3"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Schedule</button>
                            <a href="list.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>