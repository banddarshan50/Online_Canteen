<?php
require_once 'config.php';
require_once 'jwt_helper.php';

$user = getAuthenticatedUser($pdo);
$data = json_decode(file_get_contents('php://input'), true);
$newPassword = $data['password'] ?? '';

$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
$stmt->execute([$hashedPassword, $user['id']]);

echo json_encode(['message' => 'Password updated successfully']);
?>