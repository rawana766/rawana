<?php
session_start();

include_once __DIR__ . '/../Includes/header.php';
include_once __DIR__ . '/../Config/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $raw_password = $_POST['password'];

        if (empty($name) || empty($email) || empty($raw_password)) {
            echo "Please fill in all fields.";
            exit;
        }

        $password = password_hash($raw_password, PASSWORD_DEFAULT);
        
        if ($password === false) {
            echo "Password hashing failed. Please try again.";
            exit;
        }

        $sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
        $stmt = $dbConnect->prepare($sql);
        $stmt->execute(['name' => $name, 'email' => $email, 'password' => $password]);

        if ($stmt->rowCount() > 0) {
            header("Location: login.php");
            exit;
        } else {
            echo "Registration failed.";
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        exit;
    }
}
?>
<main>
    <h2>Register</h2>
    <form method="POST" action="">
        <label>Name:</label><input type="text" name="name" required><br>
        <label>Email:</label><input type="email" name="email" required><br>
        <label>Password:</label><input type="password" name="password" required><br>
        <button type="submit">Register</button>
    </form>
</main>
<?php include_once __DIR__ . '/../Includes/footer.php'; ?>