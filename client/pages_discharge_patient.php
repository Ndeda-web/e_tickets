<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Nairobi');

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

// AJAX: Patient Search
if (isset($_GET['ajax']) && $_GET['ajax'] === 'search' && isset($_GET['q'])) {
    $q = $_GET['q'];
    $results = [];

    if ($q !== '') {
        $stmt = $mysqli->prepare("SELECT id, client_name, op_ip_no, ward FROM register_patient 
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

// Form Submission
if (isset($_POST['submit_form'])) {
    $patient_id = $_POST['patient_id'] ?? '';
    $date_removed_from_ward = $_POST['date_removed_from_ward'] ?? '';

    $update = $mysqli->prepare("UPDATE register_patient SET date_removed_from_ward = ? WHERE id = ?");
    $update->bind_param("si", $date_removed_from_ward, $patient_id);

    if ($update->execute()) {
        $success = "Patient ward removal date updated successfully.";
    } else {
        $err = "Update failed: " . $update->error;
    }
    $update->close();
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
                                    <h5 class="mb-0">Update: Date Discharged From Ward</h5>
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
                                            <div class="col-md-4">
                                                <label class="form-label">Search Patient</label>
                                                <input type="text" id="patient_search" class="form-control"
                                                       placeholder="Type patient number..." list="patient_suggestions"
                                                       autocomplete="off" required>
                                                <datalist id="patient_suggestions"></datalist>
                                                <input type="hidden" name="patient_id" id="patient_id">
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label">Patient Name</label>
                                                <input type="text" id="patient_name" name="patient_name"
                                                       class="form-control" readonly>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label">Ward</label>
                                                <input type="text" id="patient_ward" name="patient_ward"
                                                       class="form-control" readonly>
                                            </div>
                                        </div>

                                        <div class="row mb-4">
                                            <div class="col-md-4">
                                                <label class="form-label">Date Admitted</label>
                                                <input type="text" id="date_admitted" class="form-control" readonly>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label">Date Discharged From Ward</label>
                                                <input type="date" name="date_removed_from_ward" id="date_removed_from_ward"
                                                       class="form-control"
                                                       value="<?php echo date('Y-m-d'); ?>" required>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label">Days in Ward</label>
                                                <input type="text" id="pds_display" class="form-control text-white fw-bold"
                                                       style="background-color: #0d6efd;" readonly>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end">
                                            <button type="submit" name="submit_form" class="btn btn-success px-4">
                                                Submit
                                            </button>
                                        </div>
                                    </form>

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
    const patientWardField = document.getElementById("patient_ward");
    const datalist = document.getElementById("patient_suggestions");
    const dateAdmittedField = document.getElementById("date_admitted");
    const removedInput = document.getElementById("date_removed_from_ward");
    const pdsField = document.getElementById("pds_display");
    const submitBtn = document.querySelector("button[name='submit_form']");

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
                            name: patient.client_name,
                            ward: patient.ward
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
            patientWardField.value = selected.ward;

            fetch('get_patient_admission_details.php?id=' + selected.id)
                .then(response => response.json())
                .then(data => {
                    const admittedDate = new Date(data.date_admitted);
                    dateAdmittedField.value = data.date_admitted;

                    if (data.date_removed_from_ward) {
                        removedInput.value = data.date_removed_from_ward;
                        removedInput.disabled = true;
                        submitBtn.disabled = true;

                        const removedDate = new Date(data.date_removed_from_ward);
                        const diffTime = removedDate - admittedDate;
                        const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));

                        let durationText = `${diffDays} day(s)`;
                        if (diffDays >= 365) {
                            const years = Math.floor(diffDays / 365);
                            durationText = `${years} year(s)`;
                        } else if (diffDays >= 30) {
                            const months = Math.floor(diffDays / 30);
                            durationText = `${months} month(s)`;
                        } else if (diffDays >= 7) {
                            const weeks = Math.floor(diffDays / 7);
                            durationText = `${weeks} week(s)`;
                        }

                        pdsField.value = `Already Discharged (${durationText})`;
                        pdsField.classList.remove("text-white");
                        pdsField.classList.add("text-danger");
                    } else {
                        removedInput.disabled = false;
                        submitBtn.disabled = false;

                        function updatePDS() {
                            const removedDate = new Date(removedInput.value);
                            if (!isNaN(admittedDate) && !isNaN(removedDate)) {
                                const diffTime = removedDate - admittedDate;
                                const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));

                                let pdsText = `${diffDays} day(s)`;
                                if (diffDays >= 365) {
                                    const years = Math.floor(diffDays / 365);
                                    pdsText = `${years} year(s)`;
                                } else if (diffDays >= 30) {
                                    const months = Math.floor(diffDays / 30);
                                    pdsText = `${months} month(s)`;
                                } else if (diffDays >= 7) {
                                    const weeks = Math.floor(diffDays / 7);
                                    pdsText = `${weeks} week(s)`;
                                }

                                pdsField.value = pdsText;
                                pdsField.classList.remove("text-danger");
                                pdsField.classList.add("text-white");
                            } else {
                                pdsField.value = "Invalid date(s)";
                            }
                        }

                        updatePDS();
                        removedInput.addEventListener("change", updatePDS);
                    }
                });
        } else {
            patientIdField.value = "";
            patientNameField.value = "";
            patientWardField.value = "";
            dateAdmittedField.value = "";
            removedInput.value = "";
            pdsField.value = "";
        }
    });
});
</script>

<?php include 'components/script.php'; ?>
</body>
</html>
