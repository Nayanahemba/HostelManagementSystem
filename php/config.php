<?php
// Database connection
$host = "localhost";
$user = "root";
$password = "";
$database = "hostel_db";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Start session
session_start();

// Admin credentials
define("ADMIN_USERNAME", "admin");    // change "admin" to your desired username
define("ADMIN_PASSWORD", "admin123"); // change "admin123" to your desired password
?>