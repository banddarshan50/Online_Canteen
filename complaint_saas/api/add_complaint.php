<?php
require_once 'config.php';
require_once 'jwt_helper.php';

$user = getAuthenticatedUser($pdo);

$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$category = $_POST['category'] ?? '';
$priority = $_POST['priority'] ?? 'Medium';

$filePath = null;
if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = UPLOAD_DIR;
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
    $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
    $fileName = time() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $filePath = 'uploads/' . $fileName;
    move_uploaded_file($_FILES['file']['tmp_name'], $uploadDir . $fileName);
}

$stmt = $pdo->prepare("INSERT INTO complaints (user_id, title, description, category, priority, file_path, status) VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
$stmt->execute([$user['id'], $title, $description, $category, $priority, $filePath]);
$complaintId = $pdo->lastInsertId();

// Add to timeline
$stmt = $pdo->prepare("INSERT INTO complaint_timeline (complaint_id, status, comment) VALUES (?, 'Pending', 'Complaint submitted')");
$stmt->execute([$complaintId]);

// Notify admin
$stmt = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
$stmt->execute([1, "New complaint #$complaintId from " . $user['name']]);

echo json_encode(['message' => 'Complaint submitted successfully', 'complaint_id' => $complaintId]);
?>