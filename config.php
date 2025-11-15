<?php
$host = '127.0.0.1';
$dbname = 'u170415477_dance';
$username = 'u170415477_dance_user'; // Replace with your MySQL username
$password = 'Aezakmi22@@';     // Replace with your MySQL password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>