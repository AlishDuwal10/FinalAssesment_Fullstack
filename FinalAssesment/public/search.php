<?php
require '../config/db.php';

$location = trim($_GET['location'] ?? '');
$minPrice = $_GET['min'] ?? '';
$maxPrice = $_GET['max'] ?? '';
$type     = $_GET['type'] ?? '';

// Store last searched location
if (!empty($location)) {
    setcookie("last_location", $location, time() + 3600, "/", "", false, true);
}

$sql = "SELECT * FROM properties WHERE 1";
$params = [];

// Filters
if (!empty($location)) {
    $sql .= " AND location LIKE ?";
    $params[] = "%$location%";
}

if (!empty($minPrice)) {
    $sql .= " AND price >= ?";
    $params[] = $minPrice;
}

if (!empty($maxPrice)) {
    $sql .= " AND price <= ?";
    $params[] = $maxPrice;
}

if (!empty($type)) {
    $sql .= " AND type = ?";
    $params[] = $type;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

echo json_encode($stmt->fetchAll());
