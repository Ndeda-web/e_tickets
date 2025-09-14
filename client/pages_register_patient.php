<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

if (isset($_POST['submit_assessment'])) {

    // Fields excluding auto-increment id, created_at, sha_reason and date_discharged
    $fields = [
        'case_referred_by', 'brought_by', 'reason_for_admission', 'brought_by_contact',
        'ward', 'client_name', 'client_contact', 'op_ip_no', 'age', 'sex',
        'marital_status', 'date_admitted', 'education', 'occupation',
        'occupation_other', 'no_of_children', 'next_of_kin',
        'relationship_kin', 'kin_contact', 'registered_to_sha',
        'nationality', 'county', 'subcounty', 'location', 'sublocation',
        'area_ass_chief', 'house', 'area_chief', 'village_elder', 'village',
        'homestead', 'nearest_school', 'nearest_market', 'nearest_church',
        'next_police_station', 'case_history'
    ];

    // Get all field values
    foreach ($fields as $field) {
        $$field = $_POST[$field] ?? '';
    }

    // Set date_discharged to NULL by default
    $date_discharged = null;

    // Handle multiple checkbox values for sha_reason
    $sha_reason_array = $_POST['sha_reason'] ?? [];
    $sha_reason = implode(', ', $sha_reason_array);

    // Handle custom occupation
    if ($occupation === 'Other' && !empty($occupation_other)) {
        $occupation = $occupation_other;
    }

    // Check for duplicate OP/IP No
    $check_query = "SELECT id FROM register_patient WHERE op_ip_no = ?";
    $check_stmt = $mysqli->prepare($check_query);
    $check_stmt->bind_param('s', $op_ip_no);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        $err = "❌ A patient with OP/IP No '$op_ip_no' is already registered.";
        $check_stmt->close();
    } else {
        $check_stmt->close();

        // Prepare the INSERT statement
        $query = "INSERT INTO register_patient (
            case_referred_by, brought_by, reason_for_admission, brought_by_contact,
            ward, client_name, client_contact, op_ip_no, age, sex,
            marital_status, date_admitted, date_discharged, education,
            occupation, no_of_children, next_of_kin,
            relationship_kin, kin_contact, registered_to_sha, sha_reason,
            nationality, county, subcounty, location, sublocation,
            area_ass_chief, house, area_chief, village_elder, village,
            homestead, nearest_school, nearest_market, nearest_church,
            next_police_station, case_history
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
        )";

        $stmt = $mysqli->prepare($query);

        if (!$stmt) {
            die("Prepare failed: " . $mysqli->error);
        }

        $stmt->bind_param(
            'sssssssssssssssssssssssssssssssssssss',
            $case_referred_by, $brought_by, $reason_for_admission, $brought_by_contact,
            $ward, $client_name, $client_contact, $op_ip_no, $age, $sex,
            $marital_status, $date_admitted, $date_discharged, $education,
            $occupation, $no_of_children, $next_of_kin,
            $relationship_kin, $kin_contact, $registered_to_sha, $sha_reason,
            $nationality, $county, $subcounty, $location, $sublocation,
            $area_ass_chief, $house, $area_chief, $village_elder, $village,
            $homestead, $nearest_school, $nearest_market, $nearest_church,
            $next_police_station, $case_history
        );

        if ($stmt->execute()) {
            $success = "✅ Assessment submitted successfully.";
        } else {
            $err = "❌ Failed to submit assessment: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>



<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact">
<?php include 'components/head.php'; ?>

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

                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><u>Register Patient Here (Medical Social Work Case)</u></h5>
                        </div>
                        <div class="card-body">
                            <?php if (isset($success) || isset($err)): ?>
                                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                <script>
                                    document.addEventListener("DOMContentLoaded", function () {
                                        Swal.fire({
                                            icon: "<?php echo isset($success) ? 'success' : 'error'; ?>",
                                            title: "<?php echo isset($success) ? 'Success' : 'Error'; ?>",
                                            text: "<?php echo isset($success) ? $success : $err; ?>",
                                            confirmButtonColor: '#3085d6',
                                            confirmButtonText: 'OK'
                                        });
                                    });
                                </script>
                            <?php endif; ?>

                            <form method="post">
                                <!-- Referral Info -->
                                <div class="row g-3">
                                    <h6 class="text-primary fw-bold">Referral Information</h6>
                                    <div class="col-md-4">
                                        <label class="form-label">Case Referred By (Title)</label>
                                        <input type="text" name="case_referred_by" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Patient Brought By (Name)</label>
                                        <input type="text" name="brought_by" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Reason for Admission / Diagnosis</label>
                                        <input type="text" name="reason_for_admission" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Tel No. (of person who brought patient)</label>
                                        <input type="text" name="brought_by_contact" class="form-control">
                                    </div>
                 <div class="col-md-4">
  <label class="form-label">Ward / Department</label>
  <select name="ward" class="form-control" required>
    <option value="">-- Select Ward / Department --</option>
    <?php
    // Fetch department names from the departments table
    $dept_query = $mysqli->query("SELECT name FROM departments ORDER BY name ASC");

    if ($dept_query && $dept_query->num_rows > 0) {
      while ($row = $dept_query->fetch_assoc()) {
        $dept_name = htmlspecialchars($row['name']);
        echo "<option value=\"$dept_name\">$dept_name</option>";
      }
    } else {
      echo "<option value=\"\">No departments found</option>";
    }
    ?>
  </select>
</div>
                                 </div>

                                <hr class="my-4">

                                <!-- Personal Details -->
                                <div class="row g-3">
                                    <h6 class="text-primary fw-bold">Personal Details of the Client</h6>
                                    <div class="col-md-4">
                                        <label class="form-label">Name</label>
                                        <input type="text" name="client_name" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Tel No.</label>
                                        <input type="text" name="client_contact" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">OP/IP NO (Funsoft HMIS)</label>
                                        <input type="text" name="op_ip_no" class="form-control">
                                    </div>
                                    <div class="col-md-2">
    <label class="form-label">Age</label>
    <input type="text" id="ageDisplay" class="form-control" placeholder="Click to enter age" readonly data-bs-toggle="modal" data-bs-target="#ageModal">
    <input type="hidden" name="age" id="ageValue">
</div>

                                    <div class="col-md-2">
                                        <label class="form-label">Sex</label>
                                        <select name="sex" class="form-control">
                                            <option>Male</option>
                                            <option>Female</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Marital Status</label>
                                        <select name="marital_status" class="form-control">
                                            <option>Single</option>
                                            <option>Married</option>
                                            <option>Divorced</option>
                                            <option>Widowed</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Date of Admission (D.O.A)</label>
                                        <input type="date" name="date_admitted" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Date of Discharge (D.O.D)</label>
                                        <input type="date" name="date_discharged" class="form-control" value="" readonly>
                                    </div>
                                    <div class="col-md-4">
    <label class="form-label">Level of Education</label>
    <select name="education" class="form-control" required>
        <option value="">-- Select Education Level --</option>
        <option value="No formal education">No formal education</option>
        <option value="Primary">Primary</option>
        <option value="Secondary">Secondary</option>
        <option value="Tertiary">Tertiary</option>
        <option value="University">University</option>
        <option value="Vocational Training">Vocational Training</option>
        <option value="Postgraduate">Postgraduate</option>
        <option value="Other">Other</option>
    </select>
</div>

                                    <div class="col-md-4">
    <label class="form-label">Occupation</label>
    <select name="occupation" id="occupationSelect" class="form-control" onchange="toggleOtherOccupation()" required>
        <option value="">-- Select Occupation --</option>
        <option value="Teacher">Teacher</option>
        <option value="Farmer">Farmer</option>
        <option value="Doctor">Doctor</option>
        <option value="Nurse">Nurse</option>
        <option value="Engineer">Engineer</option>
        <option value="Driver">Driver</option>
        <option value="Student">Student</option>
        <option value="Unemployed">Unemployed</option>
        <option value="Other">Other (Specify Below)</option>
    </select>
    <input type="text" name="occupation_other" id="occupationOther" class="form-control mt-2" placeholder="Specify occupation" style="display: none;">
</div>

                                    <div class="col-md-4">
                                        <label class="form-label">Number of Children</label>
                                        <input type="number" name="no_of_children" class="form-control" min="0">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Next of Kin (Name)</label>
                                        <input type="text" name="next_of_kin" class="form-control">
                                    </div>
                                    <div class="col-md-4">
    <label class="form-label">Relationship with Next of Kin</label>
    <select name="relationship_kin" class="form-control" required>
        <option value="" disabled selected>Select relationship</option>
        <option value="Spouse">Spouse</option>
        <option value="Parent">Parent</option>
        <option value="Child">Child</option>
        <option value="Sibling">Sibling</option>
        <option value="Guardian">Guardian</option>
        <option value="Cousin">Cousin</option>
        <option value="Uncle">Uncle</option>
        <option value="Aunt">Aunt</option>
        <option value="Grandparent">Grandparent</option>
        <option value="Friend">Friend</option>
        <option value="Neighbor">Neighbor</option>
        <option value="Employer">Employer</option>
        <option value="Other">Other</option>
    </select>
</div>

                                    <div class="col-md-4">
                                        <label class="form-label">Next of Kin Tel No.</label>
                                        <input type="text" name="kin_contact" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Registered to SHA?</label>
                                        <select name="registered_to_sha" class="form-control">
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                    <div class="col-md-8">
    
    <div class="col-md-8" id="shaReasonsWrapper" style="display: none;">
    <label class="form-label">If No, Give Reason(s)</label>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="sha_reason[]" value="No ID" id="reason1">
        <label class="form-check-label" for="reason1">No ID</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="sha_reason[]" value="No Birth Certificate" id="reason2">
        <label class="form-check-label" for="reason2">No Birth Certificate</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="sha_reason[]" value="Can't Afford" id="reason3">
        <label class="form-check-label" for="reason3">Can't Afford</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="sha_reason[]" value="Unknown" id="reason4">
        <label class="form-check-label" for="reason4">Unknown</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="sha_reason[]" value="Foreigner" id="reason5">
        <label class="form-check-label" for="reason5">Foreigner</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="sha_reason[]" value="Street Family" id="reason6">
        <label class="form-check-label" for="reason6">Street Family</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="sha_reason[]" value="No Phone" id="reason7">
        <label class="form-check-label" for="reason7">No Phone</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="sha_reason[]" value="No Line" id="reason8">
        <label class="form-check-label" for="reason8">No Line</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="sha_reason[]" value="Minor(Child)" id="reason9">
        <label class="form-check-label" for="reason9">Minor(Child)</label>
    </div>
</div>

</div>

                                </div>
                                
                                <!-- Home Particulars -->
<hr class="my-4">
<div class="row g-3">
    <h6 class="text-primary fw-bold">Home Particulars of the Client</h6>
    <div class="col-md-4">
    <label class="form-label">Nationality</label>
    <select name="nationality" class="form-control" required>
        <option value="">-- Select Nationality --</option>
        <option value="Kenya">Kenya</option>
        <option value="Tanzania">Tanzania</option>
        <option value="Rwanda">Rwanda</option>
        <option value="Burundi">Burundi</option>
        <option value="Ethiopia">Ethiopia</option>
        <option value="Uganda">Uganda</option>
    </select>
</div>

    <div class="col-md-4">
    <label class="form-label">County</label>
    <select id="county" name="county" class="form-control" required>
        <option value="">-- Loading Counties --</option>
    </select>
</div>
<div class="col-md-4">
    <label class="form-label">Sub-county</label>
    <select id="subcounty" name="subcounty" class="form-control" required>
        <option value="">-- Select County First --</option>
    </select>
</div>

    <div class="col-md-4">
        <label class="form-label">Location</label>
        <input type="text" name="location" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Sub-location</label>
        <input type="text" name="sublocation" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Area Assistant Chief</label>
        <input type="text" name="area_ass_chief" class="form-control">
    </div>
    <div class="col-md-4">
    <label class="form-label">House</label>
    <input type="text" name="house" class="form-control">
</div>

    <div class="col-md-4">
        <label class="form-label">Area Chief</label>
        <input type="text" name="area_chief" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Village Elder</label>
        <input type="text" name="village_elder" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Village</label>
        <input type="text" name="village" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Homestead</label>
        <input type="text" name="homestead" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Nearest School/College</label>
        <input type="text" name="nearest_school" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Nearest Market</label>
        <input type="text" name="nearest_market" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Nearest Church/Mosque</label>
        <input type="text" name="nearest_church" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Next Police Station</label>
        <input type="text" name="next_police_station" class="form-control">
    </div>
</div>


                                <hr class="my-4">

                                <!-- Case History -->
                                <div class="row">
                                    <h6 class="text-primary fw-bold">Medical Case History</h6>
                                    <div class="col-md-12">
                                        <textarea name="case_history" rows="5" class="form-control" placeholder="Describe the case history..."></textarea>
                                    </div>
                                </div>
                                
                              

                                <button type="submit" name="submit_assessment" class="btn btn-success mt-4">
    📝 Register Patient
</button>

                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'components/script.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const countySelect = document.getElementById('county');
  const subcountySelect = document.getElementById('subcounty');

  fetch('assets/data/kenyan_counties.json')
    .then(res => res.json())
    .then(counties => {
      countySelect.innerHTML = '<option value="">-- Select County --</option>';
      counties.forEach(c => {
        const opt = document.createElement('option');
        opt.value = c.name;
        opt.textContent = c.name;
        countySelect.appendChild(opt);
      });

      countySelect.addEventListener('change', () => {
        const selected = counties.find(c => c.name === countySelect.value);
        subcountySelect.innerHTML = '<option value="">-- Select Sub-county --</option>';
        if (selected) {
          selected.sub_counties.forEach(sc => {
            const opt = document.createElement('option');
            opt.value = sc;
            opt.textContent = sc;
            subcountySelect.appendChild(opt);
          });
        }
      });
    })
    .catch(err => {
      console.error('Error loading JSON:', err);
      countySelect.innerHTML = '<option>Error loading counties</option>';
    });
});
</script>

