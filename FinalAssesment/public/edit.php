<?php
require '../config/db.php';
include '../includes/header.php';

// Admin check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied");
}

// CSRF token generate
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get property ID safely
$id = $_GET['id'] ?? 0;

// Fetch property
$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->execute([$id]);
$property = $stmt->fetch();

if (!$property) {
    die("Property not found");
}

// Update logic
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // CSRF check
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Invalid CSRF token");
    }

    $title = trim($_POST['title']);
    $location = trim($_POST['location']);
    $price = (int) $_POST['price'];
    $type = trim($_POST['type']);

    $imageName = $property['image'];

    // Image update (optional)
if (!empty($_FILES['image']['name'])) {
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
}



    $stmt = $pdo->prepare(
        "UPDATE properties SET title=?, location=?, price=?, type=?, image=? WHERE id=?"
    );

    $stmt->execute([$title, $location, $price, $type, $imageName, $id]);

    header("Location: index.php");
    exit;
}
?>

<h3>Edit Property</h3>

<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

    <label>Title</label><br>
    <input name="title" value="<?= htmlspecialchars($property['title']) ?>" required><br>

    <label>Location</label><br>
    <input name="location" value="<?= htmlspecialchars($property['location']) ?>" required><br>

    <label>Price</label><br>
    <input type="number" name="price" value="<?= $property['price'] ?>" required><br>

    <label>Type</label><br>
    <input name="type" value="<?= htmlspecialchars($property['type']) ?>" required><br>

    <p>Current Image:</p>
    <img src="../assets/images/<?= htmlspecialchars($property['image']) ?>" width="120" alt="Property image"><br><br>

    <label>Change Image</label><br>
    <input type="file" name="image" accept="image/*"><br>

    <button type="submit">Update</button>
</form>

<?php include '../includes/footer.php'; ?>
