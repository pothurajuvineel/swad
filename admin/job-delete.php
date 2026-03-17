<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Authentication Check
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $job_id = (int)$_GET['id'];
    
    try {
        // Optional: Check if there are applications before deleting, or delete cascading
        // Assuming no strict foreign key constraints preventing it for now, or cascading is ON
        $stmt = $pdo->prepare("DELETE FROM job_postings WHERE id = ?");
        $stmt->execute([$job_id]);
        
        header("Location: jobs.php?success=Job+posting+deleted+successfully");
        exit;
    } catch (PDOException $e) {
        header("Location: jobs.php?error=Error+deleting+job+posting");
        exit;
    }
} else {
    header("Location: jobs.php");
    exit;
}
?>
