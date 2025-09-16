<!DOCTYPE html>
<html lang="en">
<head>
    <title>Rawana App</title>
</head>
<body>
<header>
    <nav>
        <a href="/Rawana/Public/index.php">Home</a>
        <a href="/Rawana/Public/register.php">Register</a>
        <a href="/Rawana/Public/login.php">Login</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="/Rawana/Public/profile.php">Profile</a>
            <a href="/Rawana/Public/logout.php">Logout</a>
        <?php endif; ?>
    </nav>
</header>