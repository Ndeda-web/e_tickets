<?php
require_once 'conf/config.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) exit('Invalid ID');

$stmt = $mysqli->prepare("SELECT * FROM mortality_review WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    echo "<p>No data found.</p>";
    exit;
}

echo "<table class='table table-bordered'>";
foreach ($data as $key => $value) {
    $label = ucwords(str_replace("_", " ", $key));
    echo "<tr><th style='width: 30%;'>{$label}</th><td>" . nl2br(htmlspecialchars($value)) . "</td></tr>";
}
echo "</table>";
