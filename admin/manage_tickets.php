<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

$admin_id = $_SESSION['admin_id'];
$role     = $_SESSION['role'];

$event_id = $_GET['event_id'] ?? null;
$tickets = [];
$events = [];
$ticketTypes = [];

// 🔐 Fetch events
if ($role === "Super Admin") {
    $stmt = $mysqli->prepare("SELECT id, title FROM events ORDER BY title ASC");
} else {
    $stmt = $mysqli->prepare("SELECT id, title FROM events WHERE client_id=? ORDER BY title ASC");
    $stmt->bind_param("i", $admin_id);
}
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}

// Fetch all ticket types
$stmt = $mysqli->prepare("SELECT ticket_name FROM ticket_types ORDER BY ticket_name ASC");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $ticketTypes[] = $row;
}

// 🔐 Load tickets for an event
if ($event_id) {
    if ($role === "Super Admin") {
        $stmt = $mysqli->prepare("SELECT id FROM events WHERE id=?");
        $stmt->bind_param("i", $event_id);
    } else {
        $stmt = $mysqli->prepare("SELECT id FROM events WHERE id=? AND client_id=?");
        $stmt->bind_param("ii", $event_id, $admin_id);
    }
    $stmt->execute();
    $checkEvent = $stmt->get_result()->fetch_assoc();

    if ($checkEvent) {
        $stmt = $mysqli->prepare("
            SELECT t.*,
                t.quantity AS original_quantity,
                t.sold AS sold_count,
                (t.quantity - t.sold) AS remaining_stock,
                (t.price * (1 - (t.discount_percent/100))) AS final_price,
                (t.sold * (t.price * (1 - (t.discount_percent/100)))) AS total_sales
            FROM event_tickets t
            WHERE t.event_id=?
        ");
        $stmt->bind_param("i", $event_id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $tickets[] = $row;
        }
    } else {
        $err = "Unauthorized access to event.";
        $event_id = null;
    }
}

// 🔐 Add multiple tickets
if (isset($_POST['add_ticket'])) {
    $event_id = intval($_POST['event_id']);

    if ($role === "Super Admin") {
        $stmt = $mysqli->prepare("SELECT id FROM events WHERE id=?");
        $stmt->bind_param("i", $event_id);
    } else {
        $stmt = $mysqli->prepare("SELECT id FROM events WHERE id=? AND client_id=?");
        $stmt->bind_param("ii", $event_id, $admin_id);
    }
    $stmt->execute();
    if (!$stmt->get_result()->fetch_assoc()) {
        header("Location: manage_tickets.php?err=" . urlencode("Unauthorized action."));
        exit();
    }

    $addedTypes = [];
    foreach ($_POST['type'] as $index => $type) {
        $type     = trim($_POST['type'][$index]);
        $price    = $_POST['price'][$index];
        $quantity = $_POST['quantity'][$index];
        $discount = floatval($_POST['discount_percent'][$index] ?? 0);

        if (empty($type) || empty($price) || empty($quantity)) continue;
        if (in_array($type, $addedTypes)) continue;
        $addedTypes[] = $type;

        // Prevent duplicate in DB
        $check = $mysqli->prepare("SELECT id FROM event_tickets WHERE event_id=? AND type=? AND deleted_at IS NULL");
        $check->bind_param("is", $event_id, $type);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) continue;

        // Insert new ticket with discount
        $stmt = $mysqli->prepare("INSERT INTO event_tickets (event_id, type, price, discount_percent, quantity, sold) VALUES (?, ?, ?, ?, ?, 0)");
        $stmt->bind_param("isdii", $event_id, $type, $price, $discount, $quantity);
        $stmt->execute();
    }

    $success = "Tickets added successfully.";
    header("Location: manage_tickets.php?event_id=$event_id&success=" . urlencode($success));
    exit();
}

// 🔐 Update single ticket
if (isset($_POST['update_ticket'])) {
    $ticket_id = intval($_POST['ticket_id']);
    $price     = floatval($_POST['price']);
    $quantity  = intval($_POST['quantity']);
    $discount  = floatval($_POST['discount_percent'] ?? 0);

    if ($role === "Super Admin") {
        $stmt = $mysqli->prepare("SELECT t.id FROM event_tickets t WHERE t.id=?");
        $stmt->bind_param("i", $ticket_id);
    } else {
        $stmt = $mysqli->prepare("SELECT t.id FROM event_tickets t JOIN events e ON e.id=t.event_id WHERE t.id=? AND e.client_id=?");
        $stmt->bind_param("ii", $ticket_id, $admin_id);
    }
    $stmt->execute();
    if (!$stmt->get_result()->fetch_assoc()) {
        header("Location: manage_tickets.php?err=" . urlencode("Unauthorized action."));
        exit();
    }

    $stmt = $mysqli->prepare("UPDATE event_tickets SET price=?, quantity=?, discount_percent=? WHERE id=?");
    $stmt->bind_param("didi", $price, $quantity, $discount, $ticket_id);
    $stmt->execute();

    $success = "Ticket updated successfully.";
    header("Location: manage_tickets.php?event_id=$event_id&success=" . urlencode($success));
    exit();
}

