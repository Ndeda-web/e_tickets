<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Nairobi');
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

$success = $error = "";

// Get logged-in user's client_id from session
$staff_client_id = $_SESSION['client_id'] ?? null;

$departments = [];

if ($staff_client_id) {
    $stmt = $mysqli->prepare("
        SELECT d.id AS department_id, d.name, cc.capacity, cc.clinic_days, cc.allow_overbook, cc.overbook_capacity
        FROM clinic_staff_assignment csa
        JOIN departments d ON csa.department_id = d.id
        JOIN clinic_capacity cc ON cc.department_id = d.id
        WHERE csa.client_id = ?
        ORDER BY d.name ASC
    ");
    $stmt->bind_param("i", $staff_client_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $departments[] = $row;
    }
    $stmt->close();
}

$reported_by = $_SESSION['name'] ?? 'Unknown';

if (isset($_POST['submit_booking'])) {
    $clinic         = $_POST['clinic'] ?? '';
    $visit_type     = $_POST['visit_type'] ?? '';
    $patient_name   = $_POST['patient_name'] ?? '';
    $patient_id     = $_POST['patient_id'] ?? '';
    $booking_date   = $_POST['booking_date'] ?? '';
    $booking_priority = $_POST['booking_priority'] ?? 'Normal';
    $overbook       = isset($_POST['overbook']) ? 1 : 0;
    $phone_number   = $_POST['phone_number'] ?? '';
    $email          = $_POST['email'] ?? '';
    $patient_source = $_POST['patient_source'] ?? '';
    $comments       = $_POST['comments'] ?? '';
    $age            = $_POST['age'] ?? '';
    $age_unit       = $_POST['age_unit'] ?? 'years';
    $gender         = $_POST['gender'] ?? '';
    $residence      = $_POST['residence'] ?? '';

    if ($clinic && $visit_type && $patient_name && $booking_date && $patient_id && $patient_source) {

        // Prevent double bookings
        $stmt = $mysqli->prepare("SELECT COUNT(*) FROM clinic_bookings WHERE patient_id = ? AND is_confirmed = 0");
        $stmt->bind_param("s", $patient_id);
        $stmt->execute();
        $stmt->bind_result($unconfirmed_count);
        $stmt->fetch();
        $stmt->close();

        if ($unconfirmed_count > 0) {
            $error = "This patient already has a pending booking. Please confirm or cancel it first.";
        } else {
            // Fetch clinic capacity and age limit
            $stmt = $mysqli->prepare("SELECT cc.capacity, cc.allow_overbook, cc.overbook_capacity, cc.max_age 
                                      FROM clinic_capacity cc 
                                      JOIN departments d ON cc.department_id = d.id 
                                      WHERE d.name = ?");
            $stmt->bind_param("s", $clinic);
            $stmt->execute();
            $stmt->bind_result($capacity, $allow_overbook, $overbook_capacity, $max_age);
            $stmt->fetch();
            $stmt->close();

            // Convert age to years
            $age_in_years = 0;
            if (is_numeric($age)) {
                switch ($age_unit) {
                    case 'years':  $age_in_years = floatval($age); break;
                    case 'months': $age_in_years = floatval($age) / 12; break;
                    case 'weeks':  $age_in_years = floatval($age) / 52; break;
                    case 'days':   $age_in_years = floatval($age) / 365; break;
                }
            }

            // Check age restriction
            if ($max_age !== null && $age_in_years > floatval($max_age)) {
                $error = "Patient's age exceeds the allowed limit for this clinic.";
            }

            // Check current bookings
            $stmt2 = $mysqli->prepare("SELECT COUNT(*) FROM clinic_bookings WHERE clinic = ? AND booking_date = ?");
            $stmt2->bind_param("ss", $clinic, $booking_date);
            $stmt2->execute();
            $stmt2->bind_result($current_bookings);
            $stmt2->fetch();
            $stmt2->close();

            $overbooked_count = max(0, $current_bookings - $capacity);

            // Overbooking logic
            if (!$error && $current_bookings >= $capacity) {
                if (!$overbook) {
                    $error = "Clinic is full. Tick 'Allow Overbook' to proceed.";
                } elseif (!$allow_overbook) {
                    $error = "Overbooking is not allowed.";
                } elseif ($overbook_capacity > 0 && $overbooked_count >= $overbook_capacity) {
                    $error = "Overbook limit reached.";
                }
            }

            // Proceed with booking
            if (!$error) {
                $stmt = $mysqli->prepare("
                    INSERT INTO clinic_bookings (
                        clinic, visit_type, patient_name, patient_id, age, gender, residence,
                        booking_date, booking_priority, is_overbooked, reported_by,
                        phone_number, email, patient_source, comments
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->bind_param(
                    'sssssssssisssss',
                    $clinic, $visit_type, $patient_name, $patient_id, $age, $gender, $residence,
                    $booking_date, $booking_priority, $overbook, $reported_by,
                    $phone_number, $email, $patient_source, $comments
                );
                $stmt->execute();

                // Generate feedback token
                $token = bin2hex(random_bytes(16));
                $stmt_feedback = $mysqli->prepare("INSERT INTO patient_feedback (token, booking_id, clinic_name, patient_name, phone_number) VALUES (?, LAST_INSERT_ID(), ?, ?, ?)");
                $stmt_feedback->bind_param("ssss", $token, $clinic, $patient_name, $phone_number);
                $stmt_feedback->execute();

                // Prepare feedback URL
                $feedback_url = "https://nurse.care.jootrh.go.ke/client/feedback.php?token=" . $token;

                // SMS confirmation
                if (!empty($phone_number) && preg_match('/^254\d{9}$/', $phone_number)) {
                    $formatted_date = date('l, j/n/Y', strtotime($booking_date));
                    $message = "Hello $patient_name, your appointment at the $clinic clinic on $formatted_date is confirmed. Arrive by 8:00 AM. Thank you for choosing JOOTRH. Motto: Excellent Clinical Outcomes.";
                    $message .= " Give feedback: $feedback_url";

                    $url = "https://quicksms.advantasms.com/api/services/sendsms/";
                    $data = [
                        "apikey"     => "90079b9c5a8abfaea85864d5ca8bd9cb",
                        "partnerID"  => "9876",
                        "mobile"     => $phone_number,
                        "message"    => $message,
                        "shortcode"  => "JOOTRH"
                    ];

                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
                    $response = curl_exec($ch);
                    curl_close($ch);
                }

                $success = "Booking and feedback link sent successfully!";
            }
        }
    } else {
        $error = "Please fill in all required fields.";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<?php include 'components/head.php'; ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<title><style>
    .form-check.text-muted label {
        color: #aaa;
    }
</style>
</title>

<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <aside id="layout-menu" class="layout-menu menu-vertical bg-menu-theme">
            <?php include 'components/app_brand.php'; ?>
            <?php include 'components/side_bar.php'; ?>
        </aside>

        <div class="layout-page">
            <?php include 'components/nav_bar.php'; ?>
            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="card mb-4">
                        <div class="card-header"><h5>Clinic Booking Platform</h5></div>
                        <div class="card-body">
                            <form method="post">
    <div class="row mb-3">
        <div class="col-md-4">
            <label class="form-label">Visit Type</label>
            <select name="visit_type" class="form-control" id="visitTypeSelect" required>
                <option value="">-- Select Type --</option>
                <option value="New">New</option>
                <option value="Revisit">Revisit</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Patient Number(Funsoft)</label>
            <input type="text" name="patient_id" id="patientIdInput" class="form-control" list="patientIdList" required>
            <datalist id="patientIdList"></datalist>
        </div>
        <div class="col-md-4">
            <label class="form-label">Patient Name</label>
            <input type="text" name="patient_name" class="form-control" required>
        </div>
    </div>
    
    <div class="row mb-3">
    <div class="col-md-4">
    <label class="form-label">Age</label>
    <input type="text" id="ageDisplay" name="age_display" class="form-control" placeholder="Click to enter age" readonly required>
    <input type="hidden" name="age" id="age">
    <input type="hidden" name="age_unit" id="age_unit">

</div>

<!-- Age Modal -->
<div class="modal fade" id="ageModal" tabindex="-1" aria-labelledby="ageModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Enter Age</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <label for="modalAge">Age</label>
          <input type="number" id="modalAge" class="form-control" min="0" placeholder="Enter age">
        </div>
        <div>
          <label for="modalUnit">Unit</label>
          <select id="modalUnit" class="form-select">
            <option value="years">Years</option>
            <option value="months">Months</option>
            <option value="weeks">Weeks</option>
            <option value="days">Days</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" id="saveAge" class="btn btn-primary">Save</button>
      </div>
    </div>
  </div>
</div>


    <div class="col-md-4">
        <label class="form-label">Gender</label>
        <select name="gender" class="form-control" required>
            <option value="">-- Select Gender --</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Residence</label>
        <input type="text" name="residence" class="form-control" required>
    </div>
</div>


    <div class="row mb-3">
        <div class="col-md-4">
    <label class="form-label">Phone Number</label>
    <input type="text" name="phone_number" class="form-control" id="phoneInput" value="254" maxlength="12">
</div>

<script>
    const phoneInput = document.getElementById('phoneInput');

    phoneInput.addEventListener('input', function () {
        // Always start with '254'
        if (!this.value.startsWith('254')) {
            this.value = '254';
        }

        // Disallow any character except digits
        this.value = this.value.replace(/[^\d]/g, '');

        // Ensure the 4th character (index 3) is either '7' or '1'
        if (this.value.length > 3 && !['7', '1'].includes(this.value.charAt(3))) {
            this.value = this.value.slice(0, 3); // Trim invalid character
        }
    });
</script>

        <div class="col-md-4">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Patient Source</label>
            <select name="patient_source" class="form-control" required>
                <option value="">-- Select Source --</option>
                <option value="Outpatient">Outpatient</option>
                <option value="Inpatient">Inpatient</option>
            </select>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-4">
            <label class="form-label">Clinic</label>
            <select name="clinic" class="form-control" id="clinicSelect" required>
    <option value="">-- Select Clinic --</option>
    <?php foreach ($departments as $dept): ?>
        <option value="<?= htmlspecialchars($dept['name']) ?>"
                data-capacity="<?= htmlspecialchars($dept['capacity']) ?>"
                data-days="<?= htmlspecialchars($dept['clinic_days']) ?>"
                data-allow-overbook="<?= htmlspecialchars($dept['allow_overbook']) ?>">
            <?= htmlspecialchars($dept['name']) ?>
        </option>
    <?php endforeach; ?>
</select>

        </div>
        <div class="col-md-4">
            <label class="form-label">Clinic Capacity</label>
            <input type="text" class="form-control" id="clinicCapacity" disabled placeholder="Auto-filled">
            <small class="text-muted" id="clinicDayInfo"></small><br>
            <small class="text-info" id="remainingSlotsInfo"></small>
        </div>
        <div class="col-md-4">
            <label class="form-label">Booking Date</label>
            <input type="text" name="booking_date" id="booking_date_input" class="form-control" required>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-4">
            <label class="form-label">Booking Priority</label>
            <select name="booking_priority" class="form-control" required>
                <option value="Normal">Normal</option>
                <option value="Urgent">Urgent</option>
                <option value="Very Urgent">Very Urgent</option>
                <option value="Fairly Urgent">Fairly Urgent</option>
            </select>
        </div>
        <div class="col-md-4 d-flex align-items-center">
            <div class="form-check mt-4">
                <input class="form-check-input" type="checkbox" name="overbook" id="overbookCheck">
                <label class="form-check-label" for="overbookCheck">Allow Overbook</label>
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12">
            <label class="form-label">Diagnosis</label>
            <textarea name="comments" class="form-control" rows="3"></textarea>
        </div>
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" name="submit_booking" class="btn btn-primary">Submit Booking</button>
    </div>
</form>

                        </div>
                    </div>
                </div>
                <div class="content-backdrop fade"></div>
            </div>
        </div>
    </div>
</div>

<?php if ($success): ?>
<script>
Swal.fire({ icon: 'success', title: 'Success!', text: '<?= addslashes($success) ?>', timer: 3000, showConfirmButton: false });
</script>
<?php elseif ($error): ?>
<script>
Swal.fire({ icon: 'warning', title: 'Warning!', text: '<?= addslashes($error) ?>', timer: 5000, showConfirmButton: true });
</script>
<?php endif; ?>

<script>
const dayMap = {
    "Sunday": 0, "Monday": 1, "Tuesday": 2, "Wednesday": 3,
    "Thursday": 4, "Friday": 5, "Saturday": 6
};

let allowedDays = [];
const submitBtn = document.querySelector('button[name="submit_booking"]');

function initializeFlatpickr() {
    flatpickr("#booking_date_input", {
        dateFormat: "Y-m-d",
        minDate: "today",
        disable: [
            function(date) {
                return !allowedDays.includes(date.getDay());
            }
        ],
        onChange: function() {
            document.getElementById('booking_date_input').dispatchEvent(new Event('change'));
        }
    });
}

document.getElementById('clinicSelect').addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    const capacity = selected.getAttribute('data-capacity') || '';
    const clinicDays = selected.getAttribute('data-days') || '';
    const allowOverbook = selected.getAttribute('data-allow-overbook') === '1';

    document.getElementById('clinicCapacity').value = capacity;
    document.getElementById('clinicDayInfo').innerText = clinicDays ? `Available on: ${clinicDays}` : '';
    allowedDays = clinicDays.split(',').map(d => dayMap[d.trim()]);
    document.getElementById('remainingSlotsInfo').innerText = '';

    // Overbook checkbox control
    const overbookCheckbox = document.getElementById('overbookCheck');
    const overbookWrapper = overbookCheckbox.closest('.form-check');
    overbookCheckbox.checked = false;
    overbookCheckbox.disabled = !allowOverbook;
    overbookWrapper.classList.toggle('text-muted', !allowOverbook);

    initializeFlatpickr();
});


document.getElementById('booking_date_input').addEventListener('change', function () {
    const selectedDate = this.value;
    const selectedDay = new Date(selectedDate).getDay();
    const clinicSelect = document.getElementById('clinicSelect');
    const clinicName = clinicSelect.value;
    const selectedOption = clinicSelect.options[clinicSelect.selectedIndex];
    const capacity = parseInt(selectedOption.getAttribute('data-capacity'));

    if (!clinicName) return;

    if (allowedDays.length && !allowedDays.includes(selectedDay)) {
        alert("Selected date is not one of the clinic's allowed days.");
        this.value = '';
        document.getElementById('remainingSlotsInfo').textContent = '';
        submitBtn.disabled = true;
        return;
    }

    fetch(`check_bookings.php?clinic=${encodeURIComponent(clinicName)}&date=${selectedDate}`)
    .then(res => res.json())
    .then(data => {
        const current = data.current;
        const capacity = data.capacity;
        const overbookCap = data.overbook_capacity;
        const allowOverbook = data.allow_overbook;

        const remaining = capacity - current;
        const overbooked = current - capacity;

        document.getElementById('clinicCapacity').value = capacity;

        let infoText = "";

        if (remaining > 0) {
            infoText = `Remaining slots: ${remaining} of ${capacity}`;
            submitBtn.disabled = false;
        } else {
            infoText = `Remaining slots: 0 (fully booked)`;
            if (allowOverbook && overbookCap > 0) {
                const overbookRemaining = overbookCap - overbooked;

                infoText += ` | Overbook slots left: ${overbookRemaining} of ${overbookCap}`;

                if (overbookRemaining <= 0) {
                    alert("⚠️ Overbook limit reached. You cannot book more patients on this date.");
                    submitBtn.disabled = true;
                } else if (overbookRemaining <= 2) {
                    alert("⚠️ Only a few overbook slots left!");
                    submitBtn.disabled = false;
                } else {
                    submitBtn.disabled = false;
                }
            } else {
                alert("Clinic is fully booked and overbooking is not allowed.");
                submitBtn.disabled = true;
            }
        }

        document.getElementById('remainingSlotsInfo').textContent = infoText;
    });

});

document.getElementById('overbookCheck').addEventListener('change', function () {
    if (this.checked) {
        submitBtn.disabled = false;
    } else {
        document.getElementById('booking_date_input').dispatchEvent(new Event('change'));
    }
});

// âœ… Patient Search via datalist
const visitTypeSelect = document.getElementById('visitTypeSelect');
const patientIdInput = document.getElementById('patientIdInput');
const patientList = document.getElementById('patientIdList');

visitTypeSelect.addEventListener('change', function () {
    const type = this.value;

    document.querySelectorAll('input, select, textarea').forEach(el => {
        if (el.name !== 'visit_type' && el.name !== 'patient_id') {
            el.value = '';
            el.removeAttribute('readonly');
        }
    });

    patientIdInput.removeAttribute('readonly');
    patientList.innerHTML = '';
});

let debounceTimer;
patientIdInput.addEventListener('input', function () {
    const type = visitTypeSelect.value;
    const query = this.value;

    if (type !== 'Revisit' || query.length < 2) {
        patientList.innerHTML = '';
        return;
    }

    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        fetch(`search_patient.php?query=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                patientList.innerHTML = '';
                data.forEach(patient => {
                    const option = document.createElement('option');
                    option.value = patient.patient_id;
                    option.label = `${patient.patient_id} - ${patient.name}`;
                    patientList.appendChild(option);
                });
            });
    }, 300);

    // ðŸ‘‰ Instant autofill after typing/selecting
    const selectedOption = [...patientList.options].find(opt => opt.value === this.value);
    if (selectedOption && selectedOption.dataset.patient) {
        const patient = JSON.parse(selectedOption.dataset.patient);
        patientIdInput.setAttribute('readonly', true);
        document.querySelector('input[name="patient_name"]').value = patient.name;
        document.querySelector('input[name="phone_number"]').value = patient.phone_number;
        document.querySelector('input[name="email"]').value = patient.email;
        document.querySelector('select[name="patient_source"]').value = patient.source;
    }
});

patientIdInput.addEventListener('change', function () {
    const selectedId = this.value;

    fetch(`search_patient.php?query=${encodeURIComponent(selectedId)}`)
        .then(res => res.json())
        .then(data => {
            const patient = data.find(p => p.patient_id === selectedId || selectedId.includes(p.name));
            if (!patient) return;

            this.setAttribute('readonly', true);
            document.querySelector('input[name="patient_name"]').value = patient.name;
            document.querySelector('input[name="phone_number"]').value = patient.phone_number;
            document.querySelector('input[name="email"]').value = patient.email;
            document.querySelector('select[name="patient_source"]').value = patient.source;
            document.querySelector('input[name="residence"]').value = patient.residence;
            document.getElementById('ageDisplay').value = patient.age;
            document.getElementById('age').value = patient.age;
        });
});

</script>

<script>
  document.getElementById('ageDisplay').addEventListener('click', function () {
    var ageModal = new bootstrap.Modal(document.getElementById('ageModal'));
    ageModal.show();
  });

  document.getElementById('saveAge').addEventListener('click', function () {
    const ageVal = document.getElementById('modalAge').value;
    const unit = document.getElementById('modalUnit').value;

    if (ageVal !== '') {
      const fullAge = `${ageVal} ${unit}`;
      document.getElementById('ageDisplay').value = fullAge;
      document.getElementById('age').value = fullAge;

      const modalEl = bootstrap.Modal.getInstance(document.getElementById('ageModal'));
      modalEl.hide();
    }
  });
</script>

<script>
document.getElementById('saveAge').addEventListener('click', function () {
    const ageValue = document.getElementById('modalAge').value;
    const unit = document.getElementById('modalUnit').value;
    if (ageValue) {
        document.getElementById('ageDisplay').value = `${ageValue} ${unit}`;
        document.getElementById('age').value = ageValue;
        document.getElementById('age_unit').value = unit;
        var modal = bootstrap.Modal.getInstance(document.getElementById('ageModal'));
        modal.hide();
    }
});
</script>




<?php include 'components/script.php'; ?>
</body>
</html>
