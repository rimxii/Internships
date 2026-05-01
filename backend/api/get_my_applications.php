<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

 $host = 'localhost';
 $db   = 'internship_db';
 $user = 'root';
 $pass = '';

 $email = $_GET['email'] ?? null;

if (!$email) {
    echo json_encode(['error' => 'Email parameter is missing']);
    exit;
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // FIXED: Changed a.applied_at to a.created_at to match your database exactly
    $stmt = $pdo->prepare("
        SELECT a.id, a.internship_id, a.status, a.created_at, i.title, i.company 
        FROM applications a
        LEFT JOIN internships i ON a.internship_id = i.id
        WHERE a.user_email = ?
        ORDER BY a.created_at DESC
    ");
    $stmt->execute([$email]);
    $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["success" => true, "data" => $applications]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>