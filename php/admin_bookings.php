<?php
require_once '../php/config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit;
}

$action = $_POST['action'] ?? 'get_all';

if ($action === 'update') {
    $booking_id = (int)($_POST['booking_id'] ?? 0);
    $status     = trim($_POST['status']      ?? '');
    $note       = trim($_POST['admin_note']  ?? '');

    if (!$booking_id || !$status) {
        echo json_encode(['success' => false, 'message' => 'Booking ID and status required.']);
        exit;
    }

    $stmt = $conn->prepare("UPDATE booking_details SET status = ?, admin_note = ? WHERE id = ?");
    $stmt->bind_param('ssi', $status, $note, $booking_id);

    // If approved, mark room as Occupied
    if ($status === 'Approved') {
        $room_stmt = $conn->prepare(
            "UPDATE room_details SET status = 'Occupied' WHERE id = (SELECT room_id FROM booking_details WHERE id = ?)"
        );
        $room_stmt->bind_param('i', $booking_id);
        $room_stmt->execute();
        $room_stmt->close();
    }

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => "Booking status updated to $status."]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Update failed.']);
    }
    $stmt->close();
}

elseif ($action === 'delete') {
    $booking_id = (int)($_POST['booking_id'] ?? 0);
    $stmt = $conn->prepare("DELETE FROM booking_details WHERE id = ?");
    $stmt->bind_param('i', $booking_id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Booking deleted.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Delete failed.']);
    }
    $stmt->close();
}

else { // get_all
    $result = $conn->query(
        "SELECT bd.id, sd.full_name, sd.roll_number, sd.email, sd.phone,
                rd.room_number, rd.room_type, bd.check_in_date,
                bd.booking_date, bd.status, bd.admin_note
         FROM booking_details bd
         JOIN student_details sd ON bd.student_id = sd.id
         JOIN room_details    rd ON bd.room_id    = rd.id
         ORDER BY bd.booking_date DESC"
    );
    $bookings = [];
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
    echo json_encode(['success' => true, 'bookings' => $bookings]);
}
?>