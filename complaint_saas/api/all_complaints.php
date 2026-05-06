<?php
require_once 'config.php';
require_once 'jwt_helper.php';

$user = getAuthenticatedUser($pdo);
if ($user['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['message' => 'Admin access required']);
    exit();
}

$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 100;
$stmt = $pdo->prepare("SELECT c.*, u.name as user_name FROM complaints c JOIN users u ON c.user_id = u.id ORDER BY c.created_at DESC LIMIT ?");
$stmt->execute([$limit]);
$complaints = $stmt->fetchAll();

echo json_encode(['complaints' => $complaints]);
?>