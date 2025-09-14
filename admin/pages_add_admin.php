<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

$admin_id = $_SESSION['admin_id'];
$role = $_SESSION['role']; // role still available for permission checks

$update_mode = false;
$update_data = [];

if (isset($_POST['load_admin'])) {
  $search_number = trim($_POST['search_number']);
  $stmt = $mysqli->prepare("SELECT name, email, number, role FROM ib_admin WHERE number = ?");
  $stmt->bind_param("s", $search_number);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result && $result->num_rows > 0) {
    $update_data = $result->fetch_assoc();
    $update_mode = true;
  } else {
    $err = "No admin found with the given phone number.";
  }
}

if (isset($_POST['create_admin'])) {
  $name     = $_POST['name'];
  $email    = $_POST['email'];
  $number   = $_POST['number'];
  $password = sha1(md5($_POST['password']));
  $role     = $_POST['role'];
  $profile_pic = $_FILES["profile_pic"]["name"];

  $check_query = "SELECT * FROM ib_admin WHERE email = ? OR number = ?";
  $check_stmt = $mysqli->prepare($check_query);
  $check_stmt->bind_param('ss', $email, $number);
  $check_stmt->execute();
  $check_result = $check_stmt->get_result();

  if ($check_result->num_rows > 0) {
    $err = "An admin with this email or phone number already exists.";
  } else {
    $target_dir = "../assets/img/";
    $target_file = $target_dir . basename($profile_pic);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    $uploadOk = 1;

    if ($_FILES["profile_pic"]["size"] > 2000000) {
      $err = "File is too large. Max size is 2MB.";
      $uploadOk = 0;
    }

    if (!in_array($imageFileType, $allowed_types)) {
      $err = "Invalid file type. Only JPG, JPEG, PNG & GIF are allowed.";
      $uploadOk = 0;
    }

    if ($uploadOk == 1) {
      if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
        $query = "INSERT INTO ib_admin (name, email, number, password, role, profile_pic) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $mysqli->prepare($query);
        if ($stmt) {
          $stmt->bind_param('ssssss', $name, $email, $number, $password, $role, $profile_pic);
          $stmt->execute();

          if ($stmt->affected_rows > 0) {
            $success = "Admin account created successfully.";
          } else {
            $err = "Failed to create admin account.";
          }
          $stmt->close();
        } else {
          $err = "Database error: " . $mysqli->error;
        }
      } else {
        $err = "Error uploading profile picture.";
      }
    }
  }
}

if (isset($_POST['update_admin'])) {
  $name   = $_POST['name'];
  $email  = $_POST['email'];
  $number = $_POST['number'];
  $role   = $_POST['role'];

  // Prevent updating Super Admin role
  $currentRoleStmt = $mysqli->prepare("SELECT role FROM ib_admin WHERE name = ?");
  $currentRoleStmt->bind_param('s', $name);
  $currentRoleStmt->execute();
  $currentRoleResult = $currentRoleStmt->get_result()->fetch_assoc();
  $currentRoleStmt->close();

  if ($currentRoleResult['role'] === 'Super Admin') {
    // Only update other fields, not role
    $stmt = $mysqli->prepare("UPDATE ib_admin SET email = ?, number = ? WHERE name = ?");
    $stmt->bind_param('sss', $email, $number, $name);
  } else {
    // Normal update including role
    $stmt = $mysqli->prepare("UPDATE ib_admin SET email = ?, number = ?, role = ? WHERE name = ?");
    $stmt->bind_param('ssss', $email, $number, $role, $name);
  }

  $stmt->execute();

  if ($stmt->affected_rows >= 0) {
    $success = "Admin updated successfully.";
  } else {
    $err = "Failed to update admin.";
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
              <h5 class="mb-0">Add / Update Admin Account</h5>
            </div>
            <div class="card-body">
              <form id="adminForm" method="POST" enctype="multipart/form-data">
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
                      <input class="form-control" type="password" name="password" <?= $update_mode ? 'disabled' : 'required' ?> />
                      <label>Password</label>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                      <select class="form-control" name="role" <?= ($update_data['role'] ?? '') === 'Super Admin' ? 'disabled' : '' ?> required>
                        <option value="" disabled <?= empty($update_data['role']) ? 'selected' : '' ?>>Select Role</option>

                        <!-- New roles -->
                        <option value="Super Admin" <?= ($update_data['role'] ?? '') === 'Super Admin' ? 'selected' : '' ?>>Super Admin</option>
                        <option value="Client" <?= ($update_data['role'] ?? '') === 'Client' ? 'selected' : '' ?>>Client</option>

                        <!-- Existing roles -->
                        <option value="Senior Director Nurse" <?= ($update_data['role'] ?? '') === 'Senior Director Nurse' ? 'selected' : '' ?>>Senior Director Nurse</option>
                        <option value="Deputy Director Nurse" <?= ($update_data['role'] ?? '') === 'Deputy Director Nurse' ? 'selected' : '' ?>>Deputy Director Nurse</option>
                        <option value="Co-opted Nurse" <?= ($update_data['role'] ?? '') === 'Co-opted Nurse' ? 'selected' : '' ?>>Co-opted Nurse</option>
                      </select>
                      <label>Role</label>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                      <input class="form-control" type="file" name="profile_pic" <?= $update_mode ? '' : 'required' ?> />
                      <label>Profile Picture</label>
                    </div>
                  </div>
                </div>

                <div class="mt-4 d-flex flex-wrap gap-2 align-items-center">
                  <button type="submit" name="create_admin" class="btn btn-primary">Add Admin</button>
                  <input type="text" name="search_number" placeholder="Search by Phone Number" class="form-control w-auto" />
                  <button type="submit" name="load_admin" class="btn btn-secondary">Load for Update</button>
                  <?php if ($update_mode): ?>
                    <button type="submit" name="update_admin" class="btn btn-success">Update Admin</button>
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

<!-- SweetAlert for success/error -->
<?php if (isset($success)): ?>
  <script>
    Swal.fire({ icon: 'success', title: 'Success', text: '<?= $success ?>', confirmButtonColor: '#3085d6' });
  </script>
<?php elseif (isset($err)): ?>
  <script>
    Swal.fire({ icon: 'error', title: 'Error', text: '<?= $err ?>', confirmButtonColor: '#d33' });
  </script>
<?php endif; ?>

<!-- Disable required fields on Load button -->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('adminForm');
    const loadBtn = document.querySelector('button[name="load_admin"]');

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
