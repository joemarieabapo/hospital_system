<?php
require_once '../../includes/config.php';
requireLogin();
requireRole('admin');

$id = $_GET['id'] ?? 0;
$db = Database::getConnection();

// Fetch current doctor data with user info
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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $specialization = $_POST['specialization'];
    $phone = $_POST['phone'];
    $experience_years = $_POST['experience_years'];
    $consultation_fee = $_POST['consultation_fee'];
    
    $stmt = $db->prepare("UPDATE doctors SET specialization=?, phone=?, experience_years=?, consultation_fee=? WHERE id=?");
    $stmt->execute([$specialization, $phone, $experience_years, $consultation_fee, $id]);
    header("Location: list.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Doctor - Hospital Management</title>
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
                    <div class="card-header">Edit Doctor</div>
                    <div class="card-body">
                        <?php if($doctor['full_name']): ?>
                            <div class="alert alert-info">
                                <strong>Doctor:</strong> <?php echo htmlspecialchars($doctor['full_name']); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label>Specialization</label>
                                <input type="text" name="specialization" class="form-control" value="<?php echo htmlspecialchars($doctor['specialization']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($doctor['phone']); ?>">
                            </div>
                            <div class="mb-3">
                                <label>Experience (Years)</label>
                                <input type="number" name="experience_years" class="form-control" value="<?php echo $doctor['experience_years']; ?>">
                            </div>
                            <div class="mb-3">
                                <label>Consultation Fee ($)</label>
                                <input type="number" step="0.01" name="consultation_fee" class="form-control" value="<?php echo $doctor['consultation_fee']; ?>">
                            </div>
                            <button type="submit" class="btn btn-primary">Update Doctor</button>
                            <a href="list.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>