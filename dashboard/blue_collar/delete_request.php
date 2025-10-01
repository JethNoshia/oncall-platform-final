<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'blue_collar') {
    http_response_code(403);
    echo json_encode(['success' => false]);
    exit;
}

$user_id = $_SESSION['user_id'];
$request_id = $_POST['request_id'] ?? null;

if ($request_id) {
    $stmt = $pdo->prepare("DELETE FROM service_requests WHERE id = ? AND worker_id = ?");
    $stmt->execute([$request_id, $user_id]);
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>
