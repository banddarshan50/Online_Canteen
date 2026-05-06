<?php
require_once 'config.php';
require_once 'jwt_helper.php';

$user = getAuthenticatedUser($pdo);
$complaintId = $_GET['id'] ?? 0;

// Verify ownership or admin
if ($user['role'] !== 'admin') {
    $stmt = $pdo->prepare("SELECT user_id FROM complaints WHERE id = ?");
    $stmt->execute([$complaintId]);
    $complaint = $stmt->fetch();
    if (!$complaint || $complaint['user_id'] != $user['id']) {
        http_response_code(403);
        echo json_encode(['message' => 'Unauthorized']);
        exit();
    }
}

$stmt = $pdo->prepare("SELECT * FROM complaint_timeline WHERE complaint_id = ? ORDER BY created_at ASC");
$stmt->execute([$complaintId]);
$timeline = $stmt->fetchAll();

echo json_encode(['timeline' => $timeline]);
?>