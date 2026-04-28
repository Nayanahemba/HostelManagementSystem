<?php
require_once '../php/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

$email    = trim($_POST['email']    ?? '');
$password = trim($_POST['password'] ?? '');

if (!$email || !$password) {
    echo json_encode(['success' => false, 'message' => 'Email and password are required.']);
    exit;
}

$stmt = $conn->prepare("SELECT id, full_name, email, password, roll_number, course FROM student_details WHERE email = ? AND is_active = 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if ($student && password_verify($password, $student['password'])) {
    $_SESSION['student_logged_in'] = true;
    $_SESSION['student_id']        = $student['id'];
    $_SESSION['student_name']      = $student['full_name'];
    $_SESSION['student_email']     = $student['email'];
    $_SESSION['student_roll']      = $student['roll_number'];
    echo json_encode(['success' => true, 'message' => 'Login successful!', 'redirect' => 'student/dashboard.php']);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
}
?>