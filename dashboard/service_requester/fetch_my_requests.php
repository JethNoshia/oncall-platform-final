<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'service_requester') {
    http_response_code(403);
    echo json_encode([]);
    exit;
}

$requester_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT sr.id, sr.status, sr.created_at, u.full_name AS worker_name, u.phone
    FROM service_requests sr
    JOIN blue_collar_workers u ON sr.worker_id = u.user_id
    WHERE sr.requester_id = ?
    ORDER BY sr.created_at DESC
");
$stmt->execute([$requester_id]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($requests);
