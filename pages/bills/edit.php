<?php
require_once '../../includes/config.php';
requireLogin();

$id = $_GET['id'] ?? 0;
$db = Database::getConnection();

// Check permission (admin or nurse)
if ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'nurse') {
    header("Location: list.php");
    exit();
}

// Fetch current bill data with patient info
$stmt = $db->prepare("
    SELECT b.*, p.first_name, p.last_name 
    FROM bills b
    JOIN patients p ON b.patient_id = p.id
    WHERE b.id = ?
");
$stmt->execute([$id]);
$bill = $stmt->fetch();

if (!$bill) {
    header("Location: list.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $paid_amount = $_POST['paid_amount'];
    $payment_status = $_POST['payment_status'];
    $payment_method = $_POST['payment_method'];
    
    $stmt = $db->prepare("UPDATE bills SET paid_amount=?, payment_status=?, payment_method=? WHERE id=?");
    $stmt->execute([$paid_amount, $payment_status, $payment_method, $id]);
    header("Location: list.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bill - Hospital Management</title>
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
                    <div class="card-header">Record Payment</div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <strong>Patient:</strong> <?php echo htmlspecialchars($bill['first_name'] . ' ' . $bill['last_name']); ?><br>
                            <strong>Bill Date:</strong> <?php echo $bill['bill_date']; ?><br>
                            <strong>Total Amount:</strong> $<?php echo number_format($bill['total_amount'], 2); ?><br>
                            <strong>Current Paid:</strong> $<?php echo number_format($bill['paid_amount'], 2); ?><br>
                            <strong>Remaining Balance:</strong> $<?php echo number_format($bill['total_amount'] - $bill['paid_amount'], 2); ?>
                        </div>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label>Paid Amount ($)</label>
                                <input type="number" step="0.01" name="paid_amount" class="form-control" value="<?php echo $bill['paid_amount']; ?>" required>
                                <small class="text-muted">Maximum: $<?php echo number_format($bill['total_amount'], 2); ?></small>
                            </div>
                            <div class="mb-3">
                                <label>Payment Status</label>
                                <select name="payment_status" class="form-control">
                                    <option value="pending" <?php echo $bill['payment_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="partial" <?php echo $bill['payment_status'] == 'partial' ? 'selected' : ''; ?>>Partial</option>
                                    <option value="paid" <?php echo $bill['payment_status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Payment Method</label>
                                <select name="payment_method" class="form-control">
                                    <option value="">Select Method</option>
                                    <option value="cash" <?php echo $bill['payment_method'] == 'cash' ? 'selected' : ''; ?>>Cash</option>
                                    <option value="card" <?php echo $bill['payment_method'] == 'card' ? 'selected' : ''; ?>>Card</option>
                                    <option value="insurance" <?php echo $bill['payment_method'] == 'insurance' ? 'selected' : ''; ?>>Insurance</option>
                                    <option value="online" <?php echo $bill['payment_method'] == 'online' ? 'selected' : ''; ?>>Online</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Update Payment</button>
                            <a href="list.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>