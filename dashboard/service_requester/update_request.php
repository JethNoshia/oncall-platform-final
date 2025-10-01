<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'service_requester') {
    http_response_code(403);
    echo json_encode(['success'=>false,'message'=>'Forbidden']);
    exit;
}

$requester_id = $_SESSION['user_id'];
$request_id = $_POST['request_id'] ?? null;
$action = $_POST['action'] ?? null;

if (!$request_id || !$action) {
    echo json_encode(['success'=>false,'message'=>'Invalid request']);
    exit;
}

// Verify request belongs to this requester
$stmt = $pdo->prepare("SELECT * FROM service_requests WHERE id=? AND requester_id=?");
$stmt->execute([$request_id, $requester_id]);
$request = $stmt->fetch();

if (!$request) {
    echo json_encode(['success'=>false,'message'=>'Request not found']);
    exit;
}

try {
    if ($action === 'accept') {
        $update = $pdo->prepare("UPDATE service_requests SET status='accepted' WHERE id=?");
        $update->execute([$request_id]);
        $status = 'accepted';
    } elseif ($action === 'reject') {
        $update = $pdo->prepare("UPDATE service_requests SET status='rejected' WHERE id=?");
        $update->execute([$request_id]);
        $status = 'rejected';
    } elseif ($action === 'delete') {
        $delete = $pdo->prepare("DELETE FROM service_requests WHERE id=?");
        $delete->execute([$request_id]);
        $status = 'deleted';
    } else {
        echo json_encode(['success'=>false,'message'=>'Invalid action']);
        exit;
    }

    echo json_encode(['success'=>true,'status'=>$status]);
} catch (Exception $e) {
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
