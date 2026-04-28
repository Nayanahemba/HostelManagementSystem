<?php
require_once '../php/config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit;
}

$action = $_POST['action'] ?? 'get_all';

if ($action === 'respond') {
    $complaint_id    = (int)($_POST['complaint_id']    ?? 0);
    $status          = trim($_POST['status']           ?? '');
    $admin_response  = trim($_POST['admin_response']   ?? '');

    if (!$complaint_id || !$status) {
        echo json_encode(['success' => false, 'message' => 'Complaint ID and status required.']);
        exit;
    }

    $resolved_date = ($status === 'Resolved') ? date('Y-m-d H:i:s') : null;

    $stmt = $conn->prepare("UPDATE complaint_details SET status = ?, admin_response = ?, resolved_date = ? WHERE id = ?");
    $stmt->bind_param('sssi', $status, $admin_response, $resolved_date, $complaint_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Complaint updated successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Update failed.']);
    }
    $stmt->close();
}

elseif ($action === 'delete') {
    $complaint_id = (int)($_POST['complaint_id'] ?? 0);
    $stmt = $conn->prepare("DELETE FROM complaint_details WHERE id = ?");
    $stmt->bind_param('i', $complaint_id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Complaint deleted.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Delete failed.']);
    }
    $stmt->close();
}

else { // get_all
    $result = $conn->query(
        "SELECT cd.id, sd.full_name, sd.roll_number, sd.email,
                cd.type, cd.category, cd.priority, cd.subject,
                cd.message, cd.status, cd.admin_response,
                cd.submitted_date, cd.resolved_date
         FROM complaint_details cd
         JOIN student_details sd ON cd.student_id = sd.id
         ORDER BY cd.submitted_date DESC"
    );
    $complaints = [];
    while ($row = $result->fetch_assoc()) {
        $complaints[] = $row;
    }
    echo json_encode(['success' => true, 'complaints' => $complaints]);
}
?>