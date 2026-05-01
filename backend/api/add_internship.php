<?php
// Show errors in browser for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

 $host = 'localhost';
 $db   = 'internship_db';
 $user = 'root';
 $pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get the JSON body from React
    $data = json_decode(file_get_contents("php://input"), true);

    // Check if data arrived
    if (!$data) {
        echo json_encode(['success' => false, 'error' => 'No data received from React']);
        exit;
    }

    // Extract variables safely
    $title = trim($data['title'] ?? '');
    $company = trim($data['company'] ?? '');
    $field = trim($data['field'] ?? '');
    $description = trim($data['description'] ?? '');

    // Basic validation
    if (empty($title) || empty($company) || empty($field) || empty($description)) {
        echo json_encode(['success' => false, 'error' => 'All fields are required']);
        exit;
    }

    // Insert into database
    $stmt = $pdo->prepare("INSERT INTO internships (title, company, field, description) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $company, $field, $description]);

    echo json_encode(['success' => true, 'message' => 'Internship added successfully']);

} catch (PDOException $e) {
    http_response_code(500);
    // This will tell you EXACTLY why it failed
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
?>