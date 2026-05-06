<?php
require_once 'config.php';
require_once 'jwt_helper.php';

$user = getAuthenticatedUser($pdo);
if ($user['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['message' => 'Admin access required']);
    exit();
}

$stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'user'");
$totalUsers = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM complaints");
$totalComplaints = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as pending FROM complaints WHERE status = 'Pending'");
$pendingComplaints = $stmt->fetch()['pending'];

$stmt = $pdo->query("SELECT COUNT(*) as resolved FROM complaints WHERE status = 'Resolved'");
$resolvedComplaints = $stmt->fetch()['resolved'];

$stmt = $pdo->query("SELECT status, COUNT(*) as count FROM complaints GROUP BY status");
$chartData = ['pending' => 0, 'inProgress' => 0, 'resolved' => 0];
while ($row = $stmt->fetch()) {
    if ($row['status'] == 'Pending') $chartData['pending'] = $row['count'];
    elseif ($row['status'] == 'In Progress') $chartData['inProgress'] = $row['count'];
    elseif ($row['status'] == 'Resolved') $chartData['resolved'] = $row['count'];
}

echo json_encode([
    'totalUsers' => $totalUsers,
    'totalComplaints' => $totalComplaints,
    'pendingComplaints' => $pendingComplaints,
    'resolvedComplaints' => $resolvedComplaints,
    'chartData' => $chartData
]);
?>