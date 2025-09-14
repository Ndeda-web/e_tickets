<?php
include('conf/config.php');
header('Content-Type: application/json');

$query = $_GET['query'] ?? '';

if (strlen($query) < 2) {
    echo json_encode([]);
    exit;
}

$stmt = $mysqli->prepare("
    SELECT DISTINCT 
        patient_id, 
        patient_name AS name, 
        phone_number, 
        email, 
        patient_source AS source,
        age,
        residence
    FROM clinic_bookings
    WHERE patient_id LIKE CONCAT('%', ?, '%')
       OR patient_name LIKE CONCAT('%', ?, '%')
    ORDER BY patient_name ASC
    LIMIT 10
");
$stmt->bind_param("ss", $query, $query);
$stmt->execute();
$result = $stmt->get_result();

$patients = [];
while ($row = $result->fetch_assoc()) {
    $patients[] = $row;
}

echo json_encode($patients);
