<?php
require_once '../php/config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Please login first.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

$student_id    = (int)$_SESSION['student_id'];
$room_id       = (int)($_POST['room_id']       ?? 0);
$check_in_date = trim($_POST['check_in_date']  ?? '');

if (!$room_id || !$check_in_date) {
    echo json_encode(['success' => false, 'message' => 'Room and check-in date are required.']);
    exit;
}

// Check if student already has an active/pending booking
$chk = $conn->prepare("SELECT id FROM booking_details WHERE student_id = ? AND status IN ('Pending','Approved')");
$chk->bind_param('i', $student_id);
$chk->execute();
$chk->store_result();
if ($chk->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'You already have an active or pending booking.']);
    $chk->close();
    exit;
}
$chk->close();

// Check room availability
$room_chk = $conn->prepare("SELECT status FROM room_details WHERE id = ?");
$room_chk->bind_param('i', $room_id);
$room_chk->execute();
$room_res = $room_chk->get_result()->fetch_assoc();
$room_chk->close();

if (!$room_res || $room_res['status'] !== 'Available') {
    echo json_encode(['success' => false, 'message' => 'Selected room is not available.']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO booking_details (student_id, room_id, check_in_date) VALUES (?,?,?)");
$stmt->bind_param('iis', $student_id, $room_id, $check_in_date);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Booking request submitted! Awaiting admin approval.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Booking failed. Please try again.']);
}
$stmt->close();
?>