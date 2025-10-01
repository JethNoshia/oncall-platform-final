<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'blue_collar') {
    http_response_code(403);
    echo json_encode([]);
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT sr.id, sr.status, sr.created_at, u.username AS requester_name
    FROM service_requests sr
    JOIN users u ON sr.requester_id = u.user_id
    WHERE sr.worker_id = ?
    ORDER BY sr.created_at DESC
");
$stmt->execute([$user_id]);
$service_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($service_requests);
?>
