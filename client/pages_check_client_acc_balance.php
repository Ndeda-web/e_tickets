<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$client_id = $_SESSION['client_id'];

if (isset($_POST['submit_report'])) {
    $client_name = $_POST['client_name'];
    $acc_type = $_POST['acc_type'];
    $report_date = $_POST['report_date'];

    $query = "INSERT INTO patient_reports (client_name, acc_type, report_date) VALUES (?, ?, ?)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("sss", $client_name, $acc_type, $report_date);
    $stmt->execute();

    if (!empty($_POST['surgery_name'])) {
        $reported_by = $_POST['reported_by'];
        $special_report = $_POST['special_report'];

        foreach ($_POST['surgery_name'] as $i => $name) {
            $age = $_POST['surgery_age'][$i];
            $diagnosis = $_POST['surgery_diagnosis'][$i];
            $operation = $_POST['surgery_operation'][$i];
            $surgeon = $_POST['surgery_surgeon'][$i];
            $ward = $_POST['surgery_ward'][$i];

            $surgery_stmt = $mysqli->prepare("INSERT INTO surgical_reports 
                (client_name, acc_type, report_date, name, age, diagnosis, operation, surgeon, ward, reported_by, special_report) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $surgery_stmt->bind_param("ssssissssss", $client_name, $acc_type, $report_date, $name, $age, $diagnosis, $operation, $surgeon, $ward, $reported_by, $special_report);
            $surgery_stmt->execute();
        }
    }

    $success = "Surgical report submitted successfully.";
}

// Fetch surgeons where role includes 'surgeon'
$surgeons = [];
$surgeon_query = "SELECT id, name FROM surgeons WHERE LOWER(role) LIKE '%surgeon%'";
$result = $mysqli->query($surgeon_query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $surgeons[] = $row;
    }
}

// Build dropdown
ob_start();
foreach ($surgeons as $surgeon) {
    echo '<option value="' . htmlspecialchars($surgeon['name']) . '">' . htmlspecialchars($surgeon['name']) . '</option>';
}
$surgeonOptions = ob_get_clean();
?>

