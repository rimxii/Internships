<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

 $host = 'localhost';
 $db   = 'internship_db';
 $user = 'root';
 $pass = '';

// Get the JSON data sent from React
 $data = json_decode(file_get_contents("php://input"), true);

// Basic validation
if (!$data || !isset($data['internship_id'])) {
    echo json_encode(['success' => false, 'error' => 'Missing data']);
    exit;
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Insert the application into the database
    $stmt = $pdo->prepare("INSERT INTO applications (internship_id, user_email, message) VALUES (?, ?, ?)");
    
    $stmt->execute([
        $data['internship_id'],
        $data['user_email'] ?? 'guest@example.com',
        $data['message'] ?? ''
    ]);

    // React is looking for a JSON response with 'success: true'
    echo json_encode(['success' => true]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error']);
}
?>