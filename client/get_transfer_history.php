<?php
include('conf/config.php');
$asset_id = (int)($_GET['asset_id'] ?? 0);
if (!$asset_id) { echo "No history available."; exit; }

$sql = "SELECT t.*, d_from.name AS from_dept, d_to.name AS to_dept 
        FROM asset_transfers t
        LEFT JOIN departments d_from ON t.from_department=d_from.id
        LEFT JOIN departments d_to ON t.to_department=d_to.id
        WHERE t.asset_id=? ORDER BY t.transfer_date DESC";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param('i', $asset_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "No transfer history.";
} else {
    echo '<table class="table table-striped">';
    echo '<thead><tr><th>Date</th><th>From</th><th>To</th><th>By</th><th>Remarks</th></tr></thead><tbody>';
    while ($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>'.htmlspecialchars($row['transfer_date']).'</td>';
        echo '<td>'.htmlspecialchars($row['from_dept']).'</td>';
        echo '<td>'.htmlspecialchars($row['to_dept']).'</td>';
        echo '<td>'.htmlspecialchars($row['transferred_by']).'</td>';
        echo '<td>'.htmlspecialchars($row['remarks']).'</td>';
        echo '</tr>';
    }
    echo '</tbody></table>';
}
$stmt->close();
