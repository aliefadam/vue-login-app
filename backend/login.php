<?php
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

require 'jwt.php';

$data = json_decode(file_get_contents("php://input"), true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';


if ($username === "admin" && $password === "123") {

    $payload = [
        "username" => $username,
        "iat" => time()
    ];

    $token = generateJWT($payload);

    echo json_encode([
        "success" => true,
        "token" => $token
    ]);
} else {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Login gagal"
    ]);
}
