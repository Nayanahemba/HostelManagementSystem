<?php
require_once '../php/config.php';
header('Content-Type: application/json');

$result = $conn->query("SELECT id, room_number, room_type, floor, capacity, price_month, amenities, status, description FROM room_details ORDER BY room_number ASC");
$rooms = [];
while ($row = $result->fetch_assoc()) {
    $rooms[] = $row;
}
echo json_encode(['success' => true, 'rooms' => $rooms]);
?>