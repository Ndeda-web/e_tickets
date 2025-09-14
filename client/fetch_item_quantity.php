<?php
// fetch_item_quantity.php
include('conf/config.php');

if (isset($_POST['item_id'])) {
    $item_id = intval($_POST['item_id']);

    // Sum quantity for the selected item
    $stmt = $mysqli->prepare("SELECT SUM(quantity) FROM store_items WHERE item_code = ?");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $stmt->bind_result($total_qty);
    $stmt->fetch();
    $stmt->close();

    echo $total_qty ?: 0; // Return 0 if no stock
}
?>
