<?php
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

require 'jwt.php';

$auth = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

if (!$auth || !preg_match('/Bearer\s(\S+)/', $auth, $matches)) {
    http_response_code(401);
    echo json_encode(["message" => "Token tidak ada"]);
    exit;
}

$token = $matches[1];
$payload = verifyJWT($token);

if (!$payload) {
    http_response_code(401);
    echo json_encode(["message" => "Token tidak valid"]);
    exit;
}

echo json_encode([
    "message" => "Berhasil ambil data",
    "data" => [
        "nama" => "Alief",
        "tujuan" => "Melakukan Tes Pengujian PT. Buana Multi Teknik",
        "harapan" => "Bismillah diterima kerja, aamiin",
    ]
]);
