<?php
require_once '../php/config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['student_logged_in'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$student_id = (int)$_SESSION['student_id'];

// Student profile
$profile_stmt = $conn->prepare("SELECT full_name, email, phone, roll_number, course, year, address, guardian_name, guardian_phone FROM student_details WHERE id = ?");
$profile_stmt->bind_param('i', $student_id);
$profile_stmt->execute();
$profile = $profile_stmt->get_result()->fetch_assoc();
$profile_stmt->close();

// Bookings
$booking_stmt = $conn->prepare(
    "SELECT bd.id, rd.room_number, rd.room_type, rd.price_month, bd.check_in_date, bd.status, bd.admin_note, bd.booking_date
     FROM booking_details bd
     JOIN room_details rd ON bd.room_id = rd.id
     WHERE bd.student_id = ?
     ORDER BY bd.booking_date DESC"
);
$booking_stmt->bind_param('i', $student_id);
$booking_stmt->execute();
$bookings_result = $booking_stmt->get_result();
$bookings = [];
while ($row = $bookings_result->fetch_assoc()) {
    $bookings[] = $row;
}
$booking_stmt->close();

// Complaints
$complaint_stmt = $conn->prepare(
    "SELECT id, type, category, priority, subject, message, status, admin_response, submitted_date, resolved_date
     FROM complaint_details WHERE student_id = ? ORDER BY submitted_date DESC"
);
$complaint_stmt->bind_param('i', $student_id);
$complaint_stmt->execute();
$complaints_result = $complaint_stmt->get_result();
$complaints = [];
while ($row = $complaints_result->fetch_assoc()) {
    $complaints[] = $row;
}
$complaint_stmt->close();

echo json_encode([
    'success'    => true,
    'profile'    => $profile,
    'bookings'   => $bookings,
    'complaints' => $complaints
]);
?>