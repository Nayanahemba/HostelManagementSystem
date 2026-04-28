<?php
require_once '../php/config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit;
}

$stats = [
    'total_students'      => $conn->query("SELECT COUNT(*) c FROM student_details")->fetch_assoc()['c'],
    'total_rooms'         => $conn->query("SELECT COUNT(*) c FROM room_details")->fetch_assoc()['c'],
    'available_rooms'     => $conn->query("SELECT COUNT(*) c FROM room_details WHERE status='Available'")->fetch_assoc()['c'],
    'occupied_rooms'      => $conn->query("SELECT COUNT(*) c FROM room_details WHERE status='Occupied'")->fetch_assoc()['c'],
    'maintenance_rooms'   => $conn->query("SELECT COUNT(*) c FROM room_details WHERE status='Maintenance'")->fetch_assoc()['c'],
    'total_bookings'      => $conn->query("SELECT COUNT(*) c FROM booking_details")->fetch_assoc()['c'],
    'pending_bookings'    => $conn->query("SELECT COUNT(*) c FROM booking_details WHERE status='Pending'")->fetch_assoc()['c'],
    'approved_bookings'   => $conn->query("SELECT COUNT(*) c FROM booking_details WHERE status='Approved'")->fetch_assoc()['c'],
    'total_complaints'    => $conn->query("SELECT COUNT(*) c FROM complaint_details")->fetch_assoc()['c'],
    'pending_complaints'  => $conn->query("SELECT COUNT(*) c FROM complaint_details WHERE status='Pending'")->fetch_assoc()['c'],
    'resolved_complaints' => $conn->query("SELECT COUNT(*) c FROM complaint_details WHERE status='Resolved'")->fetch_assoc()['c'],
];

echo json_encode(['success' => true, 'stats' => $stats]);
?>