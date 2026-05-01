<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

$input = file_get_contents("php://input");
$data = json_decode(file_get_contents("php://input"), true);

// 🚨 SAFETY CHECK (IMPORTANT)
if (!$data) {
    echo json_encode([
        "success" => false,
        "error" => "No data received"
    ]);
    exit;
}

$name = $data["name"] ?? "";
$email = $data["email"] ?? "";
$password = $data["password"] ?? "";

if (!$name || !$email || !$password) {
    echo json_encode([
        "success" => false,
        "error" => "Missing fields"
    ]);
    exit;
}

$conn = new PDO("mysql:host=localhost;dbname=internship_db", "root", "");

// check if user exists
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->execute([$email]);

if ($check->rowCount() > 0) {
    echo json_encode([
        "success" => false,
        "error" => "Email already exists"
    ]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$success = $stmt->execute([$name, $email, $password]);

echo json_encode([
    "success" => $success
]);