<?php
require '../config/db.php';
include '../includes/header.php';

// Get property ID from URL
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->execute([$id]);
$property = $stmt->fetch();

if (!$property) {
    echo "<p>Property not found.</p>";
    include '../includes/footer.php';
    exit;
}


?>

<h3><?= htmlspecialchars($property['title']) ?></h3>

<img src="../assets/images/<?= htmlspecialchars($property['image']) ?>"
     width="300"
     alt="Image of <?= htmlspecialchars($property['title']) ?>"><br>

<strong>Location:</strong> <?= htmlspecialchars($property['location']) ?><br>
<strong>Price:</strong> <?= number_format($property['price']) ?><br>
<strong>Type:</strong> <?= htmlspecialchars($property['type']) ?><br>
<strong>Added on:</strong> <?= $property['created_at'] ?><br>

<?php include '../includes/footer.php'; ?>
