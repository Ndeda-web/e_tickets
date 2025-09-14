<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Nairobi');
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

// ================== AJAX: Search Item Categories ==================
if (isset($_GET['search_items'])) {
    header('Content-Type: application/json');
    $term = $_GET['q'] ?? '';

    if (!empty($term)) {
        $stmt = $mysqli->prepare("SELECT id, name FROM items WHERE name LIKE CONCAT('%', ?, '%') ORDER BY name ASC LIMIT 10");
        $stmt->bind_param("s", $term);
        $stmt->execute();
        $result = $stmt->get_result();

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = ['id' => $row['id'], 'text' => $row['name']];
        }
        echo json_encode($items);
    } else {
        echo json_encode([]);
    }
    exit;
}

// ================== Fetch Departments ==================
$departments = [];
$dept_query = $mysqli->query("SELECT id, name FROM departments ORDER BY name ASC");
if ($dept_query) {
    while ($row = $dept_query->fetch_assoc()) {
        $departments[] = $row;
    }
}

// ================== Fetch Branches ==================
$branches = [];
$branch_query = $mysqli->query("SELECT id, branch_name FROM hospital_branches ORDER BY branch_name ASC");
if ($branch_query) {
    while ($row = $branch_query->fetch_assoc()) {
        $branches[] = $row;
    }
}

// ================== Fetch Suppliers ==================
$suppliers = [];
$supplier_query = $mysqli->query("SELECT id, name, contact FROM suppliers ORDER BY name ASC");
if ($supplier_query) {
    while ($row = $supplier_query->fetch_assoc()) {
        $suppliers[] = $row;
    }
}

