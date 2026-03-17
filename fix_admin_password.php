<?php
// One-time script to fix the admin password hash.
// DELETE this file after running it.
require_once __DIR__ . '/includes/db.php';

$newPassword = 'admin123';
$hash = password_hash($newPassword, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("UPDATE admin_users SET password = :password WHERE email = 'admin@swadholdingsltd.com'");
$stmt->execute(['password' => $hash]);

if ($stmt->rowCount() > 0) {
    echo "Password updated successfully. You can now log in with admin123. <strong>Delete this file now.</strong>";
} else {
    echo "No user found with that email. Make sure the database_setup.sql was run first.";
}
?>
