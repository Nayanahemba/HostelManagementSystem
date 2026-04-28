<?php
require_once '../php/config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// ── ADD ROOM ─────────────────────────────────────────────────
if ($action === 'add') {
    $room_number = trim($_POST['room_number'] ?? '');
    $room_type   = trim($_POST['room_type']   ?? '');
    $floor       = (int)($_POST['floor']       ?? 1);
    $capacity    = (int)($_POST['capacity']    ?? 1);
    $price       = (float)($_POST['price_month'] ?? 0);
    $amenities   = trim($_POST['amenities']   ?? '');
    $description = trim($_POST['description'] ?? '');
    $status      = trim($_POST['status']      ?? 'Available');

    if (!$room_number || !$room_type || !$price) {
        echo json_encode(['success' => false, 'message' => 'Room number, type and price are required.']);
        exit;
    }

    // Check duplicate room number
    $dup = $conn->prepare("SELECT id FROM room_details WHERE room_number = ?");
    $dup->bind_param('s', $room_number);
    $dup->execute();
    $dup->store_result();
    if ($dup->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Room number already exists.']);
        $dup->close();
        exit;
    }
    $dup->close();

    $stmt = $conn->prepare("INSERT INTO room_details (room_number, room_type, floor, capacity, price_month, amenities, description, status) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->bind_param('ssiidsss', $room_number, $room_type, $floor, $capacity, $price, $amenities, $description, $status);

    if ($stmt->execute()) {
        $new_id = $stmt->insert_id;
        echo json_encode(['success' => true, 'message' => 'Room added successfully!', 'room_id' => $new_id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add room.']);
    }
    $stmt->close();
}

// ── DELETE ROOM ───────────────────────────────────────────────
elseif ($action === 'delete') {
    $room_id = (int)($_POST['room_id'] ?? 0);
    if (!$room_id) {
        echo json_encode(['success' => false, 'message' => 'Room ID required.']);
        exit;
    }

    // Check if room has active bookings
    $chk = $conn->prepare("SELECT id FROM booking_details WHERE room_id = ? AND status IN ('Pending','Approved')");
    $chk->bind_param('i', $room_id);
    $chk->execute();
    $chk->store_result();
    if ($chk->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Cannot delete room with active bookings.']);
        $chk->close();
        exit;
    }
    $chk->close();

    $stmt = $conn->prepare("DELETE FROM room_details WHERE id = ?");
    $stmt->bind_param('i', $room_id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Room deleted successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete room.']);
    }
    $stmt->close();
}

// ── UPDATE ROOM STATUS ────────────────────────────────────────
elseif ($action === 'update_status') {
    $room_id = (int)($_POST['room_id'] ?? 0);
    $status  = trim($_POST['status']  ?? '');
    if (!$room_id || !$status) {
        echo json_encode(['success' => false, 'message' => 'Room ID and status required.']);
        exit;
    }
    $stmt = $conn->prepare("UPDATE room_details SET status = ? WHERE id = ?");
    $stmt->bind_param('si', $status, $room_id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Room status updated!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Update failed.']);
    }
    $stmt->close();
}

// ── GET ALL ROOMS ─────────────────────────────────────────────
elseif ($action === 'get_all' || $action === '') {
    $result = $conn->query("SELECT * FROM room_details ORDER BY room_number ASC");
    $rooms  = [];
    while ($row = $result->fetch_assoc()) {
        $rooms[] = $row;
    }
    echo json_encode(['success' => true, 'rooms' => $rooms]);
}

else {
    echo json_encode(['success' => false, 'message' => 'Unknown action.']);
}
?>