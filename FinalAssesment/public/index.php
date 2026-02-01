<?php
require '../config/db.php';
include '../includes/header.php';

/* ---------------- CSRF TOKEN ---------------- */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* ---------------- CONTACT FORM HANDLER ---------------- */
$contactSuccess = "";
$contactError = "";

if (isset($_SESSION['contact_success'])) {
    $contactSuccess = $_SESSION['contact_success'];
    unset($_SESSION['contact_success']);
}


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['contact_submit'])) {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Invalid CSRF token");
    }

    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $contactError = "Invalid email address";
    } elseif (empty($message)) {
        $contactError = "Message cannot be empty";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO contacts (email, message) VALUES (?, ?)"
        );
        $stmt->execute([$email, $message]);

        $_SESSION['contact_success'] = "Message sent successfully!";
        header("Location: index.php");
        exit;

    }
}

/* ---------------- FETCH PROPERTIES ---------------- */
$stmt = $pdo->query("SELECT * FROM properties ORDER BY created_at DESC");
$properties = $stmt->fetchAll();
?>

<h3>Search Properties</h3>

<div class="search-box">
    <label for="location">Location</label>
    <input type="text" id="location" placeholder="Enter location">

    <label for="min_price">Min Price</label>
    <input type="number" id="min_price" placeholder="Min">

    <label for="max_price">Max Price</label>
    <input type="number" id="max_price" placeholder="Max">

    <label for="type">Type</label>
    <select id="type">
        <option value="">Any</option>
        <option value="House">House</option>
        <option value="Apartment">Apartment</option>
        <option value="Land">Land</option>
    </select>
</div>

<div id="results" aria-live="polite"></div>

<hr>

<h3>Property Listings</h3>

<table>
    <thead>
        <tr>
            <th>Title</th>
            <th>Location</th>
            <th>Price</th>
            <th>Type</th>
            <th>Image</th>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <th>Actions</th>
            <?php endif; ?>
        </tr>
    </thead>

    <tbody>
    <?php foreach ($properties as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['title']) ?></td>
            <td><?= htmlspecialchars($p['location']) ?></td>
            <td><?= number_format($p['price']) ?></td>
            <td><?= htmlspecialchars($p['type']) ?></td>
            <td>
                <img src="../assets/images/<?= htmlspecialchars($p['image']) ?>"
                     width="100"
                     alt="Image of <?= htmlspecialchars($p['title']) ?>">
            </td>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <td>
                    <a href="edit.php?id=<?= $p['id'] ?>">Edit</a> |
                    <a href="delete.php?id=<?= $p['id'] ?>&csrf=<?= $_SESSION['csrf_token'] ?>"
                       onclick="return confirm('Delete this property?')">Delete</a>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<hr>

<!-- ================= CONTACT SECTION ================= -->

<?php if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'): ?>
    <!-- ================= CONTACT SECTION ================= -->
    <h3>Contact Us</h3>



    <form method="post" action="">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

        <label>Email</label><br>
        <input type="email" name="email" required><br><br>

        <label>Message</label><br>
        <textarea name="message" rows="4" required></textarea><br><br>

        <button type="submit" name="contact_submit">Send Message</button>
    </form>


    <div class="contact-info">
    <p>📞 <a href="tel:+9779741842170">+977 9741842170</a></p>
    <p>📧 <a href="mailto:support@realestate.com">support@realestate.com</a></p>
    </div>

    <?php if ($contactSuccess): ?>
        <p class="success"><?= htmlspecialchars($contactSuccess) ?></p>
    <?php endif; ?>

    <?php if ($contactError): ?>
        <p class="error"><?= htmlspecialchars($contactError) ?></p>
    <?php endif; ?>
<?php endif; ?>


<script src="../assets/js/search.js"></script>

<?php include '../includes/footer.php'; ?>
