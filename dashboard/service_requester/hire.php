<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

// ✅ Only service_requesters can hire
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'service_requester') {
    header("Location: ../../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['worker_id'])) {
    $requester_id = $_SESSION['user_id'];
    $worker_id = (int)$_POST['worker_id'];

    // Insert into service_requests
    $stmt = $pdo->prepare("
        INSERT INTO service_requests (requester_id, worker_id, status, created_at) 
        VALUES (?, ?, 'pending', NOW())
    ");
    $stmt->execute([$requester_id, $worker_id]);

    header("Location: index.php?success=1");
    exit;
} else {
    header("Location: index.php?error=1");
    exit;
}
?>
