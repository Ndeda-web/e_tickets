<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Nairobi');
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

// Fetch departments
$departments = [];
$result = $mysqli->query("SELECT name FROM departments ORDER BY name ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $departments[] = $row['name'];
    }
}

if (isset($_POST['submit_death'])) {
    $patient_no = $_POST['patient_no'] ?? '';
    $mortuary_no = strtoupper($_POST['mortuary_no'] ?? '');
    $name = $_POST['name'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $age = $_POST['age'] ?? '';
    $residence = $_POST['residence'] ?? '';
    $place_of_death = $_POST['place_of_death'] ?? '';
    $doa = $_POST['doa'] ?? '';
    $death_date = $_POST['death_date'] ?? '';
    $discharge_date = $_POST['discharge_date'] ?? '';
    $diagnosis = $_POST['diagnosis'] ?? '';
    $referral_from = $_POST['referral_from'] ?? '';
    $county = $_POST['county'] ?? '';
    $sub_county = $_POST['sub_county'] ?? '';
    $time_of_birth = $_POST['time_of_birth'] ?? null;
    $date_of_birth = $_POST['date_of_birth'] ?? null;
    $birth_weight = $_POST['birth_weight'] ?? null;
    $apgar_score = isset($_POST['apgar_score']) ? implode(", ", $_POST['apgar_score']) : null;

    $registered_by = $_SESSION['name'] ?? 'Unknown';
    $date_registered = date('Y-m-d');

    if (!preg_match('/^(BID|INT)\d{5}$/', $mortuary_no)) {
        $err = "Mortuary No must start with BID or INT followed by exactly 5 digits.";
    } else {
        $check = $mysqli->prepare("SELECT id FROM deaths_register WHERE patient_no = ?");
        $check->bind_param("s", $patient_no);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $err = "A record with this Patient No already exists.";
        } else {
            $stmt = $mysqli->prepare("INSERT INTO deaths_register 
                (patient_no, mortuary_no, name, gender, age, residence, place_of_death, doa, death_date, discharge_date, date_registered, registered_by, diagnosis, referral_from, county, sub_county, time_of_birth, date_of_birth, birth_weight, apgar_score)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssssssssssssssss", 
                $patient_no, $mortuary_no, $name, $gender, $age, $residence, $place_of_death,
                $doa, $death_date, $discharge_date, $date_registered, $registered_by,
                $diagnosis, $referral_from, $county, $sub_county, $time_of_birth, $date_of_birth, $birth_weight, $apgar_score);

            if ($stmt->execute()) {
                $success = "Death record submitted successfully.";
            } else {
                $err = "Submission failed: " . $stmt->error;
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>

<!doctype html>
<html lang="en">
<?php include 'components/head.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
          <div class="card mb-4">
            <div class="card-header"><h5>Deaths Register Form</h5></div>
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

              <form method="post" id="deathForm">
                <div class="row g-3">

                  <div class="col-md-4">
                    <label class="form-label">Patient No.</label>
                    <input type="text" name="patient_no" class="form-control" required>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Mortuary No.</label>
                    <input type="text" name="mortuary_no" class="form-control" required
                           pattern="^(BID|INT)[0-9]{5}$"
                           title="Must start with BID or INT followed by 5 digits"
                           style="text-transform: uppercase;">
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" required>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select" required>
                      <option value="">-- Select --</option>
                      <option>Male</option>
                      <option>Female</option>
                    </select>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Age</label>
                    <input type="text" name="age" id="ageDisplay" class="form-control" readonly placeholder="Click to enter age"
                           data-bs-toggle="modal" data-bs-target="#ageModal" required>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Residence</label>
                    <input type="text" name="residence" class="form-control">
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">County</label>
                    <select id="countySelect" class="form-select select2" required>
                      <option value="">-- Select County --</option>
                    </select>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Sub-county</label>
                    <select id="subCountySelect" class="form-select select2" required>
                      <option value="">-- Select Sub-county --</option>
                    </select>
                  </div>

                  <input type="hidden" name="county" id="countyHidden">
                  <input type="hidden" name="sub_county" id="subCountyHidden">

                  <!-- Conditional Place of Death -->
                  <div class="col-md-4" id="placeOfDeathDropdownWrapper" style="display: none;">
                    <label class="form-label">Place of Death (INT)</label>
                    <select id="placeOfDeathDropdown" class="form-select select2">
                      <option value="">-- Select Department --</option>
                      <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo htmlspecialchars($dept); ?>"><?php echo htmlspecialchars($dept); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <div class="col-md-4" id="placeOfDeathTextWrapper" style="display: none;">
                    <label class="form-label">Place of Death (BID)</label>
                    <input type="text" id="placeOfDeathText" class="form-control" placeholder="Enter place of death">
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Date of Admission</label>
                    <input type="date" name="doa" class="form-control" required>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Death Date</label>
                    <input type="date" name="death_date" id="deathDate" class="form-control" required>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Date Discharged</label>
                    <input type="date" name="discharge_date" class="form-control">
                  </div>

                  <!-- Newborn Section -->
                  <div id="newbornSection" style="display:none;">
                    <div class="col-md-4">
                      <label class="form-label">Time of Birth</label>
                      <input type="time" name="time_of_birth" class="form-control">
                    </div>
                    <div class="col-md-4">
                      <label class="form-label">Date of Birth</label>
                      <input type="date" name="date_of_birth" id="dobField" class="form-control" readonly>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label">Birth Weight (kg)</label>
                      <input type="number" step="0.01" name="birth_weight" class="form-control">
                    </div>
                    <div class="col-md-4">
                      <label class="form-label">APGAR Score</label>
                      <select name="apgar_score[]" id="apgarScore" class="form-select select2" multiple>
                        <?php for($i=1; $i<=10; $i++): ?>
                          <option value="<?php echo $i; ?>/10"><?php echo $i; ?>/10</option>
                        <?php endfor; ?>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Diagnosis</label>
                    <textarea name="diagnosis" class="form-control" rows="3"></textarea>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Referral From</label>
                    <input type="text" name="referral_from" class="form-control">
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Registered By</label>
                    <input type="text" class="form-control" name="registered_by"
                           value="<?php echo $_SESSION['name'] ?? ''; ?>" readonly>
                  </div>

                  <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" name="submit_death" class="btn btn-danger btn-lg w-100">
                      <i class="bx bx-save me-2"></i> Submit Death Record
                    </button>
                  </div>

                </div>
              </form>

              <!-- Age Modal -->
              <div class="modal fade" id="ageModal" tabindex="-1" aria-labelledby="ageModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-sm modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header py-2">
                      <h5 class="modal-title" id="ageModalLabel">Enter Age</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-2">
                      <div class="mb-2">
                        <label for="ageValue" class="form-label">Age</label>
                        <input type="number" min="0" class="form-control form-control-sm" id="ageValue" placeholder="Enter age">
                      </div>
                      <div class="mb-2">
                        <label for="ageUnit" class="form-label">Unit</label>
                        <select class="form-select form-select-sm" id="ageUnit">
                          <option value="Years">Years</option>
                          <option value="Months">Months</option>
                          <option value="Days">Days</option>
                        </select>
                      </div>
                    </div>
                    <div class="modal-footer py-2">
                      <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                      <button type="button" class="btn btn-primary btn-sm" onclick="setAge()">Save</button>
                    </div>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  function setAge() {
    const value = parseInt(document.getElementById('ageValue').value);
    const unit = document.getElementById('ageUnit').value;
    if (isNaN(value) || value < 0) {
      Swal.fire({ icon: 'error', title: 'Invalid Age', text: 'Please enter a valid age.' });
      return;
    }
    document.getElementById('ageDisplay').value = `${value} ${unit}`;
    bootstrap.Modal.getInstance(document.getElementById('ageModal')).hide();

    // Show newborn fields if 28 days or less
    if (unit === "Days" && value <= 28) {
      document.getElementById('newbornSection').style.display = 'flex';
      document.getElementById('newbornSection').classList.add('row','g-3');
      autoCalcDOB(value);
    } else {
      document.getElementById('newbornSection').style.display = 'none';
    }
  }

  function autoCalcDOB(daysOld) {
    const deathDate = document.getElementById('deathDate').value;
    if (deathDate) {
      let dob = new Date(deathDate);
      dob.setDate(dob.getDate() - daysOld);
      document.getElementById('dobField').value = dob.toISOString().split('T')[0];
    }
  }

  document.getElementById('deathDate').addEventListener('change', function () {
    const doa = document.querySelector('input[name="doa"]').value;
    if (doa && new Date(this.value) < new Date(doa)) {
      Swal.fire({ icon: 'error', title: 'Invalid Dates', text: 'Death Date cannot be before Date of Admission.' });
      this.value = '';
      return;
    }
    const ageText = document.getElementById('ageDisplay').value;
    if (ageText.includes("Days")) {
      const daysOld = parseInt(ageText);
      if (daysOld <= 28) autoCalcDOB(daysOld);
    }
  });

  $(document).ready(function () {
    $('.select2').select2({ placeholder: "Select an option", allowClear: true, width: '100%' });
  });

  const mortuaryInput = document.querySelector('input[name="mortuary_no"]');
  const dropdownWrapper = document.getElementById('placeOfDeathDropdownWrapper');
  const textWrapper = document.getElementById('placeOfDeathTextWrapper');
  const form = document.getElementById('deathForm');

  mortuaryInput.addEventListener('input', function () {
    this.value = this.value.toUpperCase();
    const val = this.value.trim();
    if (/^INT\d{5}$/.test(val)) {
      dropdownWrapper.style.display = 'block';
      textWrapper.style.display = 'none';
    } else if (/^BID\d{5}$/.test(val)) {
      dropdownWrapper.style.display = 'none';
      textWrapper.style.display = 'block';
    } else {
      dropdownWrapper.style.display = 'none';
      textWrapper.style.display = 'none';
    }
  });

  form.addEventListener('submit', function () {
    document.querySelectorAll('input[name="place_of_death"]').forEach(el => el.remove());
    const hidden = document.createElement('input');
    hidden.type = 'hidden';
    hidden.name = 'place_of_death';

    if (dropdownWrapper.style.display === 'block') {
      hidden.value = document.getElementById('placeOfDeathDropdown').value;
    } else if (textWrapper.style.display === 'block') {
      hidden.value = document.getElementById('placeOfDeathText').value;
    } else {
      hidden.value = '';
    }

    form.appendChild(hidden);
    document.getElementById('countyHidden').value = document.getElementById('countySelect').value;
    document.getElementById('subCountyHidden').value = document.getElementById('subCountySelect').value;
  });

  // Load Counties and Sub-counties
  fetch('assets/data/kenyan_counties.json')
    .then(res => res.json())
    .then(data => {
      const countySelect = document.getElementById('countySelect');
      const subCountySelect = document.getElementById('subCountySelect');

      data.forEach(county => {
        const option = document.createElement('option');
        option.value = county.name;
        option.textContent = county.name;
        countySelect.appendChild(option);
      });

      countySelect.addEventListener('change', function () {
        const selected = this.value;
        const county = data.find(c => c.name === selected);
        subCountySelect.innerHTML = '<option value="">-- Select Sub-county --</option>';
        if (county && county.sub_counties) {
          county.sub_counties.forEach(sub => {
            const opt = document.createElement('option');
            opt.value = sub;
            opt.textContent = sub;
            subCountySelect.appendChild(opt);
          });
        }
      });
    });
</script>

<?php include 'components/script.php'; ?>
</body>
</html>
