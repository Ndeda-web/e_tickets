<?php
include('conf/config.php');
header('Content-Type: application/json');

$asset_id = (int)($_GET['asset_id'] ?? 0);
if (!$asset_id) { 
    echo json_encode(['id'=>'','name'=>'']); 
    exit; 
}

// Get department ID
$stmt = $mysqli->prepare("SELECT department FROM ict_assets WHERE id=?");
$stmt->bind_param('i', $asset_id);
$stmt->execute();
$stmt->bind_result($dept_id);
$stmt->fetch();
$stmt->close();

// Default values
$dept_name = '';
$dept_id = $dept_id ?? 0;

// Get department name if exists
if ($dept_id > 0) {
    $stmt2 = $mysqli->prepare("SELECT name FROM departments WHERE id=?");
    $stmt2->bind_param('i', $dept_id);
    $stmt2->execute();
    $stmt2->bind_result($dept_name);
    $stmt2->fetch();
    $stmt2->close();
}

// Return JSON
echo json_encode([
    'id' => $dept_id,
    'name' => $dept_name
]);
