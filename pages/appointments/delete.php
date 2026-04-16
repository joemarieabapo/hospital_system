<?php
require_once '../../includes/config.php';
requireLogin();

$id = $_GET['id'] ?? 0;
$db = Database::getConnection();

if ('delete' == 'delete') {
    $stmt = $db->prepare("DELETE FROM appointments WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: list.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && 'delete' == 'edit') {
    $status = $_POST['status'];
    $diagnosis = $_POST['diagnosis'];
    $prescription = $_POST['prescription'];
    
    $stmt = $db->prepare("UPDATE appointments SET status=?, diagnosis=?, prescription=? WHERE id=?");
    $stmt->execute([$status, $diagnosis, $prescription, $id]);
    header("Location: list.php");
    exit();
}

$stmt = $db->prepare("
    SELECT a.*, p.first_name, p.last_name, d.specialization 
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    JOIN doctors d ON a.doctor_id = d.id
    WHERE a.id = ?
");
$stmt->execute([$id]);
$appointment = $stmt->fetch();

if (!$appointment) {
    header("Location: list.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Appointment - Hospital Management</title>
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
                    <div class="card-header">Delete Appointment</div>
                    <div class="card-body">
                        <?php if('delete' == 'view'): ?>
                            <table class="table">
                                <tr><th>Patient:</th><td><?php echo htmlspecialchars($appointment['first_name'] . ' ' . $appointment['last_name']); ?></td></tr>
                                <tr><th>Doctor:</th><td><?php echo $appointment['specialization']; ?></td></tr>
                                <tr><th>Date:</th><td><?php echo $appointment['appointment_date']; ?></td></tr>
                                <tr><th>Time:</th><td><?php echo $appointment['appointment_time']; ?></td></tr>
                                <tr><th>Status:</th><td><?php echo $appointment['status']; ?></td></tr>
                                <tr><th>Symptoms:</th><td><?php echo nl2br(htmlspecialchars($appointment['symptoms'])); ?></td></tr>
                                <tr><th>Diagnosis:</th><td><?php echo nl2br(htmlspecialchars($appointment['diagnosis'])); ?></td></tr>
                                <tr><th>Prescription:</th><td><?php echo nl2br(htmlspecialchars($appointment['prescription'])); ?></td></tr>
                            </table>
                            <a href="list.php" class="btn btn-secondary">Back</a>
                            <a href="edit.php?id=<?php echo $appointment['id']; ?>" class="btn btn-warning">Edit</a>
                        <?php elseif('delete' == 'edit'): ?>
                            <form method="POST">
                                <div class="mb-3">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="scheduled" <?php echo $appointment['status'] == 'scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                                        <option value="completed" <?php echo $appointment['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                        <option value="cancelled" <?php echo $appointment['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label>Diagnosis</label>
                                    <textarea name="diagnosis" class="form-control" rows="3"><?php echo htmlspecialchars($appointment['diagnosis']); ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label>Prescription</label>
                                    <textarea name="prescription" class="form-control" rows="3"><?php echo htmlspecialchars($appointment['prescription']); ?></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Update</button>
                                <a href="list.php" class="btn btn-secondary">Cancel</a>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>