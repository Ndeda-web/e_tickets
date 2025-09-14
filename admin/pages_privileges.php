<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

$user = null;
$assigned_privileges = [];
$all_privileges = [];
$success = '';
$err = '';

// Get all admins and clients for potential internal use (e.g., future AJAX, not for datalist anymore)
$users = [];
$admins_res = $mysqli->query("SELECT admin_id AS id, name, email, 'admin' AS user_type FROM ib_admin");
while ($row = $admins_res->fetch_assoc()) {
    $users[] = $row;
}
$clients_res = $mysqli->query("SELECT client_id AS id, name, email, 'client' AS user_type FROM ib_clients");
while ($row = $clients_res->fetch_assoc()) {
    $users[] = $row;
}

// Handle search
if (isset($_GET['search'])) {
    $search = '%' . $_GET['search'] . '%';

    // Try admin
    $stmt = $mysqli->prepare("SELECT admin_id AS id, name, email, 'admin' AS user_type, profile_pic FROM ib_admin WHERE name LIKE ? OR email LIKE ?");
    $stmt->bind_param('ss', $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    // Try client if not found
    if (!$user) {
        $stmt = $mysqli->prepare("SELECT client_id AS id, name, email, 'client' AS user_type, profile_pic FROM ib_clients WHERE name LIKE ? OR email LIKE ?");
        $stmt->bind_param('ss', $search, $search);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
    }

    // Load assigned privileges
    if ($user) {
        $assigned_privileges = [];

        if ($user['user_type'] === 'admin') {
            $stmt = $mysqli->prepare("SELECT privilege_id FROM admin_privileges WHERE admin_id = ?");
            $stmt->bind_param('i', $user['id']);
        } else {
            $stmt = $mysqli->prepare("SELECT privilege_id FROM user_privileges WHERE user_id = ?");
            $stmt->bind_param('i', $user['id']);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $assigned_privileges[] = $row['privilege_id'];
        }
        $stmt->close();
    }
}

// Handle privilege assignment
if (isset($_POST['assign_privileges'])) {
    $user_id = intval($_POST['user_id']);
    $user_type = $_POST['user_type'];
    $privileges = $_POST['privileges'] ?? [];

    if ($user_type === 'admin') {
        $mysqli->query("DELETE FROM admin_privileges WHERE admin_id = $user_id");
        $stmt = $mysqli->prepare("INSERT INTO admin_privileges (admin_id, privilege_id) VALUES (?, ?)");
    } else {
        $mysqli->query("DELETE FROM user_privileges WHERE user_id = $user_id");
        $stmt = $mysqli->prepare("INSERT INTO user_privileges (user_id, privilege_id) VALUES (?, ?)");
    }

    foreach ($privileges as $pid) {
        $pid = intval($pid);
        $stmt->bind_param('ii', $user_id, $pid);
        $stmt->execute();
    }
    $stmt->close();
    $success = "Privileges updated successfully.";
}

// Handle new privilege registration
if (isset($_POST['register_privilege'])) {
    $priv_name = trim($_POST['priv_name']);
    $priv_code = trim($_POST['priv_code']);
    $parent_code = trim($_POST['parent_code']) ?: null;
    $is_menu = isset($_POST['is_menu']) ? 1 : 0;
    $menu_order = is_numeric($_POST['menu_order']) ? intval($_POST['menu_order']) : 0;

    $stmt = $mysqli->prepare("SELECT id FROM privileges WHERE code = ?");
    $stmt->bind_param('s', $priv_code);
    $stmt->execute();
    $exists = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    if ($exists) {
        $err = "Privilege code already exists.";
    } else {
        $stmt = $mysqli->prepare("INSERT INTO privileges (name, code, parent_code, is_menu, menu_order) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssii', $priv_name, $priv_code, $parent_code, $is_menu, $menu_order);
        if ($stmt->execute()) {
            $success = "Privilege registered successfully.";
        } else {
            $err = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Load all privileges
$res = $mysqli->query("SELECT * FROM privileges ORDER BY name ASC");
while ($row = $res->fetch_assoc()) {
    $all_privileges[] = $row;
}
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr" data-theme="theme-default">
<?php include('components/head.php'); ?>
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
              <!-- Tabs -->
              <ul class="nav nav-tabs mb-4" id="privilegeTabs" role="tablist">
                <li class="nav-item"><button class="nav-link active" id="manage-tab" data-bs-toggle="tab" data-bs-target="#manage" type="button">Manage Privileges</button></li>
                <li class="nav-item"><button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button">Register New Privilege</button></li>
              </ul>

              <div class="tab-content" id="privilegeTabsContent">
                <!-- Manage -->
                <div class="tab-pane fade show active" id="manage" role="tabpanel">
                  <div class="card mb-4">
                    <div class="card-header"><h5 class="mb-0">Search User</h5></div>
                    <div class="card-body">
                      <form method="GET" class="row g-3">
                        <div class="col-md-10">
                          <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control" name="search" id="search" placeholder="Enter Name or Email" required>
                            <label for="search">Search by Name or Email</label>
                          </div>
                        </div>
                        <div class="col-md-2">
                          <button type="submit" class="btn btn-primary w-100">Search</button>
                        </div>
                      </form>
                    </div>
                  </div>

                  <?php if ($user): ?>
                  <div class="card mb-4">
                    <div class="card-header">
                      <h5 class="mb-0">Manage Privileges for <?= htmlspecialchars($user['name']) ?> (<?= $user['user_type'] ?>)</h5>
                    </div>
                    <div class="card-body">
                      <div class="d-flex align-items-center mb-4">
                        <img src="<?= htmlspecialchars($user['profile_pic']) ?>" class="rounded-circle me-3" alt="Profile" style="width: 60px; height: 60px; object-fit: cover;">
                        <div>
                          <h6 class="mb-0"><?= htmlspecialchars($user['name']) ?></h6>
                          <small><?= htmlspecialchars($user['email']) ?></small>
                        </div>
                      </div>
                      <form method="POST">
                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                        <input type="hidden" name="user_type" value="<?= $user['user_type'] ?>">
                        <table class="table table-bordered">
                          <thead><tr><th>#</th><th>Privilege</th><th>Assign</th></tr></thead>
                          <tbody>
                          <?php $count = 1; foreach ($all_privileges as $priv): ?>
                            <tr>
                              <td><?= $count++ ?></td>
                              <td><?= htmlspecialchars($priv['name']) ?></td>
                              <td>
                                <div class="form-check form-switch">
                                  <input class="form-check-input" type="checkbox"
                                         name="privileges[]"
                                         value="<?= $priv['id'] ?>"
                                         id="switch_<?= $priv['id'] ?>"
                                         <?= in_array($priv['id'], $assigned_privileges) ? 'checked' : '' ?>>
                                  <label class="form-check-label" for="switch_<?= $priv['id'] ?>"></label>
                                </div>
                              </td>
                            </tr>
                          <?php endforeach; ?>
                          </tbody>
                        </table>
                        <button type="submit" name="assign_privileges" class="btn btn-success mt-3">Update Privileges</button>
                      </form>
                    </div>
                  </div>
                  <?php elseif (isset($_GET['search'])): ?>
                    <div class="alert alert-warning mt-4">No user found with that name or email.</div>
                  <?php endif; ?>
                </div>

                <!-- Register -->
                <div class="tab-pane fade" id="register" role="tabpanel">
                  <div class="card">
                    <div class="card-header"><h5 class="mb-0">Register New Privilege</h5></div>
                    <div class="card-body">
                      <form method="POST">
                        <div class="row g-3">
                          <div class="col-md-6">
                            <div class="form-floating form-floating-outline"><input type="text" name="priv_name" class="form-control" required><label>Privilege Name</label></div>
                          </div>
                          <div class="col-md-6">
                            <div class="form-floating form-floating-outline"><input type="text" name="priv_code" class="form-control" required><label>Privilege Code</label></div>
                          </div>
                          <div class="col-md-6">
                            <div class="form-floating form-floating-outline"><input type="text" name="parent_code" class="form-control"><label>Parent Code (optional)</label></div>
                          </div>
                          <div class="col-md-3">
                            <div class="form-check form-switch mt-4"><input class="form-check-input" type="checkbox" name="is_menu" id="is_menu"><label class="form-check-label" for="is_menu">Is Menu?</label></div>
                          </div>
                          <div class="col-md-3">
                            <div class="form-floating form-floating-outline"><input type="number" name="menu_order" class="form-control"><label>Menu Order</label></div>
                          </div>
                        </div>
                        <button type="submit" name="register_privilege" class="btn btn-primary mt-4">Create Privilege</button>
                      </form>
                    </div>
                  </div>
                </div>
              </div><!-- tab content -->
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
<?php if ($success): ?>
<script>Swal.fire({ icon: 'success', title: 'Success', text: '<?= $success ?>' });</script>
<?php elseif ($err): ?>
<script>Swal.fire({ icon: 'error', title: 'Error', text: '<?= $err ?>' });</script>
<?php endif; ?>
</body>
</html>
