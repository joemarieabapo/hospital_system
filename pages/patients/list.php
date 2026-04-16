<?php
require_once '../../includes/config.php';
requireLogin();
// For permission checks
$can_create = canCreate('patient');
$can_delete = canDelete('patient');

$db = Database::getConnection();
$stmt = $db->query("SELECT * FROM patients ORDER BY created_at DESC");
$patients = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patients List - Hospital Management</title>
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
                    <h2>Patient Management</h2>
                    <?php if($can_create): ?>
                        <a href="create.php" class="btn btn-primary">+ Add New Patient</a>
                    <?php endif; ?>
                </div>
                
                <div class="card">
                    <div class="card-header">All Patients</div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th><th>Full Name</th><th>Gender</th><th>Phone</th><th>Blood Group</th><th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($patients as $patient): ?>
                                <tr>
                                    <td><?php echo $patient['id']; ?></td>
                                    <td><?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?></td>
                                    <td><?php echo $patient['gender']; ?></td>
                                    <td><?php echo htmlspecialchars($patient['phone']); ?></td>
                                    <td><?php echo $patient['blood_group']; ?></td>
                                    <td>
                                        <a href="view.php?id=<?php echo $patient['id']; ?>" class="btn btn-info btn-sm">View</a>
                                        <a href="edit.php?id=<?php echo $patient['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <?php if(canDelete('patient')): ?>
                                            <a href="delete.php?id=<?php echo $patient['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>