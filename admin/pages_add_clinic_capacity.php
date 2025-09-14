<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

$success = $err = "";
$selected_dept_id = intval($_POST['department_id'] ?? 0);
$capacity_value = "";
$clinic_days_value = "";
$allow_overbook_value = 0;
$overbook_capacity_value = 0;
$max_age_value = "";

// Load existing capacity and days for the selected clinic
if ($selected_dept_id > 0) {
    $cap_stmt = $mysqli->prepare("SELECT capacity, clinic_days, allow_overbook, overbook_capacity, max_age FROM clinic_capacity WHERE department_id = ?");
    $cap_stmt->bind_param("i", $selected_dept_id);
    $cap_stmt->execute();
    $cap_stmt->bind_result($capacity_result, $clinic_days_result, $allow_overbook_result, $overbook_capacity_result, $max_age_result);
    if ($cap_stmt->fetch()) {
        $capacity_value = $capacity_result;
        $clinic_days_value = $clinic_days_result;
        $allow_overbook_value = $allow_overbook_result;
        $overbook_capacity_value = $overbook_capacity_result;
        $max_age_value = $max_age_result;
    }
    $cap_stmt->close();
}

// Handle form submission
if (isset($_POST['save_capacity'])) {
    $dept_id = intval($_POST['department_id']);
    $capacity = intval($_POST['capacity']);
    $clinic_days = isset($_POST['clinic_days']) ? implode(",", $_POST['clinic_days']) : "";
    $allow_overbook = isset($_POST['allow_overbook']) ? 1 : 0;
    $overbook_capacity = isset($_POST['overbook_capacity']) ? intval($_POST['overbook_capacity']) : 0;
    $max_age = isset($_POST['max_age']) && $_POST['max_age'] !== '' ? intval($_POST['max_age']) : null;

    if ($dept_id <= 0 || $capacity <= 0 || empty($clinic_days)) {
        $err = "Please select a clinic, enter a valid capacity, and choose clinic days.";
    } elseif ($allow_overbook && $overbook_capacity < 0) {
        $err = "Overbook capacity cannot be negative.";
    } else {
        $stmt = $mysqli->prepare("SELECT id FROM clinic_capacity WHERE department_id = ?");
        $stmt->bind_param("i", $dept_id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $update = $mysqli->prepare("UPDATE clinic_capacity 
                SET capacity = ?, clinic_days = ?, allow_overbook = ?, overbook_capacity = ?, max_age = ?, updated_at = NOW() 
                WHERE department_id = ?");
            $update->bind_param("isiiii", $capacity, $clinic_days, $allow_overbook, $overbook_capacity, $max_age, $dept_id);
            $update->execute();
            $success = "Clinic capacity, days, and overbook settings updated successfully.";
        } else {
            $insert = $mysqli->prepare("INSERT INTO clinic_capacity 
                (department_id, capacity, clinic_days, allow_overbook, overbook_capacity, max_age) 
                VALUES (?, ?, ?, ?, ?, ?)");
            $insert->bind_param("iisiii", $dept_id, $capacity, $clinic_days, $allow_overbook, $overbook_capacity, $max_age);
            $insert->execute();
            $success = "Clinic capacity, days, and overbook settings added successfully.";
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
              <h5 class="mb-0">Manage Clinic Booking Capacity, Days, Overbooking & Age Limit</h5>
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
                  <!-- Clinic -->
                  <div class="col-md-6">
                    <label class="form-label">Clinic</label>
                    <select class="form-control" name="department_id" onchange="this.form.submit()" required>
                      <option value="" disabled <?= $selected_dept_id === 0 ? 'selected' : '' ?>>Select clinic</option>
                      <?php
                        $departments = $mysqli->query("SELECT id, name FROM departments ORDER BY name ASC");
                        while ($dept = $departments->fetch_assoc()):
                      ?>
                        <option value="<?= $dept['id'] ?>" <?= ($dept['id'] == $selected_dept_id) ? 'selected' : '' ?>>
                          <?= htmlspecialchars($dept['name']) ?>
                        </option>
                      <?php endwhile; ?>
                    </select>
                    <small class="text-muted">Selecting a clinic will load its current settings.</small>
                  </div>

                  <!-- Capacity -->
                  <div class="col-md-3">
                    <label class="form-label">Capacity</label>
                    <input type="number" class="form-control" name="capacity" value="<?= htmlspecialchars($capacity_value) ?>" min="1" required>
                  </div>

                  <!-- Clinic Days -->
                  <div class="col-md-3">
                    <label class="form-label">Clinic Days</label>
                    <select class="form-control" name="clinic_days[]" multiple required>
                      <?php
                        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                        $selected_days = explode(",", $clinic_days_value);
                        foreach ($days as $day):
                      ?>
                        <option value="<?= $day ?>" <?= in_array($day, $selected_days) ? 'selected' : '' ?>>
                          <?= $day ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <small class="text-muted">Hold Ctrl (Cmd on Mac) to select multiple days.</small>
                  </div>

                  <!-- Allow Overbook -->
                  <div class="col-md-3">
                    <div class="form-check mt-4">
                      <input class="form-check-input" type="checkbox" name="allow_overbook" id="allow_overbook"
                             <?= $allow_overbook_value ? 'checked' : '' ?> onchange="toggleOverbookInput(this)">
                      <label class="form-check-label" for="allow_overbook">Allow Overbooking</label>
                    </div>
                  </div>

                  <!-- Overbook Capacity -->
                  <div class="col-md-3" id="overbook_capacity_container" style="<?= $allow_overbook_value ? '' : 'display:none;' ?>">
                    <label class="form-label">Overbook Capacity</label>
                    <input type="number" class="form-control" name="overbook_capacity" min="0"
                           value="<?= htmlspecialchars($overbook_capacity_value) ?>">
                    <small class="text-muted">Optional. Leave as 0 if no overbooking is allowed.</small>
                  </div>

                  <!-- Max Age -->
                  <div class="col-md-3">
                    <label class="form-label">Maximum Patient Age</label>
                    <input type="number" class="form-control" name="max_age" min="0"
                           value="<?= htmlspecialchars($max_age_value ?? '') ?>" placeholder="Leave blank if no restriction">
                    <small class="text-muted">Optional. Patients above this age will be restricted from booking.</small>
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
function toggleOverbookInput(checkbox) {
  document.getElementById('overbook_capacity_container').style.display = checkbox.checked ? 'block' : 'none';
}
</script>

</body>
</html>
