<?php
session_start();
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../config/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $email = $_POST['email'];
        
        $sql = "SELECT id, password FROM users WHERE email = :email";
        $stmt = $dbConnect->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($_POST['password'], $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header("Location: index.php");
            exit;
        } else {
            echo "<p>Invalid email or password.</p>";
        }
    } catch (PDOException $e) {
        echo "<p>An error occurred. Please try again later.</p>";
        exit;
    }
}
?>
<main>
    <h2>Login</h2>
    <form method="POST" action="">
        <label>Email:</label><input type="email" name="email" required><br>
        <label>Password:</label><input type="password" name="password" required><br>
        <button type="submit">Login</button>
    </form>
</main>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>