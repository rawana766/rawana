<?php
$hostname = "localhost";
$username = "root";
$password = "";
$dbname = "rawana";

try {
    $dbConnect = new PDO("mysql:host=$hostname;dbname=$dbname", $username, $password);
    $dbConnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected successfully";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>