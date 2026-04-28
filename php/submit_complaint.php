<?php
require_once '../php/config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

$student_id = (int)$_SESSION['student_id'];
$type       = trim($_POST['type']     ?? '');
$category   = trim($_POST['category'] ?? '');
$priority   = trim($_POST['priority'] ?? '');
$subject    = trim($_POST['subject']  ?? '');
$message    = trim($_POST['message']  ?? '');

if (!$type || !$category || !$priority || !$subject || !$message) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO complaint_details (student_id, type, category, priority, subject, message) VALUES (?,?,?,?,?,?)");
$stmt->bind_param('isssss', $student_id, $type, $category, $priority, $subject, $message);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Complaint submitted successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to submit complaint.']);
}
$stmt->close();
?>