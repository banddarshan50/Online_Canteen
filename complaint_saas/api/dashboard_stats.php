<?php
require_once 'config.php';
require_once 'jwt_helper.php';

$user = getAuthenticatedUser($pdo);

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM complaints WHERE user_id = ?");
$stmt->execute([$user['id']]);
$total = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as pending FROM complaints WHERE user_id = ? AND status = 'Pending'");
$stmt->execute([$user['id']]);
$pending = $stmt->fetch()['pending'];

$stmt = $pdo->prepare("SELECT COUNT(*) as resolved FROM complaints WHERE user_id = ? AND status = 'Resolved'");
$stmt->execute([$user['id']]);
$resolved = $stmt->fetch()['resolved'];

$stmt = $pdo->prepare("SELECT status, COUNT(*) as count FROM complaints WHERE user_id = ? GROUP BY status");
$stmt->execute([$user['id']]);
$chartData = ['pending' => 0, 'inProgress' => 0, 'resolved' => 0];
while ($row = $stmt->fetch()) {
    if ($row['status'] == 'Pending') $chartData['pending'] = $row['count'];
    elseif ($row['status'] == 'In Progress') $chartData['inProgress'] = $row['count'];
    elseif ($row['status'] == 'Resolved') $chartData['resolved'] = $row['count'];
}

echo json_encode([
    'stats' => ['totalComplaints' => $total, 'pending' => $pending, 'resolved' => $resolved],
    'chartData' => $chartData
]);
?>