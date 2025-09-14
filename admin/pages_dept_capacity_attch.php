<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

$success = $err = "";
$selected_dept_id = intval($_POST['department_id'] ?? 0);
$capacity_value = "";
$allow_over_admission_value = 0;
$over_admission_capacity_value = 0;

// Load existing capacity for the selected department
if ($selected_dept_id > 0) {
    $stmt = $mysqli->prepare("SELECT capacity, allow_over_admission, over_admission_capacity FROM department_capacity WHERE department_id = ?");
    $stmt->bind_param("i", $selected_dept_id);
    $stmt->execute();
    $stmt->bind_result($capacity_result, $allow_over_admission_result, $over_admission_capacity_result);
    if ($stmt->fetch()) {
        $capacity_value = $capacity_result;
        $allow_over_admission_value = $allow_over_admission_result;
        $over_admission_capacity_value = $over_admission_capacity_result;
    }
    $stmt->close();
}

// Handle form submission
if (isset($_POST['save_capacity'])) {
    $dept_id = intval($_POST['department_id']);
    $capacity = intval($_POST['capacity']);
    $allow_over_admission = isset($_POST['allow_over_admission']) ? 1 : 0;
    $over_admission_capacity = isset($_POST['over_admission_capacity']) ? intval($_POST['over_admission_capacity']) : 0;

    if ($dept_id <= 0 || $capacity <= 0) {
        $err = "Please select a department and enter a valid capacity.";
    } elseif ($allow_over_admission && $over_admission_capacity < 0) {
        $err = "Over-admission capacity cannot be negative.";
    } else {
        $stmt = $mysqli->prepare("SELECT id FROM department_capacity WHERE department_id = ?");
        $stmt->bind_param("i", $dept_id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $update = $mysqli->prepare("UPDATE department_capacity 
                SET capacity = ?, allow_over_admission = ?, over_admission_capacity = ?, updated_at = NOW() 
                WHERE department_id = ?");
            $update->bind_param("iiii", $capacity, $allow_over_admission, $over_admission_capacity, $dept_id);
            $update->execute();
            $success = "Department capacity and over-admission settings updated successfully.";
        } else {
            $insert = $mysqli->prepare("INSERT INTO department_capacity 
                (department_id, capacity, allow_over_admission, over_admission_capacity) 
                VALUES (?, ?, ?, ?)");
            $insert->bind_param("iiii", $dept_id, $capacity, $allow_over_admission, $over_admission_capacity);
            $insert->execute();
            $success = "Department capacity and over-admission settings added successfully.";
        }
        $stmt->close();
    }
}
?>

<!doctype html>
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
              <h5 class="mb-0">Manage Department Capacity & Over-Admission</h5>
            </div>
            <div class="card-body">

              <?php if ($success): ?>
                <script>
                  Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: '<?= addslashes($success) ?>',
                    timer: 3000,
                    showConfirmButton: false
                  });
                </script>
              <?php elseif ($err): ?>
                <script>
                  Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: '<?= addslashes($err) ?>',
                    timer: 3000,
                    showConfirmButton: false
                  });
                </script>
              <?php endif; ?>

              <form method="POST">
                <div class="row g-3 align-items-end">

                  <!-- Department -->
                  <div class="col-md-6">
                    <label class="form-label">Department</label>
                    <select class="form-control" name="department_id" onchange="this.form.submit()" required>
                      <option value="" disabled <?= $selected_dept_id === 0 ? 'selected' : '' ?>>Select department</option>
                      <?php
                        $departments = $mysqli->query("SELECT id, name FROM departments ORDER BY name ASC");
                        while ($dept = $departments->fetch_assoc()):
                      ?>
                        <option value="<?= $dept['id'] ?>" <?= ($dept['id'] == $selected_dept_id) ? 'selected' : '' ?>>
                          <?= htmlspecialchars($dept['name']) ?>
                        </option>
                      <?php endwhile; ?>
                    </select>
                  </div>

                  <!-- Capacity -->
                  <div class="col-md-3">
                    <label class="form-label">Capacity</label>
                    <input type="number" class="form-control" name="capacity" value="<?= htmlspecialchars($capacity_value) ?>" min="1" required>
                  </div>

                  <!-- Allow Over-Admission -->
                  <div class="col-md-3">
                    <div class="form-check mt-4">
                      <input class="form-check-input" type="checkbox" name="allow_over_admission" id="allow_over_admission"
                             <?= $allow_over_admission_value ? 'checked' : '' ?> onchange="toggleOverAdmissionInput(this)">
                      <label class="form-check-label" for="allow_over_admission">Allow Over-Admission</label>
                    </div>
                  </div>

                  <!-- Over-Admission Capacity -->
                  <div class="col-md-3" id="over_admission_capacity_container" style="<?= $allow_over_admission_value ? '' : 'display:none;' ?>">
                    <label class="form-label">Over-Admission Capacity</label>
                    <input type="number" class="form-control" name="over_admission_capacity" min="0"
                           value="<?= htmlspecialchars($over_admission_capacity_value) ?>">
                    <small class="text-muted">Optional. Extra capacity if over-admission is allowed.</small>
                  </div>

                  <!-- Submit -->
                  <div class="col-md-2">
                    <button type="submit" name="save_capacity" class="btn btn-primary w-100">
                      <?= $capacity_value !== "" ? 'Update' : 'Save' ?>
                    </button>
                  </div>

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

<script>
function toggleOverAdmissionInput(checkbox) {
  document.getElementById('over_admission_capacity_container').style.display = checkbox.checked ? 'block' : 'none';
}
</script>

</body>
</html>
