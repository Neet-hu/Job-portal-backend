<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$servername = "localhost";  // or "127.0.0.1"
$username   = "root";       // default user in XAMPP
$password   = "";           // no password
$database   = "jobdb";      // your database name

// Default MySQL port is 3306, so no need to set $port unless different
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "❌ Database connection failed: " . $conn->connect_error]);
    exit;
}
?>
