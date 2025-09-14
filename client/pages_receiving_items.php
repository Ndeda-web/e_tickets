<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Nairobi');
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

// ========================== FETCH EXISTING DATA ============================= //

// Fetch only items classified as "Consumables"
$items = [];
$result = $mysqli->query("
    SELECT i.id, i.name, i.description,
           COALESCE(SUM(s.quantity),0) AS available_qty,
           MAX(s.unit_type) AS unit_type
    FROM items i
    LEFT JOIN store_items s ON s.item_code = i.id
    WHERE i.item_classification = 'Consumables'
    GROUP BY i.id, i.name, i.description
    ORDER BY i.name ASC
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

// Fetch suppliers
$suppliers = [];
$sup_res = $mysqli->query("SELECT id, name FROM suppliers ORDER BY name ASC");
if ($sup_res) {
    while ($row = $sup_res->fetch_assoc()) {
        $suppliers[] = $row;
    }
}

// Unit types
$unit_types = ['Boxes', 'Pcs', 'Kg', 'Litres', 'Grams', 'Rolls'];

// ========================== HANDLE ADD SUPPLIER ============================= //
if (isset($_POST['add_supplier'])) {
    $new_supplier = trim($_POST['new_supplier']);
    $new_contact  = trim($_POST['new_contact']);

    if (!empty($new_supplier)) {
        $stmt = $mysqli->prepare("SELECT id FROM suppliers WHERE contact = ? LIMIT 1");
        $stmt->bind_param("s", $new_contact);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $err = "Supplier with this contact already exists.";
        } else {
            $stmt->close();
            $stmt = $mysqli->prepare("INSERT INTO suppliers (name, contact, created_at) VALUES (?, ?, NOW())");
            $stmt->bind_param("ss", $new_supplier, $new_contact);
            if ($stmt->execute()) {
                $success = "Supplier added successfully.";
            } else {
                $err = "Failed to add supplier: " . $stmt->error;
            }
        }
        $stmt->close();
    } else {
        $err = "Supplier name cannot be empty.";
    }
}

