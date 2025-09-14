<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

$admin_id = $_SESSION['admin_id'];
$role = $_SESSION['role'];

if ($role !== 'Senior Director Nurse') {
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Access Denied</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <script>
    Swal.fire({
      icon: 'error',
      title: 'Access Denied',
      text: 'You do not have permission to view this page.',
      confirmButtonColor: '#d33'
    }).then(() => {
      window.location.href = 'pages_dashboard.php';
    });
  </script>
</body>
</html>
<?php
    exit();
}

$update_mode = false;
$update_data = [];

if (isset($_POST['load_surgeon'])) {
  $search_number = trim($_POST['search_number']);
  $stmt = $mysqli->prepare("SELECT name, email, number, role FROM surgeons WHERE number = ?");
  $stmt->bind_param("s", $search_number);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result && $result->num_rows > 0) {
    $update_data = $result->fetch_assoc();
    $update_mode = true;
  } else {
    $err = "No surgeon found with the given phone number.";
  }
}

if (isset($_POST['create_surgeon'])) {
  $name   = $_POST['name'];
  $email  = $_POST['email'];
  $number = $_POST['number'];
  $role   = $_POST['role'];

  $check_query = "SELECT * FROM surgeons WHERE email = ? OR number = ?";
  $check_stmt = $mysqli->prepare($check_query);
  $check_stmt->bind_param('ss', $email, $number);
  $check_stmt->execute();
  $check_result = $check_stmt->get_result();

  if ($check_result->num_rows > 0) {
    $err = "A surgeon with this email or phone number already exists.";
  } else {
    $query = "INSERT INTO surgeons (name, email, number, role) VALUES (?, ?, ?, ?)";
    $stmt = $mysqli->prepare($query);
    if ($stmt) {
      $stmt->bind_param('ssss', $name, $email, $number, $role);
      $stmt->execute();

      if ($stmt->affected_rows > 0) {
        $success = "Surgeon account created successfully.";
      } else {
        $err = "Failed to create surgeon account.";
      }
      $stmt->close();
    } else {
      $err = "Database error: " . $mysqli->error;
    }
  }
}

if (isset($_POST['update_surgeon'])) {
  $name   = $_POST['name'];
  $email  = $_POST['email'];
  $number = $_POST['number'];
  $role   = $_POST['role'];

  $stmt = $mysqli->prepare("UPDATE surgeons SET email = ?, number = ?, role = ? WHERE name = ?");
  $stmt->bind_param('ssss', $email, $number, $role, $name);
  $stmt->execute();

  if ($stmt->affected_rows >= 0) {
    $success = "Surgeon updated successfully.";
  } else {
    $err = "Failed to update surgeon.";
  }
}
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact">
<?php include("components/head.php"); ?>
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
            <div class="card-header">
              <h5 class="mb-0">Add / Update Surgeon/Consultant Account</h5>
            </div>
            <div class="card-body">
              <form id="surgeonForm" method="POST">
                <div class="row g-4">
                  <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                      <input class="form-control" type="text" name="name" value="<?= $update_data['name'] ?? '' ?>" required />
                      <label>Name</label>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                      <input class="form-control" type="email" name="email" value="<?= $update_data['email'] ?? '' ?>" required />
                      <label>Email</label>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                      <input class="form-control" type="text" name="number" value="<?= $update_data['number'] ?? '' ?>" required />
                      <label>Phone Number</label>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                      <select class="form-control" name="role" required>
                        <option value="" disabled <?= empty($update_data['role']) ? 'selected' : '' ?>>Select Role</option>
                        <option value="Senior Surgeon" <?= ($update_data['role'] ?? '') === 'Senior Surgeon' ? 'selected' : '' ?>>Senior Surgeon</option>
                        <option value="Associate Surgeon" <?= ($update_data['role'] ?? '') === 'Associate Surgeon' ? 'selected' : '' ?>>Associate Surgeon</option>
                        <option value="Resident Surgeon" <?= ($update_data['role'] ?? '') === 'Resident Surgeon' ? 'selected' : '' ?>>Resident Surgeon</option>
                        <option value="Consultant" <?= ($update_data['role'] ?? '') === 'Consultant' ? 'selected' : '' ?>>Consultant</option>
                      </select>
                      <label>Role</label>
                    </div>
                  </div>
                </div>

                <div class="mt-4 d-flex flex-wrap gap-2 align-items-center">
                  <button type="submit" name="create_surgeon" class="btn btn-primary">Add Surgeon</button>
                  <input type="text" name="search_number" placeholder="Search by Phone Number" class="form-control w-auto" />
                  <button type="submit" name="load_surgeon" class="btn btn-secondary">Load for Update</button>
                  <?php if ($update_mode): ?>
                    <button type="submit" name="update_surgeon" class="btn btn-success">Update Surgeon</button>
                  <?php endif; ?>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <div class="content-backdrop fade"></div>
    </div>
  </div>
</div>
<div class="layout-overlay layout-menu-toggle"></div>

<?php include 'components/script.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($success)): ?>
  <script>
    Swal.fire({ icon: 'success', title: 'Success', text: '<?= $success ?>', confirmButtonColor: '#3085d6' });
  </script>
<?php elseif (isset($err)): ?>
  <script>
    Swal.fire({ icon: 'error', title: 'Error', text: '<?= $err ?>', confirmButtonColor: '#d33' });
  </script>
<?php endif; ?>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('surgeonForm');
    const loadBtn = document.querySelector('button[name="load_surgeon"]');

    loadBtn.addEventListener('click', () => {
      form.querySelectorAll('[required]').forEach(input => {
        input.dataset.required = 'true';
        input.removeAttribute('required');
      });
    });

    form.addEventListener('submit', () => {
      form.querySelectorAll('[data-required]').forEach(input => {
        input.setAttribute('required', '');
        input.removeAttribute('data-required');
      });
    });
  });
</script>
</body>
</html>
