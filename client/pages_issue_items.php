<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Nairobi');
session_start();

include('conf/config.php');
include('conf/checklogin.php');
check_login();

// Fetch available items with quantities but only "Consumables"
$items = [];
$result = $mysqli->query("
    SELECT i.id, i.name, i.description,
           COALESCE(SUM(s.quantity),0) AS available_qty,
           MAX(s.unit_type) AS unit_type
    FROM items i
    LEFT JOIN store_items s ON s.item_code = i.id
    WHERE i.item_classification = 'Consumables'
    GROUP BY i.id, i.name, i.description
    ORDER BY available_qty DESC, i.name ASC
");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
}

// Fetch departments
$departments = [];
$dept_res = $mysqli->query("SELECT id, name FROM departments ORDER BY name ASC");
if ($dept_res) {
    while ($row = $dept_res->fetch_assoc()) {
        $departments[] = $row;
    }
}

// Unit types
$unit_types = ['Boxes', 'Pcs', 'Kg', 'Litres', 'Grams', 'Rolls'];

// Handle Issue Item form submission
if (isset($_POST['submit_issue'])) {
    $item_id = $_POST['item_id'] ?? '';
    $department_issuing_id = $_POST['department_issuing_id'] ?? '';
    $department_id = $_POST['department_id'] ?? '';
    $quantity = (int) ($_POST['quantity'] ?? 0);
    $unit_type = $_POST['unit_type'] ?? '';
    $serial_number = strtoupper($_POST['serial_number'] ?? '');
    $irq_number = strtoupper($_POST['irq_number'] ?? '');
    $issued_by = $_SESSION['name'] ?? 'Unknown';
    $received_by = $_POST['received_by'] ?? '';
    $issue_date = $_POST['issue_date'] ?? date('Y-m-d');
    $remarks = $_POST['remarks'] ?? '';

    // Fetch item name
    $item_name = '';
    if ($item_id) {
        $stmt = $mysqli->prepare("SELECT name FROM items WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $item_id);
        $stmt->execute();
        $stmt->bind_result($item_name);
        $stmt->fetch();
        $stmt->close();
    }

    // Fetch department names
    $department_issuing_name = '';
    $department_name = '';
    if ($department_issuing_id) {
        $stmt = $mysqli->prepare("SELECT name FROM departments WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $department_issuing_id);
        $stmt->execute();
        $stmt->bind_result($department_issuing_name);
        $stmt->fetch();
        $stmt->close();
    }
    if ($department_id) {
        $stmt = $mysqli->prepare("SELECT name FROM departments WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $department_id);
        $stmt->execute();
        $stmt->bind_result($department_name);
        $stmt->fetch();
        $stmt->close();
    }

    // Check stock availability
    $check_stock = $mysqli->prepare("SELECT COALESCE(SUM(quantity),0) FROM store_items WHERE item_code = ?");
    $check_stock->bind_param("i", $item_id);
    $check_stock->execute();
    $check_stock->bind_result($available_qty);
    $check_stock->fetch();
    $check_stock->close();

    if ($quantity > $available_qty) {
        $err = "Not enough stock available. Only $available_qty $unit_type left.";
    }

    // Check for duplicate IRQ number
    $check_irq = $mysqli->prepare("SELECT COUNT(*) FROM issues_items WHERE irq_number = ?");
    $check_irq->bind_param("s", $irq_number);
    $check_irq->execute();
    $check_irq->bind_result($irq_count);
    $check_irq->fetch();
    $check_irq->close();

    if ($irq_count > 0) {
        $err = "This IRQ Number ($irq_number) has already been used. Please use a unique IRQ Number.";
    }

    // Issue item and deduct stock
    if (!isset($err)) {
        $mysqli->begin_transaction();

        try {
            // Insert into issues_items
            $stmt = $mysqli->prepare("INSERT INTO issues_items 
                (item_id, item_name, department_issuing_id, department_issuing_name,
                 department_receiving_id, department_receiving_name, quantity, unit_type, serial_number,
                 irq_number, issued_by, received_by, issue_date, remarks, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
            $stmt->bind_param("isississssssss",
                $item_id, $item_name, $department_issuing_id, $department_issuing_name,
                $department_id, $department_name, $quantity,
                $unit_type, $serial_number, $irq_number, $issued_by, $received_by, $issue_date, $remarks
            );
            $stmt->execute();
            $stmt->close();

            // Deduct stock (FIFO)
            $qty_to_deduct = $quantity;
            $stock_res = $mysqli->prepare("SELECT id, quantity FROM store_items WHERE item_code = ? AND quantity > 0 ORDER BY date_received ASC");
            $stock_res->bind_param("i", $item_id);
            $stock_res->execute();
            $stock_result = $stock_res->get_result();

            while ($row = $stock_result->fetch_assoc() and $qty_to_deduct > 0) {
                $deduct = min($row['quantity'], $qty_to_deduct);
                $new_qty = $row['quantity'] - $deduct;

                $update = $mysqli->prepare("UPDATE store_items SET quantity = ? WHERE id = ?");
                $update->bind_param("ii", $new_qty, $row['id']);
                $update->execute();
                $update->close();

                $qty_to_deduct -= $deduct;
            }
            $stock_res->close();

            $mysqli->commit();
            $success = "Item issued successfully and stock updated.";
        } catch (Exception $e) {
            $mysqli->rollback();
            $err = "Failed to issue item: " . $e->getMessage();
        }
    }
}
?>

<!doctype html>
<html lang="en">
<?php include 'components/head.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<body>
<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">
    <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
      <?php include 'components/app_brand.php'; ?>
      <?php include 'components/side_bar.php'; ?>
    </aside>

    <div class="layout-page">
      <?php include 'components/nav_bar.php'; ?>
      <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
          <div class="card mb-4">
            <div class="card-header"><h5>General Store - Issue Items</h5></div>
            <div class="card-body">

              <?php if (isset($success) || isset($err)): ?>
                <script>
                  Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: "<?php echo isset($success) ? 'success' : 'error'; ?>",
                    title: "<?php echo isset($success) ? $success : $err; ?>",
                    showConfirmButton: false,
                    timer: 2500,
                    timerProgressBar: true
                  });
                </script>
              <?php endif; ?>

              <form method="post">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label">Select Item (Consumables Only)</label>
                    <select name="item_id" class="form-select select2" required>
                      <option value="">-- Select Item --</option>
                      <?php foreach ($items as $item): ?>
                        <option value="<?php echo $item['id']; ?>" data-qty="<?php echo $item['available_qty']; ?>">
                          <?php echo htmlspecialchars(
                            $item['name'].' ('.$item['description'].') - '.
                            ($item['available_qty'] > 0 ? $item['available_qty'].' '.$item['unit_type'] : 'Out of Stock')
                          ); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">IRQ Number</label>
                    <input type="text" name="irq_number" class="form-control" style="text-transform:uppercase;" placeholder="Enter IRQ Number" required>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Department Issuing</label>
                    <select name="department_issuing_id" class="form-select select2" required>
                      <option value="">-- Select Issuing Department --</option>
                      <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept['id']; ?>"><?php echo htmlspecialchars($dept['name']); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Department Receiving</label>
                    <select name="department_id" class="form-select select2" required>
                      <option value="">-- Select Receiving Department --</option>
                      <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept['id']; ?>"><?php echo htmlspecialchars($dept['name']); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="quantity" min="1" class="form-control" required>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">Unit Type</label>
                    <select name="unit_type" class="form-select" required>
                      <option value="">-- Select Unit Type --</option>
                      <?php foreach ($unit_types as $unit): ?>
                        <option value="<?php echo $unit; ?>"><?php echo $unit; ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">Serial / Tag Number</label>
                    <input type="text" name="serial_number" class="form-control" style="text-transform:uppercase;">
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">Date of Issue</label>
                    <input type="date" name="issue_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Issued By</label>
                    <input type="text" class="form-control" name="issued_by" value="<?php echo $_SESSION['name'] ?? ''; ?>" readonly>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Received By</label>
                    <input type="text" class="form-control" name="received_by" placeholder="Name of person receiving" required>
                  </div>

                  <div class="col-md-12">
                    <label class="form-label">Remarks</label>
                    <textarea class="form-control" name="remarks" rows="2"></textarea>
                  </div>

                  <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" name="submit_issue" class="btn btn-danger btn-lg w-100">
                      <i class="bx bx-export me-2"></i> Issue Item
                    </button>
                  </div>
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function () {
    function formatItems(state) {
        if (!state.id) return state.text;
        let qty = $(state.element).data("qty");
        if (qty === 0 || qty === "0") {
            return $('<span style="color:red;">' + state.text + '</span>');
        }
        return state.text;
    }

    $('.select2').select2({
        placeholder: "Select an option",
        allowClear: true,
        width: '100%',
        templateResult: formatItems,
        templateSelection: formatItems
    });
});
</script>

<?php include 'components/script.php'; ?>
</body>
</html>
