<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Nairobi');
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

if (isset($_POST['submit_form'])) {
    $patient_name = $_POST['patient_name'] ?? '';
    $sex = $_POST['sex'] ?? '';
    $age_value = $_POST['age_value'] ?? '';
    $age_unit = $_POST['age_unit'] ?? '';
    $age = "$age_value $age_unit";
    $weight = $_POST['weight'] ?? '';
    $height = $_POST['height'] ?? '';
    $dfa = $_POST['dfa'] ?? '';
    $ip_no = $_POST['ip_no'] ?? '';
    $doa = $_POST['doa'] ?? '';
    $ward = $_POST['ward'] ?? '';
    $room_no = $_POST['room_no'] ?? '';
    $bed_no = $_POST['bed_no'] ?? '';
    $dod = $_POST['dod'] ?? '';
    $patient_source = $_POST['patient_source'] ?? '';
    $review_date = $_POST['review_date'] ?? '';
    $case_summary = $_POST['case_summary'] ?? '';
    $diagnosis = $_POST['diagnosis'] ?? '';
    $treatment = $_POST['treatment'] ?? '';
    $immediate_cause = $_POST['immediate_cause'] ?? '';
    $underlying_conditions = $_POST['underlying_conditions'] ?? '';
    $other_diagnoses = $_POST['other_diagnoses'] ?? '';
    $modifiable_factors = $_POST['modifiable_factors'] ?? '';
    $action_improve = $_POST['action_improve'] ?? '';
    $action_taken = $_POST['action_taken'] ?? '';
    $action_levels = $_POST['action_levels'] ?? '';
    $timelines = $_POST['timelines'] ?? '';
    $person_responsible = $_POST['person_responsible'] ?? '';
    $outcome = $_POST['outcome'] ?? '';
    $other_action = $_POST['other_action'] ?? '';
    $reported_by = $_SESSION['name'] ?? '';
    $created_by = $_SESSION['name'] ?? 'Unknown';

    // Check for duplicate IP No
    $check_stmt = $mysqli->prepare("SELECT id FROM mortality_review WHERE ip_no = ?");
    $check_stmt->bind_param("s", $ip_no);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        $err = "Submission failed: Duplicate IP Number.";
        $check_stmt->close();
    } else {
        $check_stmt->close();

        $stmt = $mysqli->prepare("INSERT INTO mortality_review (
            patient_name, sex, age, weight, height, dfa, ip_no, doa, ward, room_no, bed_no, dod, patient_source, review_date,
            case_summary, diagnosis, treatment, immediate_cause, underlying_conditions, other_diagnoses, modifiable_factors,
            action_improve, action_taken, action_levels, timelines, person_responsible, outcome, other_action,
            reported_by, created_by
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param('ssssssssssssssssssssssssssssss',
            $patient_name, $sex, $age, $weight, $height, $dfa, $ip_no, $doa, $ward, $room_no, $bed_no, $dod, $patient_source, $review_date,
            $case_summary, $diagnosis, $treatment, $immediate_cause, $underlying_conditions, $other_diagnoses, $modifiable_factors,
            $action_improve, $action_taken, $action_levels, $timelines, $person_responsible, $outcome, $other_action,
            $reported_by, $created_by
        );

        if ($stmt->execute()) {
            $success = "Mortality review submitted successfully.";
        } else {
            $err = "Submission failed: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact">
<?php include 'components/head.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">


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
              <div class="card-header"><h5>Mortality Review Form</h5></div>
              <div class="card-body">

                <?php if (isset($success) || isset($err)): ?>
                  <script>
                    Swal.fire({
                      icon: "<?php echo isset($success) ? 'success' : 'error'; ?>",
                      title: "<?php echo isset($success) ? 'Success' : 'Error'; ?>",
                      text: "<?php echo isset($success) ? $success : $err; ?>",
                    });
                  </script>
                <?php endif; ?>

                <form method="post">
                  <div class="row g-2">
                    <!-- Patient Info -->
                    <div class="col-md-3"><label>Patient Name</label><input type="text" name="patient_name" class="form-control" required></div>
                    <div class="col-md-2"><label>Sex</label>
                      <select name="sex" class="form-select"><option>Male</option><option>Female</option></select>
                    </div>
                    <div class="col-md-2"><label>Age</label>
                      <div class="input-group">
                        <input type="number" name="age_value" class="form-control">
                        <select name="age_unit" class="form-select">
                          <option>Years</option><option>Months</option><option>Days</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-2"><label>Weight (KG)</label><input type="text" name="weight" class="form-control"></div>
                    <div class="col-md-2"><label>Height (CM)</label><input type="text" name="height" class="form-control"></div>
                    <div class="col-md-1"><label>DFA</label><input type="text" name="dfa" class="form-control"></div>
                    <div class="col-md-2"><label>IP No.</label><input type="number" name="ip_no" class="form-control" required></div>
                    <div class="col-md-2"><label>Date Admitted</label><input type="date" name="doa" class="form-control" required></div>
                    <div class="col-md-2"><label>Ward</label>
                      <select name="ward" class="form-select">
                        <option value="">-- Select Ward --</option>
                        <?php
                        $ward_query = $mysqli->query("SELECT name FROM departments ORDER BY name ASC");
                        while ($row = $ward_query->fetch_assoc()) {
                          echo "<option value=\"{$row['name']}\">{$row['name']}</option>";
                        }
                        ?>
                      </select>
                    </div>
                    <div class="col-md-2"><label>Room No.</label><input type="number" name="room_no" class="form-control"></div>
                    <div class="col-md-2"><label>Bed No.</label><input type="text" name="bed_no" class="form-control"></div>
                    <div class="col-md-2"><label>Date of Death</label><input type="date" name="dod" class="form-control" required></div>
                    <div class="col-md-2"><label>Patient Source</label>
                      <select name="patient_source" class="form-select"><option>Referral</option><option>Self referral</option></select>
                    </div>
                    <div class="col-md-2"><label>Review Date</label><input type="date" name="review_date" class="form-control" required></div>
                  </div>

                  <hr>

                  <div class="row g-2">
                    <div class="col-md-6">
                      <h6 class="bg-primary text-white p-2 rounded">Case Summary</h6>
                      <label>Summary</label><textarea name="case_summary" class="form-control" rows="2"></textarea>
                      <label>Diagnosis</label><textarea name="diagnosis" class="form-control" rows="2"></textarea>
                      <label class="mt-2">Treatment Provided</label><textarea name="treatment" class="form-control" rows="2"></textarea>
                      <h6 class="mt-4"><strong>Cause of Death</strong></h6>
                      <label>Immediate Cause</label><textarea name="immediate_cause" class="form-control" rows="2"></textarea>
                      <label>Underlying Conditions</label><textarea name="underlying_conditions" class="form-control" rows="2"></textarea>
                      <label>Other Diagnoses</label><textarea name="other_diagnoses" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="col-md-6">
                      <h6 class="bg-warning text-dark p-2 rounded">Modifiable Factors & Action Plan</h6>
                      <label>Modifiable Factors</label><textarea name="modifiable_factors" class="form-control" rows="2"></textarea>
                      <h6 class="mt-4">Action Plan</h6>
                      <label>Practice to Improve</label><textarea name="action_improve" class="form-control" rows="2"></textarea>
                      <label>Action to be Taken</label><textarea name="action_taken" class="form-control" rows="2"></textarea>
                      <label>Action Levels</label><textarea name="action_levels" class="form-control" rows="2"></textarea>
                      <label>Timelines</label><textarea name="timelines" class="form-control" rows="1"></textarea>
                      <label>Person Responsible</label><textarea name="person_responsible" class="form-control" rows="1"></textarea>
                      <label>Expected Outcome</label><textarea name="outcome" class="form-control" rows="2"></textarea>
                      <label>Other Action</label><textarea name="other_action" class="form-control" rows="2"></textarea>
                    </div>
                  </div>

                  <div class="mt-3">
                    <label>Reported By (Consultant I/C)</label>
                    <input type="text" class="form-control" name="reported_by" value="<?php echo $_SESSION['name'] ?? ''; ?>" readonly>
                  </div>

                  <div class="d-flex justify-content-end mt-3">
  <button type="submit" name="submit_form" class="btn btn-success btn-lg px-4 shadow-sm">
    <i class="bx bx-check-circle me-2"></i> Submit Review
  </button>
</div>

                </form>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- JS Validation -->
  <script>
    // Check duplicate IP No
    document.querySelector('input[name="ip_no"]').addEventListener('blur', function () {
      const ipNo = this.value;
      if (ipNo) {
        fetch('check_ip_no.php?ip_no=' + encodeURIComponent(ipNo))
          .then(res => res.json())
          .then(data => {
            if (data.exists) {
              Swal.fire({
                icon: 'error',
                title: 'Duplicate IP No',
                text: 'This IP number already exists!',
              });
              this.value = '';
            }
          });
      }
    });

    // Date of Death vs Admission
    document.querySelector('input[name="dod"]').addEventListener('change', function () {
      const doa = document.querySelector('input[name="doa"]').value;
      if (doa && new Date(this.value) < new Date(doa)) {
        Swal.fire({
          icon: 'error',
          title: 'Invalid Dates',
          text: 'Date of Death cannot be before Date of Admission.',
        });
        this.value = '';
      }
    });

    // Review Date vs Date of Death
    document.querySelector('input[name="review_date"]').addEventListener('change', function () {
      const dod = document.querySelector('input[name="dod"]').value;
      if (dod && new Date(this.value) > new Date(dod)) {
        Swal.fire({
          icon: 'error',
          title: 'Invalid Review Date',
          text: 'Review Date must not be after Date of Death.',
        });
        this.value = '';
      }
    });
  </script>

  <?php include 'components/script.php'; ?>
</body>
</html>
