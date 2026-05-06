<?php
require_once 'config.php';
require_once 'jwt_helper.php';

$user = getAuthenticatedUser($pdo);
if ($user['role'] !== 'admin') {
    http_response_code(403);
    exit();
}

// Simple HTML report (browser will print to PDF)
header('Content-Type: text/html');
echo '<!DOCTYPE html>
<html>
<head><title>Complaints Report</title>
<style>
body { font-family: Arial; margin: 40px; }
table { width: 100%; border-collapse: collapse; }
th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
th { background: #8b5cf6; color: white; }
</style>
</head>
<body>
<h1>FoodFlow - Complaints Report</h1>
<p>Generated: ' . date('Y-m-d H:i:s') . '</p>
<table>
<tr><th>ID</th><th>User</th><th>Title</th><th>Status</th><th>Created</th></tr>';

$stmt = $pdo->query("SELECT c.*, u.name as user_name FROM complaints c JOIN users u ON c.user_id = u.id ORDER BY c.created_at DESC");
while ($row = $stmt->fetch()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['user_name']}</td>
        <td>{$row['title']}</td>
        <td>{$row['status']}</td>
        <td>{$row['created_at']}</td>
    </tr>";
}
echo '</table></body></html>';
?>