<script>
function toggleOtherOccupation() {
    const select = document.getElementById('occupationSelect');
    const otherInput = document.getElementById('occupationOther');
    if (select.value === 'Other') {
        otherInput.style.display = 'block';
        otherInput.required = true;
    } else {
        otherInput.style.display = 'none';
        otherInput.required = false;
        otherInput.value = '';
    }
}
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const shaSelect = document.querySelector('select[name="registered_to_sha"]');
        const shaReasonsWrapper = document.getElementById('shaReasonsWrapper');

        function toggleShaReasons() {
            if (shaSelect.value === "No") {
                shaReasonsWrapper.style.display = "block";
            } else {
                shaReasonsWrapper.style.display = "none";
                
                // Uncheck all checkboxes when hidden
                shaReasonsWrapper.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
            }
        }

        shaSelect.addEventListener("change", toggleShaReasons);

        // Run once on page load
        toggleShaReasons();
    });
</script>
<!-- Age Input Modal -->
<div class="modal fade" id="ageModal" tabindex="-1" aria-labelledby="ageModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="ageModalLabel">Enter Age</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="modalAge" class="form-label">Age</label>
          <input type="number" id="modalAge" class="form-control" min="0" placeholder="e.g. 2">
        </div>
        <div class="mb-3">
          <label for="ageUnit" class="form-label">Unit</label>
          <select id="ageUnit" class="form-control">
            <option value="Years">Years</option>
            <option value="Months">Months</option>
            <option value="Weeks">Weeks</option>
            <option value="Days">Days</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="saveAgeBtn">Save</button>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const ageDisplay = document.getElementById("ageDisplay");
    const ageValue = document.getElementById("ageValue");
    const modalAge = document.getElementById("modalAge");
    const ageUnit = document.getElementById("ageUnit");
    const saveAgeBtn = document.getElementById("saveAgeBtn");

    saveAgeBtn.addEventListener("click", () => {
      const age = modalAge.value.trim();
      const unit = ageUnit.value;

      if (!age || isNaN(age) || age < 0) {
        alert("Please enter a valid age.");
        return;
      }

      const formattedAge = `${age} ${unit}`;
      ageDisplay.value = formattedAge;
      ageValue.value = formattedAge;

      // Close modal
      const modal = bootstrap.Modal.getInstance(document.getElementById('ageModal'));
      modal.hide();
    });
  });
</script>




</body>
</html>