<!doctype html>
<html lang="en">
<?php include 'components/head.php'; ?>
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
                        <div class="card-header">
                            <h5 class="mb-0">Pending Surgeries</h5>
                        </div>
                        <div class="card-body">
                            <?php
                            $account_id = $_GET['account_id'];
                            $ret = "SELECT * FROM ib_bankaccounts WHERE account_id = ?";
                            $stmt = $mysqli->prepare($ret);
                            $stmt->bind_param('i', $account_id);
                            $stmt->execute();
                            $res = $stmt->get_result();
                            while ($row = $res->fetch_object()) {
                            ?>

                            <form method="post" id="surgicalForm">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <input type="text" readonly name="client_name" value="<?= $row->client_name ?>" class="form-control" required>
                                            <label>Nurse Name</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating form-floating-outline">
                                            <input type="text" readonly name="acc_type" value="<?= $row->acc_type ?>" class="form-control" required>
                                            <label>Account Type</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Date</label>
                                        <input type="date" name="report_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                </div>

                                <hr class="my-4">
                                <h5 class="mb-3">Pending Surgeries Report</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle text-center">
                                        <thead class="bg-light">
                                        <tr>
                                            <th>Name of Patient</th>
                                            <th>Age</th>
                                            <th>Diag/Oper</th>
                                            <th>Reason for Pend</th>
                                            <th>Surgeon</th>
                                            <th>Ward</th>
                                        </tr>
                                        </thead>
                                        <tbody id="surgery-table-body">
                                        <tr>
                                            <td><input type="text" name="surgery_name[]" class="form-control" required></td>
                                            <td><input type="number" name="surgery_age[]" class="form-control" min="0" required></td>
                                            <td><input type="text" name="surgery_diagnosis[]" class="form-control" required></td>
                                            <td><input type="text" name="surgery_operation[]" class="form-control" required></td>
                                            <td>
                                                <select name="surgery_surgeon[]" class="form-select" required>
                                                    <option value="">Select Surgeon</option>
                                                    <?= $surgeonOptions ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="surgery_ward[]" class="form-select" required>
                                                    <option value="">Select Ward</option>
                                                    <option value="ward 1">ward 1</option>
                                                    <option value="ward 2">ward 2</option>
                                                    <option value="ward 7 annex">ward 7 annex</option>
                                                    <option value="ward 7">ward 7</option>
                                                    <option value="ward 8">ward 8</option>
                                                    <option value="obama">obama</option>
                                                    <option value="HDU">HDU</option>
                                                    <option value="ICU">ICU</option>
                                                    <option value="CAS">CAS</option>
                                                    <option value="L/WD">L/WD</option>
                                                    <option value="P/NATAL">P/NATAL</option>
                                                    <option value="NBU">NBU</option>
                                                    <option value="ward 4">ward 4</option>
                                                    <option value="ward 9">ward 9</option>
                                                    <option value="neuro/ortho">neuro/ortho</option>
                                                    <option value="primecare">primecare</option>
                                                    <option value="renal">renal</option>
                                                    <option value="theatre">theatre</option>
                                                </select>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="addSurgeryRow()">+ Add Row</button>
                                </div>

                                <div class="mt-4">
                                    <div class="form-floating">
                                        <textarea class="form-control" name="special_report" style="height: 150px;"></textarea>
                                        <label>Special Report (free-text)</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <textarea class="form-control" name="reported_by" style="height: 100px;" required></textarea>
                                        <label>Reported by</label>
                                    </div>
                                </div>

                                <button type="button" id="confirmSubmit" class="btn btn-primary mt-3">Submit Report</button>
                                <input type="submit" name="submit_report" id="realSubmit" style="display: none;">
                            </form>

                            <script>
                                const surgeonOptions = `<?= $surgeonOptions ?>`;

                                function addSurgeryRow() {
                                    const row = `
<tr>
    <td><input type="text" name="surgery_name[]" class="form-control" required></td>
    <td><input type="number" name="surgery_age[]" class="form-control" min="0" required></td>
    <td><input type="text" name="surgery_diagnosis[]" class="form-control" required></td>
    <td><input type="text" name="surgery_operation[]" class="form-control" required></td>
    <td>
        <select name="surgery_surgeon[]" class="form-select" required>
            <option value="">Select Surgeon</option>
            ${surgeonOptions}
        </select>
    </td>
    <td>
        <select name="surgery_ward[]" class="form-select" required>
            <option value="">Select Ward</option>
            <option value="ward 1">ward 1</option>
            <option value="ward 2">ward 2</option>
            <option value="ward 7 annex">ward 7 annex</option>
            <option value="ward 7">ward 7</option>
            <option value="ward 8">ward 8</option>
            <option value="obama">obama</option>
            <option value="HDU">HDU</option>
            <option value="ICU">ICU</option>
            <option value="CAS">CAS</option>
            <option value="L/WD">L/WD</option>
            <option value="P/NATAL">P/NATAL</option>
            <option value="NBU">NBU</option>
            <option value="ward 4">ward 4</option>
            <option value="ward 9">ward 9</option>
            <option value="neuro/ortho">neuro/ortho</option>
            <option value="primecare">primecare</option>
            <option value="renal">renal</option>
            <option value="theatre">theatre</option>
        </select>
    </td>
</tr>`;
                                    document.getElementById('surgery-table-body').insertAdjacentHTML('beforeend', row);
                                }
                            </script>

                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-backdrop fade"></div>
        </div>
    </div>
</div>

<?php include 'components/script.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const confirmBtn = document.getElementById('confirmSubmit');
    const realSubmit = document.getElementById('realSubmit');

    confirmBtn.addEventListener('click', function () {
        Swal.fire({
            title: 'Submit Surgical Report?',
            text: 'Are you sure all data is correct?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Submit',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                realSubmit.click();
            }
        });
    });
});
</script>

<?php if (isset($success)): ?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: '<?= $success ?>',
        confirmButtonText: 'OK'
    });
});
</script>
<?php endif; ?>

</body>
</html>
