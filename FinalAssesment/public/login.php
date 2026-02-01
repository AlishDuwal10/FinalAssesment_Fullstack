<?php
require '../config/db.php';
include '../includes/header.php';

$error = "";

// Handle login form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // CSRF protection
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Invalid request");
    }

    // Sanitize input
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Fetch user securely (SQL Injection prevention)
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Verify password hash
    if ($user && password_verify($password, $user['password'])) {

        // Regenerate session ID (session fixation protection)
        session_regenerate_id(true);

        // Store authentication data
        $_SESSION['user'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>
<div class="login-simple">

<h3>Admin Login</h3>

<form method="post" class="login-form">

    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

    <label for="username">Username</label>
    <input id="username" type="text" name="username" required>

    <label for="password">Password</label>
    <input id="password" type="password" name="password" required>

    <button type="submit">Login</button>
</form>

<p class="error"><?= htmlspecialchars($error) ?></p>
</div>



<!-- Error message escaped to prevent XSS -->
<p style="color:red"><?= htmlspecialchars($error) ?></p>

<?php include '../includes/footer.php'; ?>
