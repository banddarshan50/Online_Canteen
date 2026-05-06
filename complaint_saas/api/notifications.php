<?php
require_once 'config.php';
require_once 'jwt_helper.php';

$user = getAuthenticatedUser($pdo);

$stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY created_at DESC");
$stmt->execute([$user['id']]);
$notifications = $stmt->fetchAll();

// Mark as read
$stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
$stmt->execute([$user['id']]);

echo json_encode(['messages' => $notifications]);
?>