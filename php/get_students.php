<?php
require_once '../php/config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit;
}

$result = $conn->query(
    "SELECT id, full_name, email, phone, roll_number, course, year, address, guardian_name, guardian_phone, created_at
     FROM student_details ORDER BY created_at DESC"
);
$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}
echo json_encode(['success' => true, 'students' => $students]);
?>