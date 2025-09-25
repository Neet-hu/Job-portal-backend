<?php
include 'config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"));

$username = $data->username;
$password = $data->password;

$sql = "SELECT * FROM registration WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    // Verify password
    if (password_verify($password, $user['password'])) {

        // Check approval status if column exists
        if (isset($user['approved']) && $user['approved'] == 0 && $user['user_type'] != 'admin') {
            echo json_encode(['status' => false, 'error' => 'Account pending admin approval.']);
            exit;
        }

        echo json_encode([
            'status' => true,
            'message' => 'Login successful',
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'user_type' => $user['user_type']
            ]
        ]);
    } else {
        echo json_encode(['status' => false, 'error' => 'Invalid password']);
    }
} else {
    echo json_encode(['status' => false, 'error' => 'User not found']);
}
?>
