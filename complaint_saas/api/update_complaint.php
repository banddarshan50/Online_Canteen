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
$complaintId = $data['complaint_id'] ?? null;
$status = $data['status'] ?? null;
$remarks = $data['remarks'] ?? '';

$stmt = $pdo->prepare("UPDATE complaints SET status = ?, remarks = ? WHERE id = ?");
$stmt->execute([$status, $remarks, $complaintId]);

// Add timeline entry
$stmt = $pdo->prepare("INSERT INTO complaint_timeline (complaint_id, status, comment) VALUES (?, ?, ?)");
$stmt->execute([$complaintId, $status, "Status updated to $status" . ($remarks ? ": $remarks" : "")]);

// Notify user
$stmt = $pdo->prepare("SELECT user_id FROM complaints WHERE id = ?");
$stmt->execute([$complaintId]);
$complaint = $stmt->fetch();
if ($complaint) {
    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
    $stmt->execute([$complaint['user_id'], "Your complaint #$complaintId status changed to $status"]);
}

echo json_encode(['message' => 'Complaint updated']);
?>