// ========================== HANDLE ADD ITEM ============================= //
if (isset($_POST['add_item'])) {
    $item_name = trim($_POST['item_name']);
    $item_desc = trim($_POST['item_description']);

    if (!empty($item_name)) {
        $stmt = $mysqli->prepare("INSERT INTO items (name, description, item_classification, created_by, created_at) VALUES (?, ?, 'Consumables', ?, NOW())");
        $created_by = $_SESSION['name'] ?? 'System';
        $stmt->bind_param("sss", $item_name, $item_desc, $created_by);
        if ($stmt->execute()) {
            $success = "Item added successfully.";
        } else {
            $err = "Failed to add item: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $err = "Item name cannot be empty.";
    }
}

// ========================== HANDLE RECEIVING ITEMS ============================= //
if (isset($_POST['submit_item'])) {
    $item_id = $_POST['item_id'] ?? '';
    $department_id = $_POST['department_id'] ?? '';
    $quantity = $_POST['quantity'] ?? '';
    $unit_type = $_POST['unit_type'] ?? '';
    $serial_number = strtoupper($_POST['serial_number'] ?? '');
    $unit_price = $_POST['unit_price'] ?? '';
    $supplier_id = $_POST['supplier_id'] ?? '';
    $date_received = $_POST['date_received'] ?? date('Y-m-d');
    $received_by = $_SESSION['name'] ?? 'Unknown';
    $date_registered = date('Y-m-d');

    // Get supplier name
    $supplier = '';
    if ($supplier_id) {
        $stmt = $mysqli->prepare("SELECT name FROM suppliers WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $supplier_id);
        $stmt->execute();
        $stmt->bind_result($supplier);
        $stmt->fetch();
        $stmt->close();
    }

    // Handle Delivery Note upload
    $dnote_path = '';
    if (isset($_FILES['dnote']) && $_FILES['dnote']['error'] == 0) {
        $upload_dir = 'uploads/dnotes/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $filename = time() . '_' . basename($_FILES['dnote']['name']);
        $target_file = $upload_dir . $filename;

        if (move_uploaded_file($_FILES['dnote']['tmp_name'], $target_file)) {
            $dnote_path = $target_file;
        } else {
            $err = "Failed to upload delivery note.";
        }
    }

    // Get item name
    $item_name = '';
    if ($item_id) {
        $stmt = $mysqli->prepare("SELECT name FROM items WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $item_id);
        $stmt->execute();
        $stmt->bind_result($item_name);
        $stmt->fetch();
        $stmt->close();
    }

    // Get department name
    $department_name = '';
    if ($department_id) {
        $stmt = $mysqli->prepare("SELECT name FROM departments WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $department_id);
        $stmt->execute();
        $stmt->bind_result($department_name);
        $stmt->fetch();
        $stmt->close();
    }

    // Ensure serial number uniqueness
    if (!empty($serial_number)) {
        $check_serial = $mysqli->prepare("SELECT id FROM store_items WHERE serial_number = ?");
        $check_serial->bind_param("s", $serial_number);
        $check_serial->execute();
        $check_serial->store_result();
        if ($check_serial->num_rows > 0) {
            $err = "This Serial / Tag Number already exists.";
        }
        $check_serial->close();
    }

    // Insert
    if (!isset($err)) {
        $stmt = $mysqli->prepare("INSERT INTO store_items 
            (item_code, item_name, department, quantity, unit_type, serial_number, unit_price, supplier, date_received, received_by, date_registered, dnote_path, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssissdsssss",
            $item_id, $item_name, $department_name, $quantity, $unit_type, $serial_number,
            $unit_price, $supplier, $date_received, $received_by, $date_registered, $dnote_path
        );
        if ($stmt->execute()) {
            $success = "Item received successfully.";
        } else {
            $err = "Submission failed: " . $stmt->error;
        }
        $stmt->close();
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
            <div class="card-header"><h5>General Store - Goods Receive Note (GRN)</h5></div>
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

              <form method="post" enctype="multipart/form-data">
                <div class="row g-3">

                  <!-- Items (Only Consumables will appear) -->
                  <div class="col-md-6">
                    <label class="form-label">Select Item (Consumables Only)</label>
                    <select name="item_id" class="form-select select2" required>
                      <option value="">-- Select Item --</option>
                      <?php foreach ($items as $item): ?>
                        <option value="<?php echo $item['id']; ?>"
                                data-qty="<?php echo $item['available_qty']; ?>">
                          <?php echo htmlspecialchars(
                            $item['name'].' ('.$item['description'].') - '.
                            ($item['available_qty'] > 0 ? $item['available_qty'].' '.$item['unit_type'] : 'Out of Stock')
                          ); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <!-- Department -->
                  <div class="col-md-6">
                    <label class="form-label">Receiving Department</label>
                    <select name="department_id" class="form-select select2" required>
                      <option value="">-- Select Department --</option>
                      <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept['id']; ?>"><?php echo htmlspecialchars($dept['name']); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <!-- Other fields remain same -->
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
                    <label class="form-label">Unit Price</label>
                    <input type="number" name="unit_price" step="0.01" class="form-control" required>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">Serial / Tag Number</label>
                    <input type="text" name="serial_number" class="form-control" style="text-transform:uppercase;">
                  </div>

                  <!-- Suppliers with Add button -->
                  <div class="col-md-8 d-flex">
                    <div class="flex-grow-1 me-2">
                      <label class="form-label">Supplier</label>
                      <select name="supplier_id" id="supplier" class="form-select select2" required>
                        <option value="">-- Select Supplier --</option>
                        <?php foreach ($suppliers as $sup): ?>
                          <option value="<?php echo $sup['id']; ?>"><?php echo htmlspecialchars($sup['name']); ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="d-flex align-items-end">
                      <button type="button" class="btn btn-primary mb-1" data-bs-toggle="modal" data-bs-target="#addSupplierModal">
                        Add
                      </button>
                    </div>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Date Received</label>
                    <input type="date" name="date_received" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Received By</label>
                    <input type="text" class="form-control" name="received_by" value="<?php echo $_SESSION['name'] ?? ''; ?>" readonly>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Delivery Note (optional)</label>
                    <input type="file" name="dnote" class="form-control" accept=".pdf,.jpg,.png,.jpeg">
                  </div>

                  <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" name="submit_item" class="btn btn-success btn-lg w-100">
                      <i class="bx bx-check me-2"></i> Receive Item
                    </button>
                  </div>

                </div>
              </form>

              <!-- Supplier Modal -->
              <div class="modal fade" id="addSupplierModal" tabindex="-1">
                <div class="modal-dialog">
                  <form method="post" class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title">Add New Supplier</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <div class="mb-3">
                        <label class="form-label">Supplier Name</label>
                        <input type="text" name="new_supplier" class="form-control" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Contact</label>
                        <input type="text" name="new_contact" class="form-control" required>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                      <button type="submit" name="add_supplier" class="btn btn-primary">Save</button>
                    </div>
                  </form>
                </div>
              </div>

              <!-- Item Modal (still here for future use, hidden) -->
              <div class="modal fade" id="addItemModal" tabindex="-1">
                <div class="modal-dialog">
                  <form method="post" class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title">Add New Item</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <div class="mb-3">
                        <label class="form-label">Item Name</label>
                        <input type="text" name="item_name" class="form-control" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="item_description" class="form-control"></textarea>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                      <button type="submit" name="add_item" class="btn btn-primary">Save</button>
                    </div>
                  </form>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function () {
    function formatItems (state) {
        if (!state.id) { return state.text; }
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
