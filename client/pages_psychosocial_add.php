<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

$client_id = $_SESSION['client_id'];

if (isset($_POST['submit_assessment'])) {
    // Define all fields (excluding auto-increment id and created_at)
    $fields = [
        'client_name', 'ward', 'date_admitted', 'date_discharged', 'next_of_kin',
        'kin_contact', 'no_of_children', 'family_members', 'occupation', 'house',
        'residence', 'case_history', 'report_date', 'case_referred_by', 'brought_by',
        'brought_by_contact', 'reason_for_admission', 'nationality', 'county', 'subcounty',
        'location', 'sublocation', 'area_ass_chief', 'area_chief', 'village_elder',
        'village', 'homestead', 'nearest_school', 'nearest_market', 'nearest_church',
        'next_police_station', 'client_contact', 'op_ip_no', 'age', 'sex',
        'marital_status', 'education', 'relationship_kin', 'registered_to_sha',
        'sha_reason', 'medical_social_assessment', 'plan'
    ];

    // Collect field values safely from POST
    foreach ($fields as $field) {
        $$field = $_POST[$field] ?? '';
    }

    // Handle 'Other' occupation override
    if (isset($_POST['occupation']) && $_POST['occupation'] === 'Other' && !empty($_POST['occupation_other'])) {
        $occupation = $_POST['occupation_other'];
    }

    // Prepare the INSERT query
    $query = "INSERT INTO psychosocial (
        client_id, client_name, ward, date_admitted, date_discharged, next_of_kin,
        kin_contact, no_of_children, family_members, occupation, house, residence,
        case_history, report_date, case_referred_by, brought_by, brought_by_contact,
        reason_for_admission, nationality, county, subcounty, location, sublocation,
        area_ass_chief, area_chief, village_elder, village, homestead, nearest_school,
        nearest_market, nearest_church, next_police_station, client_contact, op_ip_no,
        age, sex, marital_status, education, relationship_kin, registered_to_sha,
        sha_reason, medical_social_assessment, plan
    ) VALUES (
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
    )";

    $stmt = $mysqli->prepare($query);

    if (!$stmt) {
        die("Prepare failed: " . $mysqli->error);
    }

    // Bind 43 parameters: 1 integer and 42 strings
    $stmt->bind_param(
        'isssssssssssssssssssssssssssssssssssssssssss',
        $client_id, $client_name, $ward, $date_admitted, $date_discharged, $next_of_kin,
        $kin_contact, $no_of_children, $family_members, $occupation, $house, $residence,
        $case_history, $report_date, $case_referred_by, $brought_by, $brought_by_contact,
        $reason_for_admission, $nationality, $county, $subcounty, $location, $sublocation,
        $area_ass_chief, $area_chief, $village_elder, $village, $homestead, $nearest_school,
        $nearest_market, $nearest_church, $next_police_station, $client_contact, $op_ip_no,
        $age, $sex, $marital_status, $education, $relationship_kin, $registered_to_sha,
        $sha_reason, $medical_social_assessment, $plan
    );

    if ($stmt->execute()) {
        $success = "Assessment submitted successfully.";
    } else {
        $err = "Failed to submit assessment: " . $stmt->error;
    }

    $stmt->close();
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
                            <h5><U>PSYCHOSOCIAL ASSESSMENT CONTINUATION FORM</U></h5>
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
        // Fetch unique ward names from the ward_bed_capacity table
        $ward_query = $mysqli->query("SELECT DISTINCT ward FROM ward_bed_capacity ORDER BY ward ASC");
        if ($ward_query && $ward_query->num_rows > 0) {
            while ($row = $ward_query->fetch_assoc()) {
                $ward_name = htmlspecialchars($row['ward']);
                echo "<option value=\"$ward_name\">$ward_name</option>";
            }
        } else {
            echo "<option value=\"\">No wards found</option>";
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
                                        <label class="form-label">OP/IP NO</label>
                                        <input type="text" name="op_ip_no" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Age</label>
                                        <input type="number" name="age" class="form-control" min="0">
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
                                        <input type="date" name="date_discharged" class="form-control">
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
                                        <input type="text" name="relationship_kin" class="form-control">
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
                                        <label class="form-label">If No, Give Reason</label>
                                        <input type="text" name="sha_reason" class="form-control">
                                    </div>
                                </div>
                                
                                <!-- Home Particulars -->
<hr class="my-4">
<div class="row g-3">
    <h6 class="text-primary fw-bold">Home Particulars of the Client</h6>
    <div class="col-md-4">
        <label class="form-label">Nationality</label>
        <input type="text" name="nationality" class="form-control">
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
    <h6 class="text-primary fw-bold">Remarks</h6>

    <div class="col-md-6">
        <label for="medical_social_assessment" class="form-label">Medical Social Assessment</label>
        <textarea name="medical_social_assessment" id="medical_social_assessment" rows="5" class="form-control" placeholder="Enter Medical Social Assessment..."></textarea>
    </div>

    <div class="col-md-6">
        <label for="plan" class="form-label">Plan</label>
        <textarea name="plan" id="plan" rows="5" class="form-control" placeholder="Enter Plan..."></textarea>
    </div>
</div>

                                
                               


                                <div class="row mt-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Date of Report</label>
                                        <input type="date" name="report_date" class="form-control" value="<?= date('Y-m-d'); ?>">
                                    </div>
                                </div>

                                <button type="submit" name="submit_assessment" class="btn btn-success mt-4">
                                    ✅ Submit Assessment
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




</body>
</html>
