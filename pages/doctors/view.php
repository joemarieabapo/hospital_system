<?php
require_once '../../includes/config.php';
requireLogin();

$id = $_GET['id'] ?? 0;
$db = Database::getConnection();

$stmt = $db->prepare("
    SELECT d.*, u.full_name, u.email as user_email 
    FROM doctors d 
    LEFT JOIN users u ON d.user_id = u.id 
    WHERE d.id = ?
");
$stmt->execute([$id]);
$doctor = $stmt->fetch();

if (!$doctor) {
    header("Location: list.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Doctor - Hospital Management</title>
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
                    <div class="card-header">Doctor Details</div>
                    <div class="card-body">
                        <table class="table">
                            <tr>
                                <th>Full Name:</th>
                                <td><?php echo !empty($doctor['full_name']) ? htmlspecialchars($doctor['full_name']) : '<span class="text-muted">Not assigned to user account</span>'; ?></td>
                            </tr>
                            <tr>
                                <th>Specialization:</th>
                                <td><?php echo htmlspecialchars($doctor['specialization']); ?></td>
                            </tr>
                            <tr>
                                <th>Phone:</th>
                                <td><?php echo htmlspecialchars($doctor['phone']); ?></td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td><?php echo htmlspecialchars($doctor['user_email']); ?></td>
                            </tr>
                            <tr>
                                <th>Experience:</th>
                                <td><?php echo $doctor['experience_years']; ?> years</td>
                            </tr>
                            <tr>
                                <th>Consultation Fee:</th>
                                <td>$<?php echo number_format($doctor['consultation_fee'], 2); ?></td>
                            </tr>
                        </table>
                        <a href="list.php" class="btn btn-secondary">Back</a>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                            <a href="edit.php?id=<?php echo $doctor['id']; ?>" class="btn btn-warning">Edit</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>