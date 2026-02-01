<?php
require '../config/db.php';
session_start();

// Admin check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied");
}

// CSRF check
if (!hash_equals($_SESSION['csrf_token'], $_GET['csrf'] ?? '')) {
    die("Invalid CSRF token");
}

$id = $_GET['id'] ?? 0;


// Delete safely
$stmt = $pdo->prepare("DELETE FROM properties WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
