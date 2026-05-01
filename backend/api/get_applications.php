<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "intership_db");

$sql = "SELECT a.id, a.message, i.title, i.company
        FROM applications a
        JOIN internships i ON a.internship_id = i.id
        ORDER BY a.id DESC";

$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}

echo json_encode($data);
?>