// ================== Handle Asset Registration ==================
if (isset($_POST['submit_asset'])) {
    $item_category        = $_POST['item_category'] ?? '';
    $item_description     = $_POST['item_description'] ?? '';
    $serial_number        = strtoupper(trim($_POST['serial_number'] ?? ''));
    $purchase_date        = $_POST['purchase_date'] ?? '';
    $vendor               = $_POST['vendor'] ?? ''; // supplier id
    $assigned_user        = $_POST['assigned_user'] ?? '';
    $department           = $_POST['department'] ?? '';
    $branch_id            = $_POST['branch'] ?? '';
    $warranty_maintenance = $_POST['warranty_maintenance'] ?? '';
    $license_info         = $_POST['license_info'] ?? '';
    $created_by           = $_SESSION['name'] ?? 'Unknown';
    $created_at           = date('Y-m-d H:i:s');
    $warranty_months      = $_POST['warranty_months'] ?? 0;
    $warranty_expiry      = date('Y-m-d', strtotime("+$warranty_months months"));
    $status               = $_POST['status'] ?? 'New';
    $can_be_borrowed      = $_POST['can_be_borrowed'] ?? 'No';

    // ✅ Check duplicate serial number
    $check = $mysqli->prepare("SELECT COUNT(*) FROM ict_assets WHERE serial_number = ?");
    $check->bind_param("s", $serial_number);
    $check->execute();
    $check->bind_result($count);
    $check->fetch();
    $check->close();

    if ($count > 0) {
        $err = "Asset with serial number '$serial_number' already exists.";
    } else {
        // File upload
        $attachment_path = '';
        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            $filename = time() . '_' . basename($_FILES['attachment']['name']);
            $target_file = $upload_dir . $filename;
            if (move_uploaded_file($_FILES['attachment']['tmp_name'], $target_file)) {
                $attachment_path = $target_file;
            }
        }

        $query = "INSERT INTO ict_assets 
            (item_category, item_description, serial_number, purchase_date, vendor, assigned_user, department, branch, warranty_maintenance, license_info, created_by, created_at, warranty_months, warranty_expiry, attachment_path, status, can_be_borrowed)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $mysqli->prepare($query);
        $stmt->bind_param(
            'ssssssssssssissss',
            $item_category,
            $item_description,
            $serial_number,
            $purchase_date,
            $vendor, // supplier id stored
            $assigned_user,
            $department,
            $branch_id,
            $warranty_maintenance,
            $license_info,
            $created_by,
            $created_at,
            $warranty_months,
            $warranty_expiry,
            $attachment_path,
            $status,
            $can_be_borrowed
        );

        if ($stmt->execute()) {
            $success = "Asset registered successfully.";
        } else {
            $err = "Registration failed: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="en">
<?php include 'components/head.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<body>
<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">
    <aside id="layout-menu" class="layout-menu menu-vertical bg-menu-theme">
      <?php include 'components/app_brand.php'; ?>
      <div class="menu-inner-shadow"></div>
      <?php include 'components/side_bar.php'; ?>
    </aside>

    <div class="layout-page">
      <?php include 'components/nav_bar.php'; ?>
      <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
          <div class="row">
            <div class="col-xl-12">
              <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Register New Asset</h5></div>
                <div class="card-body">
                  <?php if (isset($success) || isset($err)): ?>
                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                    <script>
                      document.addEventListener("DOMContentLoaded", function () {
                        Swal.fire({
                          icon: "<?php echo isset($success) ? 'success' : 'error'; ?>",
                          title: "<?php echo isset($success) ? 'Success' : 'Error'; ?>",
                          text: "<?php echo isset($success) ? $success : $err; ?>",
                          showConfirmButton: false,
                          timer: 2000,
                          timerProgressBar: true
                        });
                      });
                    </script>
                  <?php endif; ?>

                  <form method="post" enctype="multipart/form-data">
                    <div class="row">
                      <!-- Item Category -->
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Item Category</label>
                        <select name="item_category" id="item_category" class="form-select" style="width:100%" required></select>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Item Description</label>
                        <input type="text" name="item_description" class="form-control" required>
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Serial Number</label>
                        <input type="text" name="serial_number" class="form-control" style="text-transform:uppercase;" required>
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Purchase Date</label>
                        <input type="date" name="purchase_date" class="form-control" required>
                      </div>

                      <!-- Vendor -->
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Vendor</label>
                        <select name="vendor" class="form-select" required>
                          <option value="">-- Select Vendor --</option>
                          <?php foreach ($suppliers as $supplier): ?>
                            <option value="<?php echo $supplier['id']; ?>">
                              <?php echo htmlspecialchars($supplier['name']); ?><?php if(!empty($supplier['contact'])) echo " (" . htmlspecialchars($supplier['contact']) . ")"; ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Assigned User</label>
                        <input type="text" name="assigned_user" class="form-control">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Department</label>
                        <select name="department" class="form-select" required>
                          <option value="">-- Select Department --</option>
                          <?php foreach ($departments as $dept): ?>
                            <option value="<?php echo $dept['id']; ?>"><?php echo htmlspecialchars($dept['name']); ?></option>
                          <?php endforeach; ?>
                        </select>
                      </div>
                      <!-- Branch Dropdown -->
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Branch</label>
                        <select name="branch" class="form-select" required>
                          <option value="">-- Select Branch --</option>
                          <?php foreach ($branches as $branch): ?>
                            <option value="<?php echo $branch['id']; ?>"><?php echo htmlspecialchars($branch['branch_name']); ?></option>
                          <?php endforeach; ?>
                        </select>
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Warranty Months</label>
                        <input type="number" name="warranty_months" class="form-control">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">License Info</label>
                        <input type="text" name="license_info" class="form-control">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Warranty Attachment</label>
                        <input type="file" name="attachment" class="form-control">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Warranty / Maintenance</label>
                        <input type="text" name="warranty_maintenance" class="form-control">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                          <option value="">-- Select Status --</option>
                          <option value="New">New</option>
                          <option value="Good">Good</option>
                          <option value="With Minor Issues">With Minor Issues</option>
                          <option value="Refurbished">Refurbished</option>
                        </select>
                      </div>
                      <!-- Can be Borrowed -->
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Can be Borrowed</label>
                        <select name="can_be_borrowed" class="form-select" required>
                          <option value="No">No</option>
                          <option value="Yes">Yes</option>
                        </select>
                      </div>
                    </div>
                    <div class="d-flex justify-content-end">
                      <button type="submit" name="submit_asset" class="btn btn-success px-4">Register Asset</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="content-backdrop fade"></div>
      </div>
    </div>
    <div class="layout-overlay layout-menu-toggle"></div>
  </div>
</div>

<?php include 'components/script.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
// Keep Select2 only for item_category
$(document).ready(function() {
    $('#item_category').select2({
        placeholder: '-- Search Item Category --',
        ajax: {
            url: '?search_items=1',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { q: params.term };
            },
            processResults: function (data) {
                return { results: data };
            },
            cache: true
        }
    });
});
</script>
</body>
</html>
