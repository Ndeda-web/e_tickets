<?php
require_once 'conf/config.php';

$clinic = $_GET['clinic'] ?? '';
$start = $_GET['start'] ?? '';
$end = $_GET['end'] ?? '';

if ($clinic && $start && $end) {
    $stmt = $mysqli->prepare("
        SELECT * FROM clinic_bookings 
        WHERE clinic = ? 
        AND booking_date BETWEEN ? AND ? 
        AND is_confirmed = 1 
        ORDER BY booking_date ASC
    ");
    $stmt->bind_param("sss", $clinic, $start, $end);
    $stmt->execute();
    $result = $stmt->get_result();

    $bookings = [];
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($bookings);
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Missing or invalid parameters.']);
}
?>
