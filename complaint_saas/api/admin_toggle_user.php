<?php
require_once 'config.php';
require_once 'jwt_helper.php';

$user = getAuthenticatedUser($pdo);
if ($user['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['message' => 'Admin access required']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$userId = $data['user_id'] ?? null;
$action = $data['action'] ?? 'active';

$status = ($action === 'block') ? 'blocked' : 'active';
$stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ? AND role != 'admin'");
$stmt->execute([$status, $userId]);

echo json_encode(['message' => 'User status updated']);
?>