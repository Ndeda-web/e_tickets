<?php
ini_set('display_errors', 1);
include('conf/config.php');
include('conf/checklogin.php');

session_start();
check_login();
$admin_id = $_SESSION['admin_id'];

$success = $err = ""; // Initialize success and error messages

if (isset($_POST['create_acc_type'])) {
  $name = $_POST['name'];
  $description = $_POST['description'];
  $rate = $_POST['rate'];
  $code = $_POST['code'];

  $query = "INSERT INTO ib_acc_types (name, description, rate, code) VALUES (?, ?, ?, ?)";
  $stmt = $mysqli->prepare($query);

  if ($stmt) {
    $stmt->bind_param('ssss', $name, $description, $rate, $code);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
      $success = "Account Category Created Successfully!";
    } else {
      $err = "Failed to create account category. Please try again.";
    }
    $stmt->close();
  } else {
    $err = "Database Error: Unable to prepare statement.";
  }
}
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr"
  data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template-free" data-style="light">

<!-- header -->
<?php include 'components/head.php'; ?>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

        <!-- ✅ SweetAlert2 success/error alerts -->
        <?php if ($success): ?>
          <script>
            document.addEventListener('DOMContentLoaded', function () {
              Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '<?php echo $success; ?>',
                confirmButtonColor: '#3085d6'
              });
            });
          </script>
        <?php elseif ($err): ?>
          <script>
            document.addEventListener('DOMContentLoaded', function () {
              Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: '<?php echo $err; ?>',
                confirmButtonColor: '#d33'
              });
            });
          </script>
        <?php endif; ?>

        <div class="content-wrapper">
          <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
              <div class="col-xl">
                <div class="card mb-6">
                  <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Create Account Categories</h5>
                  </div>
                  <div class="card-body">
                    <form method="post">
                      <div class="form-floating form-floating-outline mb-6">
                        <input type="text" class="form-control" name="name" required id="Accountname" />
                        <label for="Accountname">Account Category Name</label>
                      </div>
                      <div class="form-floating form-floating-outline mb-6">
                        <input type="text" class="form-control" name="rate" required id="rateInput" />
                        <label for="rateInput">Account Category Rates % Per Year</label>
                      </div>
                      <?php
                      $length = 5;
                      $_Number = substr(str_shuffle('0123456789QWERTYUIOPLKJHGFDSAZXCVBNM'), 1, $length);
                      ?>
                      <div class="form-floating form-floating-outline mb-6">
                        <input type="text" class="form-control" readonly name="code" id="codeInput" value="ACC-CAT-<?php echo $_Number; ?>" />
                        <label for="codeInput">Account Category Code</label>
                      </div>
                      <div class="form-floating form-floating-outline mb-6">
                        <textarea id="descriptionInput" class="form-control" name="description" required style="height: 60px"></textarea>
                        <label for="descriptionInput">Account Category Description</label>
                      </div>
                      <button type="submit" name="create_acc_type" class="btn btn-primary">Add Account Type</button>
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
    <div class="layout-overlay layout-menu-toggle"></div>
  </div>

  <!-- script -->
  <?php include 'components/script.php'; ?>
</body>
</html>
