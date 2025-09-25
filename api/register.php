<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include 'config.php';




// Read JSON input
$data = json_decode(file_get_contents("php://input"));

// Validate input
if (!isset($data->username) || !isset($data->password) || !isset($data->user_type)) {
    echo json_encode(['status' => false, 'error' => 'Missing required fields']);
    exit;
}

$username = trim($data->username);
$password = password_hash($data->password, PASSWORD_BCRYPT);
$user_type = trim($data->user_type);

// Insert into table
$sql = "INSERT INTO registration (user_name, password, user_type) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $password, $user_type);

if ($stmt->execute()) {
    echo json_encode([
        'status' => true,
        'message' => 'Registration successful!'
    ]);
} else {
    echo json_encode([
        'status' => false,
        'error' => 'Registration failed. Username may already exist.'
    ]);
}
?>
