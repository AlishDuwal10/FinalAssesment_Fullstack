<?php
require '../config/db.php';
include '../includes/header.php';

// Admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // CSRF check
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Invalid CSRF token");
    }

    // Sanitize inputs
    $title = trim($_POST['title']);
    $location = trim($_POST['location']);
    $price = (int) $_POST['price'];
    $type = trim($_POST['type']);

    // Image upload
    $image = $_FILES['image'];
    $ext = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','webp'];

    if (!in_array($ext, $allowed)) {
        die("Invalid image type");
    }

    if ($image['size'] > 2 * 1024 * 1024) {
        die("Image too large");
    }

    $imageName = time() . "." . $ext;
    move_uploaded_file($image['tmp_name'], "../assets/images/" . $imageName);

    // Insert
    $stmt = $pdo->prepare(
        "INSERT INTO properties (title, location, price, type, image)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->execute([$title, $location, $price, $type, $imageName]);

    header("Location: index.php");
    exit;
}
?>

<h3>Add Property</h3>

<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

    <label for="title">Title</label>
    <input id="title" name="title" required><br><br>

    <label for="location">Location</label>
    <input id="location" name="location" required><br><br>

    <label for="price">Price</label>
    <input id="price" type="number" name="price" required><br><br>

    <label for="type">Type</label>
    <input id="type" name="type" required><br><br>

    <label for="image">Image</label>
    <input id="image" type="file" name="image" accept="image/*" required><br><br>

    <button type="submit">Add Property</button><br>
</form>

<?php include '../includes/footer.php'; ?>
