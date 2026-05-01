<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

 $host = 'localhost';
 $db   = 'internship_db';
 $user = 'root';
 $pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // CHECK IF WE ARE FETCHING A SINGLE INTERNSHIP OR ALL OF THEM
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        // Get specific internship for the Details page
        $stmt = $pdo->prepare("SELECT * FROM internships WHERE id = ? LIMIT 1");
        $stmt->execute([$_GET['id']]);
        $internships = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        // Get all internships for the Home page
        $stmt = $pdo->query("SELECT * FROM internships ORDER BY id DESC");
        $internships = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Output wrapped in "data" to match your system's format
    echo json_encode(["success" => true, "data" => $internships]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>