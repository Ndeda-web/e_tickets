<?php
include('conf/config.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $mysqli->prepare("SELECT date_admitted, date_removed_from_ward FROM register_patient WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        echo json_encode($row);
    } else {
        echo json_encode(['date_admitted' => null, 'date_removed_from_ward' => null]);
    }

    $stmt->close();
}
?>
