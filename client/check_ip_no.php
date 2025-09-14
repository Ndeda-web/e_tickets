<?php
include('conf/config.php');

$ip_no = $_GET['ip_no'] ?? '';

$stmt = $mysqli->prepare("SELECT id FROM mortality_review WHERE ip_no = ?");
$stmt->bind_param("s", $ip_no);
$stmt->execute();
$stmt->store_result();
echo json_encode(['exists' => $stmt->num_rows > 0]);
$stmt->close();
