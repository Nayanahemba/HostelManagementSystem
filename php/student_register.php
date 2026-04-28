<?php
require_once '../php/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

$full_name      = trim($_POST['full_name']      ?? '');
$email          = trim($_POST['email']          ?? '');
$password       = trim($_POST['password']       ?? '');
$phone          = trim($_POST['phone']          ?? '');
$roll_number    = trim($_POST['roll_number']    ?? '');
$course         = trim($_POST['course']         ?? '');
$year           = trim($_POST['year']           ?? '');
$address        = trim($_POST['address']        ?? '');
$guardian_name  = trim($_POST['guardian_name']  ?? '');
$guardian_phone = trim($_POST['guardian_phone'] ?? '');

// Basic validation
if (!$full_name || !$email || !$password || !$phone || !$roll_number || !$course || !$year || !$address || !$guardian_name || !$guardian_phone) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit;
}
if (!preg_match('/^\d{10}$/', $phone)) {
    echo json_encode(['success' => false, 'message' => 'Phone must be 10 digits.']);
    exit;
}
if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters.']);
    exit;
}

// Check duplicates
$dup = $conn->prepare("SELECT id FROM student_details WHERE email = ? OR roll_number = ?");
$dup->bind_param('ss', $email, $roll_number);
$dup->execute();
$dup->store_result();
if ($dup->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Email or roll number already registered.']);
    exit;
}
$dup->close();

$hashed = password_hash($password, PASSWORD_BCRYPT);

$stmt = $conn->prepare("INSERT INTO student_details (full_name, email, password, phone, roll_number, course, year, address, guardian_name, guardian_phone) VALUES (?,?,?,?,?,?,?,?,?,?)");
$stmt->bind_param('ssssssssss', $full_name, $email, $hashed, $phone, $roll_number, $course, $year, $address, $guardian_name, $guardian_phone);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Registration successful! You can now log in.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Registration failed. Please try again.']);
}
$stmt->close();
?>