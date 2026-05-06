<?php
require_once 'config.php';
require_once 'jwt_helper.php';

$user = getAuthenticatedUser($pdo);

$stmt = $pdo->prepare("SELECT * FROM complaints WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user['id']]);
$complaints = $stmt->fetchAll();

echo json_encode(['complaints' => $complaints]);
?>