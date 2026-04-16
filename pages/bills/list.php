<?php
require_once '../../includes/config.php';
requireLogin();

$is_admin = ($_SESSION['role'] == 'admin');
$can_edit_payment = ($is_admin || $_SESSION['role'] == 'nurse');

$db = Database::getConnection();
$stmt = $db->query("
    SELECT b.*, p.first_name, p.last_name 
    FROM bills b
    JOIN patients p ON b.patient_id = p.id
    ORDER BY b.bill_date DESC
");
$bills = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bills - Hospital Management</title>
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
                    <h2>Billing Management</h2>
                    <?php if($is_admin): ?>
                        <a href="create.php" class="btn btn-primary">+ Create Bill</a>
                    <?php endif; ?>
                </div>
                
                <div class="card">
                    <div class="card-header">All Bills</div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr><th>ID</th><th>Patient</th><th>Date</th><th>Total</th><th>Paid</th><th>Status</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach($bills as $bill): ?>
                                <tr>
                                    <td><?php echo $bill['id']; ?></td>
                                    <td><?php echo htmlspecialchars($bill['first_name'] . ' ' . $bill['last_name']); ?></td>
                                    <td><?php echo $bill['bill_date']; ?></td>
                                    <td>$<?php echo $bill['total_amount']; ?></td>
                                    <td>$<?php echo $bill['paid_amount']; ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $bill['payment_status'] == 'paid' ? 'success' : ($bill['payment_status'] == 'partial' ? 'warning' : 'danger'); ?>">
                                            <?php echo $bill['payment_status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="view.php?id=<?php echo $bill['id']; ?>" class="btn btn-info btn-sm">View</a>
                                        <?php if($can_edit_payment): ?>
                                            <a href="edit.php?id=<?php echo $bill['id']; ?>" class="btn btn-warning btn-sm">Record Payment</a>
                                        <?php endif; ?>
                                        <?php if($is_admin): ?>
                                            <a href="delete.php?id=<?php echo $bill['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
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