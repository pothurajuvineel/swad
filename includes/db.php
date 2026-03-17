<?php
// includes/db.php
// Database connection configuration with environment-variable support.

// Support both MySQL and Postgres if needed via DB_DRIVER (mysql|pgsql)
$driver = getenv('DB_DRIVER') ?: 'mysql';
$host = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: null;
$dbname = getenv('DB_NAME') ?: 'swad_db';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '';

// Optional: provide the CA certificate content (PEM) in the DB_SSL_CA env var
$db_ssl_ca = getenv('DB_SSL_CA') ?: null;

try {
    if ($driver === 'pgsql') {
        $dsn = "pgsql:host=$host" . ($port ? ";port=$port" : "") . ";dbname=$dbname";
        $options = [];
    } else {
        $dsn = "mysql:host=$host" . ($port ? ";port=$port" : "") . ";dbname=$dbname;charset=utf8mb4";

        // PDO options
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        ];

        // If a CA cert is provided via env, write it to a temp file and enable SSL
        if ($db_ssl_ca) {
            $caPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'db_ca.pem';
            file_put_contents($caPath, $db_ssl_ca);
            if (defined('PDO::MYSQL_ATTR_SSL_CA')) {
                $options[PDO::MYSQL_ATTR_SSL_CA] = $caPath;
            }
        }
    }

    // Ensure common PDO attributes (for pgsql we set below as well)
    if (!isset($options)) {
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        ];
    }

    $pdo = new PDO($dsn, $username, $password, $options);
} catch(PDOException $e) {
    // In production you might want to log this instead of echoing
    die("ERROR: Could not connect to the database. " . $e->getMessage());
}
?>
