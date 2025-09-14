<?php
include('conf/config.php');
header('Content-Type: application/json');

$q = $_GET['q'] ?? '';

// If no query provided, return first 20 items
if (empty($q)) {
    $stmt = $mysqli->prepare("SELECT id, name, description FROM items ORDER BY name ASC LIMIT 20");
} else {
    $stmt = $mysqli->prepare("
        SELECT id, name, description 
        FROM items 
        WHERE name LIKE CONCAT('%', ?, '%') 
           OR description LIKE CONCAT('%', ?, '%')
        ORDER BY name ASC 
        LIMIT 20
    ");
    $stmt->bind_param("ss", $q, $q);
}

$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $text = $row['name'];
    if (!empty($row['description'])) {
        $text .= " - " . $row['description'];
    }
    $data[] = [
        'id' => $row['id'],
        'text' => $text
    ];
}

echo json_encode($data);
