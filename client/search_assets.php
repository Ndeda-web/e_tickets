<?php
include('conf/config.php');
header('Content-Type: application/json');

$q = $_GET['q'] ?? '';

$assets = [];
if (!empty($q)) {
    $stmt = $mysqli->prepare("SELECT id, serial_number, item_description 
                              FROM ict_assets 
                              WHERE serial_number LIKE CONCAT('%', ?, '%') 
                                 OR item_description LIKE CONCAT('%', ?, '%') 
                              ORDER BY serial_number ASC 
                              LIMIT 20");
    $stmt->bind_param("ss", $q, $q);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $assets[] = [
            'id'   => $row['id'],
            'text' => $row['serial_number'] . " - " . $row['item_description']
        ];
    }
}
echo json_encode($assets);
