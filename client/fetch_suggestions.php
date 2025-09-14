<?php
include('conf/config.php');

if(isset($_POST['query'])){
    $query = trim($_POST['query']);
    $stmt = $mysqli->prepare("SELECT DISTINCT item_description FROM warehouse_receipts WHERE item_description LIKE ? ORDER BY item_description ASC LIMIT 10");
    $like = "%$query%";
    $stmt->bind_param('s', $like);
    $stmt->execute();
    $stmt->bind_result($item);
    while($stmt->fetch()){
        echo '<a href="javascript:void(0);" class="list-group-item list-group-item-action suggestion-item">'.htmlspecialchars($item).'</a>';
    }
    $stmt->close();
}
?>