// 🔐 Delete/Restore/Permanent Delete same as before (no change)
if (isset($_POST['delete_ticket'])) {
    $ticket_id = intval($_POST['ticket_id']);
    $stmt = $mysqli->prepare("UPDATE event_tickets SET deleted_at=NOW() WHERE id=?");
    $stmt->bind_param("i", $ticket_id);
    $stmt->execute();
    $success = "Ticket deleted successfully.";
    header("Location: manage_tickets.php?event_id=$event_id&success=" . urlencode($success));
    exit();
}

if (isset($_POST['restore_ticket'])) {
    $ticket_id = intval($_POST['ticket_id']);
    $stmt = $mysqli->prepare("UPDATE event_tickets SET deleted_at=NULL WHERE id=?");
    $stmt->bind_param("i", $ticket_id);
    $stmt->execute();
    $success = "Ticket restored successfully.";
    header("Location: manage_tickets.php?event_id=$event_id&success=" . urlencode($success));
    exit();
}

if (isset($_POST['permanent_delete_ticket'])) {
    $ticket_id = intval($_POST['ticket_id']);
    $stmt = $mysqli->prepare("DELETE FROM event_tickets WHERE id=?");
    $stmt->bind_param("i", $ticket_id);
    $stmt->execute();
    $success = "Ticket permanently deleted.";
    header("Location: manage_tickets.php?event_id=$event_id&success=" . urlencode($success));
    exit();
}

// Toast messages
$success = $_GET['success'] ?? null;
$err = $_GET['err'] ?? null;
?>


