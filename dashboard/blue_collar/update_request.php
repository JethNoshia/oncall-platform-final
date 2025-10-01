<?php
session_start();
require_once '../../config/database.php';
header('Content-Type: application/json');

// ✅ Protect page: only blue_collar workers
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'blue_collar') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

// ✅ Validate input
if (!isset($_POST['request_id'], $_POST['action'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing parameters']);
    exit;
}

$request_id = (int)$_POST['request_id'];
$action = $_POST['action'];

if (!in_array($action, ['accept', 'reject'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
    exit;
}

$status = $action === 'accept' ? 'accepted' : 'rejected';

try {
    $stmt = $pdo->prepare("UPDATE service_requests SET status = ? WHERE id = ? AND worker_id = ?");
    $stmt->execute([$status, $request_id, $user_id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'status' => $status]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Request not found or not yours']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error', 'error' => $e->getMessage()]);
}
