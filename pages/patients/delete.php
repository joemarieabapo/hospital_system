<?php
require_once '../../includes/config.php';
requireLogin();

$id = $_GET['id'] ?? 0;
$db = Database::getConnection();

$stmt = $db->prepare("DELETE FROM patients WHERE id = ?");
$stmt->execute([$id]);

header("Location: list.php");
exit();