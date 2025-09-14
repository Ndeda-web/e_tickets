<?php
header('Content-Type: application/json');
include('conf/config.php');

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
  echo json_encode(['success' => false, 'message' => 'Invalid JSON input.']);
  exit;
}

$categoryName = trim($data['name'] ?? '');

if ($categoryName === '') {
  echo json_encode(['success' => false, 'message' => 'Category name is required.']);
  exit;
}

$stmt = $mysqli->prepare("SELECT id FROM service_categories WHERE name = ?");
$stmt->bind_param('s', $categoryName);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
  echo json_encode(['success' => false, 'message' => 'Category already exists.']);
  exit;
}
$stmt->close();

$insert = $mysqli->prepare("INSERT INTO service_categories (name) VALUES (?)");
$insert->bind_param('s', $categoryName);

if ($insert->execute()) {
  echo json_encode(['success' => true]);
} else {
  echo json_encode(['success' => false, 'message' => 'Failed to insert category.']);
}
?>
