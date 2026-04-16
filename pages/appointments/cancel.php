<?php
require_once '../../includes/config.php';
requireLogin();

$id = $_GET['id'] ?? 0;
$db = Database::getConnection();

// Check permission (admin or nurse)
$role = $_SESSION['role'];
if ($role != 'admin' && $role != 'nurse') {
    header("Location: list.php");
    exit();
}

// Update status to cancelled
$stmt = $db->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ?");
$stmt->execute([$id]);

header("Location: list.php");
exit();
?>