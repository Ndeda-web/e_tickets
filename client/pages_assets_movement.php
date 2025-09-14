<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Nairobi');
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

// Fetch departments
$departments = [];
$dept_query = $mysqli->query("SELECT id, name FROM departments ORDER BY name ASC");
if ($dept_query) {
    while ($row = $dept_query->fetch_assoc()) {
        $departments[] = $row;
    }
}

// Handle transfer
if (isset($_POST['submit_transfer'])) {
    $asset_id      = (int)($_POST['asset_id'] ?? 0);
    $from_dept     = (int)($_POST['from_department'] ?? 0);
    $to_dept       = (int)($_POST['to_department'] ?? 0);
    $transfer_date = trim($_POST['transfer_date'] ?? '');
    $remarks       = trim($_POST['remarks'] ?? '');
    $transferred_by = $_SESSION['name'] ?? 'Unknown';

    if ($asset_id === 0 || $from_dept === 0 || $to_dept === 0 || empty($transfer_date)) {
        $err = "Please fill all required fields.";
    } elseif ($from_dept === $to_dept) {
        $err = "Source and destination departments cannot be the same.";
    } else {
        $stmt = $mysqli->prepare("INSERT INTO asset_transfers 
            (asset_id, from_department, to_department, transfer_date, remarks, transferred_by)
            VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('iiisss', $asset_id, $from_dept, $to_dept, $transfer_date, $remarks, $transferred_by);

        if ($stmt->execute()) {
            $update = $mysqli->prepare("UPDATE ict_assets SET department = ? WHERE id = ?");
            $update->bind_param('ii', $to_dept, $asset_id);
            $update->execute();
            $update->close();

            $success = "Asset transferred successfully.";
        } else {
            $err = "Transfer failed: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Handle AJAX request for current department
if (isset($_GET['ajax']) && $_GET['ajax'] === 'dept' && isset($_GET['asset_id'])) {
    $asset_id = (int)$_GET['asset_id'];
    $dept_id = 0;
    $dept_name = '';

    if ($asset_id > 0) {
        $stmt = $mysqli->prepare("SELECT department FROM ict_assets WHERE id=?");
        $stmt->bind_param('i', $asset_id);
        $stmt->execute();
        $stmt->bind_result($dept_id);
        $stmt->fetch();
        $stmt->close();

        if ($dept_id > 0) {
            $stmt2 = $mysqli->prepare("SELECT name FROM departments WHERE id=?");
            $stmt2->bind_param('i', $dept_id);
            $stmt2->execute();
            $stmt2->bind_result($dept_name);
            $stmt2->fetch();
            $stmt2->close();
        }
    }

    header('Content-Type: application/json');
    echo json_encode(['id'=>$dept_id, 'name'=>$dept_name]);
    exit;
}
?>
<!doctype html>
<html lang="en">
<?php include 'components/head.php'; ?>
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
            <div class="col-xl">
              <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Transfer Asset Between Departments</h5></div>
                <div class="card-body">

                  <?php if (isset($success) || isset($err)): ?>
                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                    <script>
                      document.addEventListener("DOMContentLoaded", function () {
                        Swal.fire({
                          icon: "<?php echo isset($success) ? 'success' : 'error'; ?>",
                          title: "<?php echo isset($success) ? 'Success' : 'Error'; ?>",
                          text: "<?php echo isset($success) ? $success : $err; ?>",
                          confirmButtonColor: '#3085d6'
                        });
                      });
                    </script>
                  <?php endif; ?>

                  <form id="transferForm" method="post">
                    <input type="hidden" name="submit_transfer" value="1">

                    <div class="row g-3 mb-3">
                      <div class="col-md-6">
                        <label class="form-label">Search Asset (Serial Number)</label>
                        <select name="asset_id" id="asset_id" class="form-select" style="width:100%" required></select>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">Transfer Date</label>
                        <input type="date" name="transfer_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                      </div>
                    </div>

                    <div class="row g-3 mb-3">
                      <div class="col-md-6">
                        <label class="form-label">From Department</label>
                        <div class="input-group">
                          <input type="text" id="from_department_name" class="form-control" readonly>
                          <span id="spinner" class="input-group-text d-none">⏳</span>
                        </div>
                        <input type="hidden" name="from_department" id="from_department">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">To Department</label>
                        <select name="to_department" id="to_department" class="form-select" required>
                          <option value="">-- Select Destination Department --</option>
                          <?php foreach ($departments as $dept): ?>
                            <option value="<?php echo htmlspecialchars($dept['id']); ?>">
                              <?php echo htmlspecialchars($dept['name']); ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                      </div>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Remarks (optional)</label>
                      <textarea name="remarks" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="d-flex justify-content-end">
                      <button type="submit" class="btn btn-primary px-4">Transfer Asset</button>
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
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize select2 for asset search
    $('#asset_id').select2({
        placeholder: '-- Search Asset by Serial Number --',
        ajax: {
            url: 'search_assets.php',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return { q: params.term };
            },
            processResults: function(data) {
                return { results: data };
            },
            cache: true
        },
        minimumInputLength: 2
    });

    // When asset selected → fetch dept only
    $('#asset_id').on('change', function() {
        let assetId = $(this).val();
        let spinner = document.getElementById('spinner');
        let fromDeptInput = document.getElementById('from_department_name');
        let fromDeptHidden = document.getElementById('from_department');
        let toDeptSelect = document.getElementById('to_department');

        if (!assetId) {
            fromDeptInput.value = '';
            fromDeptHidden.value = '';
            Array.from(toDeptSelect.options).forEach(opt => opt.disabled = false);
            toDeptSelect.value = "";
            return;
        }

        spinner.classList.remove('d-none');

        fetch(`?ajax=dept&asset_id=${assetId}`)
            .then(res => res.json())
            .then(data => {
                fromDeptInput.value = data.name;
                fromDeptHidden.value = data.id;
                Array.from(toDeptSelect.options).forEach(opt => {
                    opt.disabled = (opt.value == data.id || opt.value === "");
                });
                toDeptSelect.value = "";
                spinner.classList.add('d-none');
            }).catch(() => { spinner.classList.add('d-none'); });
    });

    // Confirmation before submitting
    document.getElementById('transferForm').addEventListener('submit', function(e){
        e.preventDefault();
        const form = this;
        Swal.fire({
            title: 'Confirm Transfer',
            text: "Are you sure you want to transfer this asset?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, transfer it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
</body>
</html>
