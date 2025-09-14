<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$admin_id = $_SESSION['admin_id'];

// Handle form submission
if (isset($_POST['add_ward_capacity'])) {
  $report_date = $_POST['report_date'];
  $ward = $_POST['ward'];
  $b_capacity = $_POST['b_capacity'];
  $created_at = date("Y-m-d H:i:s");

  $query = "INSERT INTO ward_bed_capacity (report_date, ward, b_capacity, created_at) VALUES (?, ?, ?, ?)";
  $stmt = $mysqli->prepare($query);

  if ($stmt) {
    $stmt->bind_param('ssis', $report_date, $ward, $b_capacity, $created_at);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
      $success = "Ward Bed Capacity Added Successfully.";
    } else {
      $err = "Failed to add data. Please try again.";
    }
    $stmt->close();
  } else {
    $err = "Database error: " . $mysqli->error;
  }
}
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr" data-theme="theme-default">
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
                    <h5 class="mb-0">Add Ward Bed Capacity</h5>
                  </div>
                  <div class="card-body">
                    <form method="POST" role="form">
                      <div class="row g-4">

                        <!-- Report Date (default to today) -->
                        <div class="col-md-6">
                          <div class="form-floating form-floating-outline">
                            <input type="date" class="form-control" name="report_date" value="<?php echo date('Y-m-d'); ?>" required />
                            <label for="report_date">Report Date</label>
                          </div>
                        </div>

                        <!-- Ward input (text) -->
                        <div class="col-md-6">
                          <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control" name="ward" id="ward" required />
                            <label for="ward">Ward Name</label>
                          </div>
                        </div>

                        <!-- Bed Capacity -->
                        <div class="col-md-6">
                          <div class="form-floating form-floating-outline">
                            <input type="number" class="form-control" name="b_capacity" min="0" required />
                            <label for="b_capacity">Bed Capacity</label>
                          </div>
                        </div>
                      </div>

                      <!-- Submit Button -->
                      <div class="mt-4">
                        <button type="submit" name="add_ward_capacity" class="btn btn-primary">Add Ward Capacity</button>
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
    </div>
  </div>

  <div class="layout-overlay layout-menu-toggle"></div>
  <?php include 'components/script.php'; ?>

  <!-- SweetAlert2 CDN -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- SweetAlert2 Alert -->
  <?php if (isset($success)): ?>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
          icon: 'success',
          title: 'Success',
          text: '<?php echo $success; ?>',
          confirmButtonColor: '#3085d6'
        });
      });
    </script>
  <?php elseif (isset($err)): ?>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: '<?php echo $err; ?>',
          confirmButtonColor: '#d33'
        });
      });
    </script>
  <?php endif; ?>
</body>
</html>
