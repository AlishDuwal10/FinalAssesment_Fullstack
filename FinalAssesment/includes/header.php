<?php
session_start();

// Generate CSRF token once per session
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en"> <!-- Accessibility: language defined -->
<head>
    <meta charset="UTF-8">
    <title>Real Estate</title>
    <link rel="stylesheet" href="/FinalAssesment/assets/css/style.css">
</head>
<body>

<h2>Real Estate System</h2>

<nav>
    <a href="index.php">Home</a>

    <?php if (isset($_SESSION['user'])): ?>
        <a href="logout.php">Logout</a>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="add.php">Add Property</a>
        <?php endif; ?>

    <?php else: ?>
        <a href="login.php">Login</a>
    <?php endif; ?>
</nav>
<hr>