<!doctype html>
<html lang="en">
<?php include("components/head.php"); ?>
<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
            <?php include 'components/app_brand.php'; ?>
            <div class="menu-inner-shadow"></div>
            <?php include 'components/side_bar.php'; ?>
        </aside>
        <div class="layout-page">
            <?php include 'components/nav_bar.php'; ?>
            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="row">
                        <div class="col-xl">
                            <div class="card mb-6">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">
                                        Manage Tickets
                                        <?php if ($event_id):
                                            $event_name = '';
                                            foreach ($events as $ev) {
                                                if ($ev['id'] == $event_id) {
                                                    $event_name = $ev['title'];
                                                    break;
                                                }
                                            }
                                        ?>
                                            (<?= htmlspecialchars($event_name) ?>)
                                        <?php endif; ?>
                                    </h5>
                                </div>
                                <div class="card-body">

                                    <!-- Event Selector -->
                                    <form method="GET" class="mb-4">
                                        <label class="form-label">Select Event</label>
                                        <select name="event_id" class="form-select" onchange="this.form.submit()" required>
                                            <option value="">-- Choose Event --</option>
                                            <?php foreach ($events as $ev): ?>
                                                <option value="<?= $ev['id'] ?>" <?= ($ev['id'] == $event_id) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($ev['title']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </form>

                                    <?php if ($event_id): ?>

                                        <!-- Add Multiple Tickets Form -->
                                        <form method="POST" class="mb-4">
                                            <input type="hidden" name="event_id" value="<?= $event_id ?>">
                                            <table class="table table-bordered" id="ticketTable">
                                                <thead>
                                                    <tr>
                                                        <th>Type</th>
                                                        <th>Price</th>
                                                        <th>Discount %</th>
                                                        <th>Quantity</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <select name="type[]" class="form-select ticket-type" required>
                                                                <option value="">-- Select Type --</option>
                                                                <?php 
                                                                $existingTypes = array_column($tickets, 'type');
                                                                foreach ($ticketTypes as $tt): 
                                                                    if (!in_array($tt['ticket_name'], $existingTypes)): ?>
                                                                        <option value="<?= htmlspecialchars($tt['ticket_name']) ?>"><?= htmlspecialchars($tt['ticket_name']) ?></option>
                                                                    <?php endif; 
                                                                endforeach; ?>
                                                            </select>
                                                        </td>
                                                        <td><input type="number" class="form-control" name="price[]" step="0.01" required></td>
                                                        <td><input type="number" class="form-control" name="discount_percent[]" step="0.01" min="0" max="100" value="0"></td>
                                                        <td><input type="number" class="form-control" name="quantity[]" required></td>
                                                        <td><button type="button" class="btn btn-danger removeRow">X</button></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <button type="button" id="addRow" class="btn btn-secondary">+ Add Another Ticket</button>
                                            <button type="submit" name="add_ticket" class="btn btn-primary mt-3">Save Tickets</button>
                                        </form>

                                        <!-- Update / Delete / Restore Existing Tickets -->
                                        <?php if (!empty($tickets)): ?>
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Type</th>
                                                        <th>Price</th>
                                                        <th>Discount %</th>
                                                        <th>Quantity</th>
                                                        <th>Final Price</th>
                                                        <th>Total Sales</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($tickets as $t): ?>
                                                        <tr class="<?= $t['deleted_at'] ? 'table-danger' : '' ?>">
                                                            <?php if (!$t['deleted_at']): ?>
                                                                <!-- Active Ticket -->
                                                                <form method="POST" style="display:inline;">
                                                                    <td>
                                                                        <input type="hidden" name="ticket_id" value="<?= $t['id'] ?>">
                                                                        <input type="text" class="form-control" value="<?= htmlspecialchars($t['type']) ?>" readonly>
                                                                    </td>
                                                                    <td><input type="number" step="0.01" class="form-control" name="price" value="<?= $t['price'] ?>" required></td>
                                                                    <td><input type="number" step="0.01" min="0" max="100" class="form-control" name="discount_percent" value="<?= $t['discount_percent'] ?>"></td>
                                                                    <td>
                                                                        <input type="number" class="form-control" name="quantity" value="<?= $t['quantity'] ?>" required>
                                                                        <small>(Original: <?= $t['original_quantity'] ?>, Sold: <?= $t['sold_count'] ?>, Balance: <?= $t['remaining_stock'] ?>)</small>
                                                                    </td>
                                                                    <td>KES <?= number_format($t['final_price'], 2) ?></td>
                                                                    <td>KES <?= number_format($t['total_sales'], 2) ?></td>
                                                                    <td>
                                                                        <button type="submit" name="update_ticket" class="btn btn-success btn-sm">Update</button>
                                                                        <button type="submit" name="delete_ticket" class="btn btn-danger btn-sm" onclick="return confirm('Delete this ticket?')">Delete</button>
                                                                    </td>
                                                                </form>
                                                            <?php else: ?>
                                                                <!-- Deleted Ticket -->
                                                                <td colspan="6"><s><?= htmlspecialchars($t['type']) ?></s> (Deleted)</td>
                                                                <td>
                                                                    <form method="POST" style="display:inline;">
                                                                        <input type="hidden" name="ticket_id" value="<?= $t['id'] ?>">
                                                                        <button type="submit" name="restore_ticket" class="btn btn-warning btn-sm">Restore</button>
                                                                    </form>
                                                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Permanently delete this ticket? This action cannot be undone.');">
                                                                        <input type="hidden" name="ticket_id" value="<?= $t['id'] ?>">
                                                                        <button type="submit" name="permanent_delete_ticket" class="btn btn-dark btn-sm">Delete Permanently</button>
                                                                    </form>
                                                                </td>
                                                            <?php endif; ?>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        <?php else: ?>
                                            <p>No tickets found for this event.</p>
                                        <?php endif; ?>

                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-backdrop fade"></div>
            </div>
        </div>
    </div>
</div>

<div class="layout-overlay layout-menu-toggle"></div>
<?php include 'components/script.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Toast notifications
<?php if ($success): ?>
Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: '<?= $success ?>', showConfirmButton: false, timer: 3000, timerProgressBar: true });
<?php elseif ($err): ?>
Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: '<?= $err ?>', showConfirmButton: false, timer: 3000, timerProgressBar: true });
<?php endif; ?>


// Add/remove rows dynamically
document.getElementById("addRow").addEventListener("click", function () {
    let table = document.querySelector("#ticketTable tbody");
    let newRow = document.createElement("tr");
    newRow.innerHTML = `
        <td>
            <select name="type[]" class="form-select ticket-type" required>
                <option value="">-- Select Type --</option>
                <?php 
                $existingTypes = array_column($tickets, 'type');
                foreach ($ticketTypes as $tt): 
                    if (!in_array($tt['ticket_name'], $existingTypes)): ?>
                        <option value="<?= htmlspecialchars($tt['ticket_name']) ?>"><?= htmlspecialchars($tt['ticket_name']) ?></option>
                    <?php endif; 
                endforeach; ?>
            </select>
        </td>
        <td><input type="number" class="form-control" name="price[]" step="0.01" required></td>
        <td><input type="number" class="form-control" name="discount_percent[]" step="0.01" min="0" max="100" value="0"></td>
        <td><input type="number" class="form-control" name="quantity[]" required></td>
        <td><button type="button" class="btn btn-danger removeRow">X</button></td>
    `;
    table.appendChild(newRow);
});

document.addEventListener("click", function (e) {
    if (e.target.classList.contains("removeRow")) {
        let row = e.target.closest("tr");
        let table = document.querySelector("#ticketTable tbody");
        if (table.rows.length > 1) row.remove();
    }
});
</script>
</body>
</html>
