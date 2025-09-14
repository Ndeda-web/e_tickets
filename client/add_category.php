<?php
// add_category.php
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request method"
    ]);
    exit;
}

$category_name = trim($_POST['category_name'] ?? '');
if (empty($category_name)) {
    echo json_encode([
        "status" => "error",
        "message" => "Category name is required"
    ]);
    exit;
}

// Prevent duplicates
$stmt = $mysqli->prepare("SELECT id FROM categories WHERE name = ?");
$stmt->bind_param("s", $category_name);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Category already exists"
    ]);
    exit;
}
$stmt->close();

// Insert new category
$stmt = $mysqli->prepare("INSERT INTO categories (name) VALUES (?)");
$stmt->bind_param("s", $category_name);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "id"     => $stmt->insert_id,
        "name"   => $category_name
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Database error: " . $stmt->error
    ]);
}
$stmt->close();
