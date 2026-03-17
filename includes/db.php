<?php
// includes/db.php
// Database connection configuration

$host = 'localhost';
$dbname = 'swad_db';
$username = 'root'; // Default XAMPP/WAMP username, change for production
$password = '';     // Default XAMPP/WAMP password, change for production

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Fetch objects by default for easier syntax
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
} catch(PDOException $e) {
    die("ERROR: Could not connect to the database. " . $e->getMessage());
}
?>
