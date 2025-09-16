<?php
session_start();
include_once __DIR__ . '/../Includes/header.php';
?>
<main>
    <h2>Welcome to Rawana App!</h2>
    <p>Please <a href="register.php">Register</a> or <a href="login.php">Login</a>.</p>
    <?php if (isset($_SESSION['user_id'])): ?>
        <p>You are logged in!</p>
    <?php endif; ?>
</main>
<?php include_once __DIR__ . '/../Includes/footer.php'; ?>