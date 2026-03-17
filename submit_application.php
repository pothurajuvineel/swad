<?php
require_once __DIR__ . '/includes/db.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
$whatsapp = isset($_POST['whatsapp']) ? trim($_POST['whatsapp']) : '';
$job_id = isset($_POST['job_id']) && is_numeric($_POST['job_id']) ? (int)$_POST['job_id'] : null;

if ($name === '') {
    echo json_encode(['success' => false, 'message' => 'Full name is required.']);
    exit;
}

if (!isset($_FILES['resume'])) {
    echo json_encode(['success' => false, 'message' => 'Resume file is required.']);
    exit;
}

$file = $_FILES['resume'];
if ($file['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'File upload error.']);
    exit;
}

$maxBytes = 3 * 1024 * 1024; // 3MB
if ($file['size'] > $maxBytes) {
    echo json_encode(['success' => false, 'message' => 'Resume must be 3MB or smaller.']);
    exit;
}

$allowed = ['pdf','doc','docx'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if (!in_array($ext, $allowed)) {
    echo json_encode(['success' => false, 'message' => 'Invalid resume file type.']);
    exit;
}

$uploadDir = __DIR__ . '/uploads/resumes';
if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0755, true)) {
        echo json_encode(['success' => false, 'message' => 'Failed to create upload directory.']);
        exit;
    }
}

$safeName = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
$destPath = $uploadDir . '/' . $safeName;
if (!move_uploaded_file($file['tmp_name'], $destPath)) {
    echo json_encode(['success' => false, 'message' => 'Failed to save uploaded resume.']);
    exit;
}

// Split name into first/last
$parts = preg_split('/\s+/', $name, 2, PREG_SPLIT_NO_EMPTY);
$first = $parts[0] ?? '';
$last = $parts[1] ?? '';

try {
    $stmt = $pdo->prepare("INSERT INTO job_applications (job_id, first_name, last_name, email, phone, cover_letter, cv_file_path, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'New')");
    // email is required by schema; we leave empty if not provided
    $email = '';
    $cover = '';
    $stmt->execute([$job_id, $first, $last, $email, $whatsapp, $cover, $safeName]);

    echo json_encode(['success' => true, 'message' => 'Application submitted. Thank you.']);
    exit;
} catch (PDOException $e) {
    // Remove uploaded file on DB error
    if (file_exists($destPath)) @unlink($destPath);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    exit;
}

?>
