<?php
require_once 'config.php';
header('Content-Type: application/json');

if (isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in'] === true) {
    echo json_encode([
        'logged_in' => true,
        'name'      => $_SESSION['student_name'] ?? '',
        'roll'      => $_SESSION['student_roll'] ?? ''
    ]);
} else {
    echo json_encode(['logged_in' => false]);
}
?>