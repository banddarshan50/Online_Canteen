<?php
require_once 'config.php';
require_once 'jwt_helper.php';

$user = getAuthenticatedUser($pdo);
if ($user['role'] !== 'admin') {
    http_response_code(403);
    exit();
}

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="complaints_report.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'User', 'Title', 'Category', 'Priority', 'Status', 'Created At', 'Remarks']);

$stmt = $pdo->query("SELECT c.*, u.name as user_name FROM complaints c JOIN users u ON c.user_id = u.id ORDER BY c.created_at DESC");
while ($row = $stmt->fetch()) {
    fputcsv($output, [
        $row['id'],
        $row['user_name'],
        $row['title'],
        $row['category'],
        $row['priority'],
        $row['status'],
        $row['created_at'],
        $row['remarks']
    ]);
}
fclose($output);
?>