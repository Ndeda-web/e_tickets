<?php
header('Content-Type: application/json');
include('conf/config.php');

$data = json_decode(file_get_contents('php://input'), true);
$name = $data['name'] ?? '';
$description = $data['description'] ?? '';

if (!$name) {
    echo json_encode(['success' => false, 'message' => 'Item name is required']);
    exit;
}

$stmt = $mysqli->prepare("INSERT INTO items (name, description) VALUES (?, ?)");
$stmt->bind_param('ss', $name, $description);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'id' => $stmt->insert_id]);
} else {
    echo json_encode(['success' => false, 'message' => $stmt->error]);
}

$stmt->close();
$mysqli->close();
?>
