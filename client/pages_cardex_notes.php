<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Nairobi');  // Set PHP default timezone

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

// AJAX: Search Patient (Exclude discharged patients)
if (isset($_GET['ajax']) && $_GET['ajax'] === 'search' && isset($_GET['q'])) {
    $q = $_GET['q'];
    $results = [];

    if ($q !== '') {
        $stmt = $mysqli->prepare("SELECT id, client_name, op_ip_no FROM register_patient 
                                  WHERE op_ip_no LIKE CONCAT('%', ?) 
                                  AND date_discharged IS NULL
                                  ORDER BY client_name ASC LIMIT 10");
        $stmt->bind_param("s", $q);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $results[] = $row;
        }
        $stmt->close();
    }

    header('Content-Type: application/json');
    echo json_encode($results);
    exit;
}

// AJAX: Get Notes
if (isset($_GET['ajax']) && $_GET['ajax'] === 'get_notes' && isset($_GET['patient_id'])) {
    $patient_id = $_GET['patient_id'];
    $stmt = $mysqli->prepare("SELECT entry_date, psychosocial_assessment, plan_of_care, created_by 
                              FROM psychosocial_notes 
                              WHERE patient_id = ? 
                              ORDER BY entry_date DESC");
    $stmt->bind_param("s", $patient_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $notes = [];

    while ($row = $res->fetch_assoc()) {
        $notes[] = $row;
    }

    $stmt->close();
    header('Content-Type: application/json');
    echo json_encode($notes);
    exit;
}

// Form Submission
if (isset($_POST['submit_form'])) {
    $patient_id = $_POST['patient_id'] ?? '';
    $entry_date = $_POST['entry_date'] ?? '';
    $psychosocial_assessment = $_POST['psychosocial_assessment'] ?? '';
    $plan_of_care = $_POST['plan_of_care'] ?? '';
    $created_by = $_SESSION['name'] ?? 'Unknown';

    $query = "INSERT INTO psychosocial_notes 
              (patient_id, entry_date, psychosocial_assessment, plan_of_care, created_by)
              VALUES (?, ?, ?, ?, ?)";

    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('sssss', $patient_id, $entry_date, $psychosocial_assessment, $plan_of_care, $created_by);

    if ($stmt->execute()) {
        $success = "Psychosocial notes submitted successfully.";
    } else {
        $err = "Submission failed: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr">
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
                    <div class="row">
                        <div class="col-xl">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Medical Social Assessment & Plan of Care</h5>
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
                                        <div class="row mb-4">
                                            <div class="col-md-6">
                                                <label class="form-label">Search Patient</label>
                                                <input type="text" id="patient_search" class="form-control"
                                                       placeholder="Type patient number..." list="patient_suggestions"
                                                       autocomplete="off" required>
                                                <datalist id="patient_suggestions"></datalist>
                                                <input type="hidden" name="patient_id" id="patient_id">
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label">Patient Name</label>
                                                <input type="text" id="patient_name" name="patient_name"
                                                       class="form-control" readonly>
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label">Date</label>
                                                <input type="date" name="entry_date" class="form-control"
                                                       value="<?php echo date('Y-m-d'); ?>" required>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <label class="form-label">Medical Social Assessment</label>
                                            <textarea name="psychosocial_assessment" class="form-control" rows="5" required></textarea>
                                        </div>

                                        <div class="mb-4">
                                            <label class="form-label">Plan of Care</label>
                                            <textarea name="plan_of_care" class="form-control" rows="5" required></textarea>
                                        </div>

                                        <div class="d-flex justify-content-end">
                                            <button type="submit" name="submit_form" class="btn btn-success px-4">
                                                Submit
                                            </button>
                                        </div>
                                    </form>

                                    <hr class="my-4">

                                    <h6>Previous Notes</h6>
                                    <div id="previous_notes_container"></div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-backdrop fade"></div>
            </div>
        </div>
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("patient_search");
    const patientIdField = document.getElementById("patient_id");
    const patientNameField = document.getElementById("patient_name");
    const datalist = document.getElementById("patient_suggestions");
    const notesContainer = document.getElementById("previous_notes_container");

    function formatDateTimeLocal(dateTimeString) {
        const [datePart, timePart] = dateTimeString.split(' ');
        if (!datePart || !timePart) return dateTimeString;
        const [year, month, day] = datePart.split('-');
        const [hour, minute, second] = timePart.split(':');
        return `${day}/${month}/${year}, ${hour}:${minute}:${second}`;
    }

    let debounceTimeout = null;
    let suggestionMap = {};

    searchInput.addEventListener("input", function () {
        clearTimeout(debounceTimeout);
        const query = searchInput.value.trim();

        if (query.length < 2) {
            datalist.innerHTML = "";
            return;
        }

        debounceTimeout = setTimeout(() => {
            fetch("?ajax=search&q=" + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    datalist.innerHTML = "";
                    suggestionMap = {};

                    data.forEach(patient => {
                        const label = `${patient.op_ip_no} - ${patient.client_name}`;
                        const option = document.createElement("option");
                        option.value = label;
                        datalist.appendChild(option);

                        suggestionMap[label] = {
                            id: patient.id,
                            name: patient.client_name
                        };
                    });
                });
        }, 300);
    });

    searchInput.addEventListener("change", function () {
        const selected = suggestionMap[searchInput.value];
        if (selected) {
            patientIdField.value = selected.id;
            patientNameField.value = selected.name;

            fetch("?ajax=get_notes&patient_id=" + selected.id)
                .then(res => res.json())
                .then(notes => {
                    notesContainer.innerHTML = "";

                    if (notes.length === 0) {
                        notesContainer.innerHTML = "<p class='text-muted'>No previous notes found.</p>";
                        return;
                    }

                    notes.forEach(note => {
                        const div = document.createElement("div");
                        div.className = "border p-3 mb-3 rounded bg-light";

                        const formattedDate = formatDateTimeLocal(note.entry_date);

                        div.innerHTML = `
                            <p><strong>Date:</strong> ${formattedDate}</p>
                            <p><strong>Medical Social Worker:</strong> ${note.created_by}</p>
                            <p><strong>Medical Social Assessment:</strong><br>${note.psychosocial_assessment.replace(/\n/g, "<br>")}</p>
                            <p><strong>Plan of Care:</strong><br>${note.plan_of_care.replace(/\n/g, "<br>")}</p>
                        `;

                        notesContainer.appendChild(div);
                    });
                });

        } else {
            patientIdField.value = "";
            patientNameField.value = "";
            notesContainer.innerHTML = "";
        }
    });
});
</script>

<?php include 'components/script.php'; ?>
</body>
</html>
