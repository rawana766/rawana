<?php
session_start();
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../config/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

try {
    $sql = "SELECT name, email FROM users WHERE id = :id";
    $stmt = $dbConnect->prepare($sql);
    $stmt->execute(['id' => $_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        session_destroy();
        header("Location: login.php");
        exit;
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit;
}
?>

<main>
    <h2>Profile Page</h2>
    <p>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</p>
    <p>Here is your profile information:</p>
    <ul>
        <li><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></li>
        <li><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></li>
    </ul>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>