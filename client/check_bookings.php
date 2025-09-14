<?php
include('conf/config.php');

$clinic = $_GET['clinic'] ?? '';
$date = $_GET['date'] ?? '';

$response = [
    'current' => 0,
    'capacity' => 0,
    'allow_overbook' => false,
    'overbook_capacity' => 0
];

if ($clinic && $date) {
    // Get current booking count
    $stmt = $mysqli->prepare("SELECT COUNT(*) FROM clinic_bookings WHERE clinic = ? AND booking_date = ?");
    $stmt->bind_param("ss", $clinic, $date);
    $stmt->execute();
    $stmt->bind_result($current);
    $stmt->fetch();
    $stmt->close();

    // Get clinic capacity and overbook settings
    $stmt = $mysqli->prepare("
        SELECT cc.capacity, cc.allow_overbook, cc.overbook_capacity
        FROM clinic_capacity cc
        JOIN departments d ON cc.department_id = d.id
        WHERE d.name = ?
    ");
    $stmt->bind_param("s", $clinic);
    $stmt->execute();
    $stmt->bind_result($capacity, $allow_overbook, $overbook_capacity);
    if ($stmt->fetch()) {
        $response = [
            'current' => (int)$current,
            'capacity' => (int)$capacity,
            'allow_overbook' => (bool)$allow_overbook,
            'overbook_capacity' => (int)$overbook_capacity
        ];
    }
    $stmt->close();
}

header('Content-Type: application/json');
echo json_encode($response);
