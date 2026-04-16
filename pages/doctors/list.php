<?php
require_once '../../includes/config.php';
requireLogin();

$db = Database::getConnection();
$is_admin = ($_SESSION['role'] == 'admin');

// Join with users table to get doctor names
$stmt = $db->query("
    SELECT d.*, u.full_name, u.email as user_email 
    FROM doctors d 
    LEFT JOIN users u ON d.user_id = u.id 
    ORDER BY d.id
");
$doctors = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctors - Hospital Management</title>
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
                    <h2>Doctor Management</h2>
                    <?php if($is_admin): ?>
                        <a href="create.php" class="btn btn-primary">+ Add New Doctor</a>
                    <?php endif; ?>
                </div>
                
                <div class="card">
                    <div class="card-header">All Doctors</div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Doctor Name</th>
                                    <th>Specialization</th>
                                    <th>Phone</th>
                                    <th>Experience</th>
                                    <th>Fee</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(count($doctors) > 0): ?>
                                    <?php foreach($doctors as $doctor): ?>
                                    <tr>
                                        <td><?php echo $doctor['id']; ?></td>
                                        <td>
                                            <?php 
                                            // Show full name if exists, otherwise show "Doctor Name Not Set"
                                            if (!empty($doctor['full_name'])) {
                                                echo htmlspecialchars($doctor['full_name']);
                                            } else {
                                                echo '<span class="text-muted">Dr. ' . htmlspecialchars($doctor['specialization']) . '</span>';
                                            }
                                            ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($doctor['specialization']); ?></td>
                                        <td><?php echo htmlspecialchars($doctor['phone']); ?></td>
                                        <td><?php echo $doctor['experience_years']; ?> years</td>
                                        <td>$<?php echo number_format($doctor['consultation_fee'], 2); ?></td>
                                        <td>
                                            <a href="view.php?id=<?php echo $doctor['id']; ?>" class="btn btn-info btn-sm">View</a>
                                            <?php if($is_admin): ?>
                                                <a href="edit.php?id=<?php echo $doctor['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                                <a href="delete.php?id=<?php echo $doctor['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No doctors found</td>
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