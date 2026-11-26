<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once "../config/database.php";

// Receive JSON data
$data = json_decode(file_get_contents("php://input"), true);

// Extract login details (can be email or username)
$identifier = trim($data['email'] ?? $data['username'] ?? '');
$password = $data['password'] ?? '';

// Prepared statement allows login using either email or fullname/username
$sql = "SELECT id, full_name, email, password, role FROM users WHERE email = ? OR full_name = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $identifier, $identifier);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {
    // Generate authentication token
    $token = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $token);
    $expiresAt = date('Y-m-d H:i:s', time() + (7 * 24 * 60 * 60));

    // Prepared statement
    $sql = "INSERT INTO auth_tokens (user_id, token_hash, expires_at) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $user['id'], $tokenHash, $expiresAt);
    $stmt->execute();

    echo json_encode([
        "code" => 1,
        "success" => true,
        "message" => "Login successful.",
        "token" => $token,
        "user" => [
            "id" => $user['id'],
            "fullname" => $user['full_name'],
            "email" => $user['email'],
            "role" => $user['role']
        ]
    ]);
} else {
    echo json_encode([
        "code" => 0,
        "success" => false,
        "message" => "You entered an invalid email or password. Please provide correct details!"
    ]);
    exit;
}

$stmt->close();
$conn->close();
?>
