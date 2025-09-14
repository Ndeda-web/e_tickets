<?php
header('Content-Type: application/json');
include 'conf/config.php';

$reference = $_GET['external_reference'] ?? '';  // <-- match your JS param name

if (!$reference) {
    echo json_encode(['success' => false, 'message' => 'Missing reference']);
    exit;
}

$stmt = $mysqli->prepare("SELECT status FROM eticket_transactions WHERE reference=? LIMIT 1");
$stmt->bind_param("s", $reference);
$stmt->execute();
$stmt->bind_result($status);
$stmt->fetch();
$stmt->close();

if (!$status) {
    echo json_encode(['success' => false, 'message' => 'Transaction not found']);
    exit;
}

echo json_encode(['success' => true, 'status' => $status]);
