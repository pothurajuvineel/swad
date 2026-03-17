<?php
// includes/db.php
// Database connection configuration with environment-variable support.

// Support both MySQL and Postgres if needed via DB_DRIVER (mysql|pgsql)
$driver = getenv('DB_DRIVER') ?: 'mysql';
$host = getenv('DB_HOST') ?: 'localhost';
$dbname = getenv('DB_NAME') ?: 'swad_db';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '';

try {
    if ($driver === 'pgsql') {
        $dsn = "pgsql:host=$host;dbname=$dbname";
    } else {
        $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    }

    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
} catch(PDOException $e) {
    // In production you might want to log this instead of echoing
    die("ERROR: Could not connect to the database. " . $e->getMessage());
}
?>
