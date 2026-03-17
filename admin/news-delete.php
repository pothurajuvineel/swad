<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Authentication Check
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $article_id = (int)$_GET['id'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM news_articles WHERE id = ?");
        $stmt->execute([$article_id]);
        
        header("Location: news.php?success=Article+deleted+successfully");
        exit;
    } catch (PDOException $e) {
        header("Location: news.php?error=Error+deleting+article");
        exit;
    }
} else {
    header("Location: news.php");
    exit;
}
?>
