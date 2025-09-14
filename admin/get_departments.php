<?php
require 'conf/config.php';

header('Content-Type: application/json');

$sql = "SELECT id, name FROM departments ORDER BY name ASC";
$result = $mysqli->query($sql);

$departments = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $departments[] = $row;
    }
}

echo json_encode($departments);
?>
