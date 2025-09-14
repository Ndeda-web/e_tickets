<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

$success = $err = "";
$selected_clinic = intval($_POST['department_id'] ?? 0);

// Handle Detach/Remove Clinic Assignments
if (isset($_POST['detach_clinic'])) {
    $detach_data = $_POST['detach'] ?? [];

    foreach ($detach_data as $client_id => $clinic_ids) {
        foreach ($clinic_ids as $clinic_id) {
            $client_id = intval($client_id);
            $clinic_id = intval($clinic_id);
            $mysqli->query("DELETE FROM clinic_staff_assignment WHERE client_id = $client_id AND department_id = $clinic_id");
        }
    }

    $success = "Selected staff-clinic assignments have been removed.";
}

// Handle Attach/Assign Staff
if (isset($_POST['assign_staff'])) {
    $clinic_id = intval($_POST['department_id']);
    $assigned_staff = $_POST['staff_ids'] ?? [];

    if ($clinic_id <= 0 || empty($assigned_staff)) {
        $err = "Please select a clinic and at least one staff member.";
    } else {
        $check_stmt = $mysqli->prepare("SELECT COUNT(*) FROM clinic_staff_assignment WHERE department_id = ? AND client_id = ?");
        $insert_stmt = $mysqli->prepare("INSERT INTO clinic_staff_assignment (department_id, client_id) VALUES (?, ?)");

        foreach ($assigned_staff as $staff_id) {
            $staff_id = intval($staff_id);
            $check_stmt->bind_param("ii", $clinic_id, $staff_id);
            $check_stmt->execute();
            $check_stmt->bind_result($count);
            $check_stmt->fetch();
            $check_stmt->free_result();

            if ($count == 0) {
                $insert_stmt->bind_param("ii", $clinic_id, $staff_id);
                $insert_stmt->execute();
            }
        }

        $check_stmt->close();
        $insert_stmt->close();

        $success = "Staff successfully attached to the selected clinic.";
    }
}

// Load assigned staff for selected clinic
$assigned_staff_ids = [];
if ($selected_clinic > 0) {
    $result = $mysqli->query("SELECT client_id FROM clinic_staff_assignment WHERE department_id = $selected_clinic");
    while ($row = $result->fetch_assoc()) {
        $assigned_staff_ids[] = $row['client_id'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include("components/head.php"); ?>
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
          <div class="card">
            <div class="card-header">
              <h5>Assign or Detach Staff to Clinics</h5>
            </div>
            <div class="card-body">
              <?php if ($success): ?>
                <script>
                  Swal.fire({ icon: 'success', title: 'Success', text: '<?= addslashes($success) ?>', timer: 3000, showConfirmButton: false });
                </script>
              <?php elseif ($err): ?>
                <script>
                  Swal.fire({ icon: 'error', title: 'Error', text: '<?= addslashes($err) ?>', timer: 3000, showConfirmButton: false });
                </script>
              <?php endif; ?>

              <form method="POST" id="assignmentForm">
                <!-- Clinic Selection -->
                <div class="mb-3">
                  <label for="department_id" class="form-label">Select Clinic</label>
                  <select name="department_id" id="department_id" class="form-control" onchange="this.form.submit()" required>
                    <option value="">-- Select Clinic --</option>
                    <?php
                    $departments = $mysqli->query("
                      SELECT d.id, d.name 
                      FROM departments d
                      INNER JOIN clinic_capacity cc ON cc.department_id = d.id
                      ORDER BY d.name ASC
                    ");
                    while ($dept = $departments->fetch_assoc()):
                    ?>
                      <option value="<?= $dept['id'] ?>" <?= $selected_clinic == $dept['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($dept['name']) ?>
                      </option>
                    <?php endwhile; ?>
                  </select>
                </div>
              </form>

              <?php if ($selected_clinic > 0): ?>
              <!-- Staff Table with Assign & Detach -->
              <form method="POST">
                <input type="hidden" name="department_id" value="<?= $selected_clinic ?>">

                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>Staff Name</th>
                      <th>Assigned Clinics <small>(uncheck to detach)</small></th>
                      <th>Assign to Selected Clinic</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php
                  $staffs = $mysqli->query("
                    SELECT c.client_id, c.name, d.id AS dept_id, d.name AS dept_name
                    FROM ib_clients c
                    LEFT JOIN clinic_staff_assignment a ON c.client_id = a.client_id
                    LEFT JOIN departments d ON a.department_id = d.id
                    WHERE c.acc_type = 'hmis'
                    ORDER BY c.name
                  ");

                  $staff_map = [];
                  while ($row = $staffs->fetch_assoc()) {
                      $cid = $row['client_id'];
                      if (!isset($staff_map[$cid])) {
                          $staff_map[$cid] = ['name' => $row['name'], 'clinics' => []];
                      }
                      if ($row['dept_id']) {
                          $staff_map[$cid]['clinics'][$row['dept_id']] = $row['dept_name'];
                      }
                  }

                  foreach ($staff_map as $cid => $data):
                  ?>
                    <tr>
                      <td><?= htmlspecialchars($data['name']) ?></td>
                      <td>
                        <?php foreach ($data['clinics'] as $dept_id => $dept_name): ?>
                          <label class="me-2">
                            <input type="checkbox" name="detach[<?= $cid ?>][]" value="<?= $dept_id ?>">
                            <?= htmlspecialchars($dept_name) ?>
                          </label><br>
                        <?php endforeach; ?>
                      </td>
                      <td>
                        <input type="checkbox" name="staff_ids[]" value="<?= $cid ?>" <?= in_array($cid, $assigned_staff_ids) ? 'checked' : '' ?>>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                  </tbody>
                </table>

                <div class="d-flex gap-2">
                  <button type="submit" name="assign_staff" class="btn btn-primary">Attach Selected Staff</button>
                  <button type="submit" name="detach_clinic" class="btn btn-danger">Remove Selected Clinics</button>
                </div>
              </form>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.getElementById('assignmentForm')?.addEventListener('submit', function(e) {
  if (!confirm("Proceed with clinic selection?")) {
    e.preventDefault();
  }
});
</script>

<?php include 'components/script.php'; ?>
</body>
</html>
