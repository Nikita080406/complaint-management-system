<?php
$host = "localhost";
$user = "root";
$pass = ""; // Default XAMPP password is empty
$db   = "complaint_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed: " . $conn->connect_error]);
    exit();
}

$conn->set_charset("utf8mb4");
?>