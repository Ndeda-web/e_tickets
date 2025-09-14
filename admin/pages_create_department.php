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

if (isset($_POST['load_department'])) {
  $search_name = strtolower(trim($_POST['search_name']));
  $stmt = $mysqli->prepare("SELECT name, description, head FROM departments WHERE LOWER(name) = ?");
  $stmt->bind_param("s", $search_name);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result && $result->num_rows > 0) {
    $update_data = $result->fetch_assoc();
    $update_mode = true;
  } else {
    $err = "No department found with the given name.";
  }
}

if (isset($_POST['create_department'])) {
  $name = trim($_POST['name']);
  $name_lower = strtolower($name);
  $description = $_POST['description'];
  $head = $_POST['head'];

  $check_query = "SELECT * FROM departments WHERE LOWER(name) = ?";
  $check_stmt = $mysqli->prepare($check_query);
  $check_stmt->bind_param('s', $name_lower);
  $check_stmt->execute();
  $check_result = $check_stmt->get_result();

  if ($check_result->num_rows > 0) {
    $err = "A department with this name already exists.";
  } else {
    $query = "INSERT INTO departments (name, description, head) VALUES (?, ?, ?)";
    $stmt = $mysqli->prepare($query);
    if ($stmt) {
      $stmt->bind_param('sss', $name, $description, $head);
      if ($stmt->execute()) {
        $success = "Department created successfully.";
      } else {
        if ($mysqli->errno == 1062) {
          $err = "A department with this name already exists.";
        } else {
          $err = "Database error: " . $mysqli->error;
        }
      }
      $stmt->close();
    } else {
      $err = "Database error: " . $mysqli->error;
    }
  }
}

if (isset($_POST['update_department'])) {
  $name = trim($_POST['name']);
  $description = $_POST['description'];
  $head = $_POST['head'];

  $stmt = $mysqli->prepare("UPDATE departments SET description = ?, head = ? WHERE name = ?");
  $stmt->bind_param('sss', $description, $head, $name);
  $stmt->execute();

  if ($stmt->affected_rows >= 0) {
    $success = "Department updated successfully.";
  } else {
    $err = "Failed to update department.";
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
              <h5 class="mb-0">Add / Update Department</h5>
            </div>
            <div class="card-body">
              <form id="departmentForm" method="POST">
                <div class="row g-4">
                  <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                      <input class="form-control" type="text" name="name" value="<?= $update_data['name'] ?? '' ?>" required />
                      <label>Department Name</label>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                      <input class="form-control" type="text" name="head" value="<?= $update_data['head'] ?? '' ?>" />
                      <label>Department Head</label>
                    </div>
                  </div>

                  <div class="col-12">
                    <div class="form-floating form-floating-outline">
                      <textarea class="form-control" name="description" rows="3"><?= $update_data['description'] ?? '' ?></textarea>
                      <label>Description</label>
                    </div>
                  </div>
                </div>

                <div class="mt-4 d-flex flex-wrap gap-2 align-items-center">
                  <button type="submit" name="create_department" class="btn btn-primary">Add Department</button>
                  <input type="text" name="search_name" placeholder="Search by Department Name" class="form-control w-auto" />
                  <button type="submit" name="load_department" class="btn btn-secondary">Load for Update</button>
                  <?php if ($update_mode): ?>
                    <button type="submit" name="update_department" class="btn btn-success">Update Department</button>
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
    const form = document.getElementById('departmentForm');
    const loadBtn = document.querySelector('button[name="load_department"]');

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
