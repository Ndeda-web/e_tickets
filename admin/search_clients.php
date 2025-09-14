<?php
require_once 'conf/config.php';

$term = trim($_GET['term'] ?? '');
$suggestions = [];

if (!empty($term)) {
    $stmt = $mysqli->prepare("SELECT DISTINCT client_name FROM register_patient WHERE client_name LIKE ? ORDER BY client_name LIMIT 10");
    $like = '%' . $term . '%';
    $stmt->bind_param('s', $like);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $suggestions[] = $row['client_name'];
    }

    $stmt->close();
}

header('Content-Type: application/json');
echo json_encode($suggestions);
