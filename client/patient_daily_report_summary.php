<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Nairobi');
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

$success = $error = "";

// Fetch departments
$departments = [];
$dept_query = $mysqli->query("SELECT id, name FROM departments ORDER BY name ASC");
while ($row = $dept_query->fetch_assoc()) {
    $departments[] = $row;
}

// Get logged-in user's name
$reported_by = $_SESSION['name'] ?? 'Unknown';

// Handle form submission
if (isset($_POST['submit_summary'])) {
    $month = $_POST['month'];
    $year = $_POST['year'];

    if (!empty($_POST['booked_patients'])) {
        foreach ($_POST['booked_patients'] as $index => $booked) {
            $clinic = $_POST['daily_clinic'][$index] ?? '';
            $visited = $_POST['visited_booked'][$index] ?? 0;
            $new = $_POST['new_visits'][$index] ?? 0;
            $not_booked = $_POST['not_booked'][$index] ?? 0;
            $seen = $_POST['total_seen'][$index] ?? 0;
            $not_seen = $_POST['total_not_seen'][$index] ?? 0;

            $stmt = $mysqli->prepare("INSERT INTO out_patient_daily_summary 
                (clinic, month, year, booked_patients, visited_booked, new_visits, not_booked, total_seen, total_not_seen, reported_by)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('sssiiiiiis', $clinic, $month, $year, $booked, $visited, $new, $not_booked, $seen, $not_seen, $reported_by);
            $stmt->execute();
        }
    }

    if (!empty($_POST['rebooked_date'])) {
        foreach ($_POST['rebooked_date'] as $i => $date) {
            if (!$date) continue;
            $r_clinic = $_POST['rebooked_clinic'][$i] ?? '';
            $r_total = $_POST['rebooked_total'][$i] ?? 0;
            $r_reason = $_POST['rebooked_reason'][$i] ?? '';

            $stmt = $mysqli->prepare("INSERT INTO out_patient_rebooked 
                (date, clinic, total, reason, reported_by)
                VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param('ssiss', $date, $r_clinic, $r_total, $r_reason, $reported_by);
            $stmt->execute();
        }
    }

    $success = "Summary saved successfully!";
}
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr">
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
                    <div class="row">
                        <div class="col-xl">
                            <div class="card mb-4">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Out-Patient Daily Report Summary</h5>
                                </div>
                                <div class="card-body">
                                    <form method="post">
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label">Month</label>
                                                <input type="month" name="month" class="form-control" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Year</label>
                                                <input type="number" name="year" class="form-control" value="<?php echo date('Y'); ?>" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label>Reported By</label>
                                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($reported_by); ?>" readonly>
                                            </div>
                                        </div>

                                        <h6 class="mt-4">Daily Summary</h6>
                                        <div class="table-responsive">
                                            <table class="table table-bordered" id="daily-summary-table">
                                                <thead>
                                                <tr>
                                                    <th>Clinic</th>
                                                    <th>Booked Patients</th>
                                                    <th>Visited (Booked)</th>
                                                    <th>New Visits</th>
                                                    <th>Not Booked but Visited</th>
                                                    <th>Total Seen</th>
                                                    <th>Total Not Seen</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr>
                                                    <td>
                                                        <select name="daily_clinic[]" class="form-control" required>
                                                            <option value="">-- Select --</option>
                                                            <?php foreach ($departments as $dept): ?>
                                                                <option value="<?php echo htmlspecialchars($dept['name']); ?>">
                                                                    <?php echo htmlspecialchars($dept['name']); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </td>
                                                    <td><input type="number" name="booked_patients[]" class="form-control"></td>
                                                    <td><input type="number" name="visited_booked[]" class="form-control"></td>
                                                    <td><input type="number" name="new_visits[]" class="form-control"></td>
                                                    <td><input type="number" name="not_booked[]" class="form-control"></td>
                                                    <td><input type="number" name="total_seen[]" class="form-control"></td>
                                                    <td><input type="number" name="total_not_seen[]" class="form-control"></td>
                                                    <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">Remove</button></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addDailyRow()">Add Row</button>
                                        </div>

                                        <h6 class="mt-4">Rebooked Patients</h6>
                                        <div class="table-responsive">
                                            <table class="table table-bordered" id="rebooked-table">
                                                <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Clinic</th>
                                                    <th>Total</th>
                                                    <th>Reason for Scheduling</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr>
                                                    <td><input type="date" name="rebooked_date[]" class="form-control"></td>
                                                    <td>
                                                        <select name="rebooked_clinic[]" class="form-control" required>
                                                            <option value="">-- Select --</option>
                                                            <?php foreach ($departments as $dept): ?>
                                                                <option value="<?php echo htmlspecialchars($dept['name']); ?>">
                                                                    <?php echo htmlspecialchars($dept['name']); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </td>
                                                    <td><input type="number" name="rebooked_total[]" class="form-control"></td>
                                                    <td><input type="text" name="rebooked_reason[]" class="form-control"></td>
                                                    <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">Remove</button></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addRebookedRow()">Add Row</button>
                                        </div>

                                        <div class="d-flex justify-content-end mt-4">
                                            <button type="submit" name="submit_summary" class="btn btn-success px-4">
                                                Submit Summary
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
    </div>
</div>

<!-- SweetAlert2 -->
<?php if ($success): ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?php echo $success; ?>',
            confirmButtonColor: '#3085d6',
            timer: 3000,
            timerProgressBar: true
        });
    });
</script>
<?php endif; ?>

<script>
function removeRow(button) {
    button.closest("tr").remove();
}

function addDailyRow() {
    const table = document.querySelector("#daily-summary-table tbody");
    const row = document.createElement("tr");
    row.innerHTML = `
        <td>
            <select name="daily_clinic[]" class="form-control" required>
                <option value="">-- Select --</option>
                <?php foreach ($departments as $dept): ?>
                    <option value="<?php echo htmlspecialchars($dept['name']); ?>">
                        <?php echo htmlspecialchars($dept['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </td>
        <td><input type="number" name="booked_patients[]" class="form-control"></td>
        <td><input type="number" name="visited_booked[]" class="form-control"></td>
        <td><input type="number" name="new_visits[]" class="form-control"></td>
        <td><input type="number" name="not_booked[]" class="form-control"></td>
        <td><input type="number" name="total_seen[]" class="form-control"></td>
        <td><input type="number" name="total_not_seen[]" class="form-control"></td>
        <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">Remove</button></td>
    `;
    table.appendChild(row);
}

function addRebookedRow() {
    const table = document.querySelector("#rebooked-table tbody");
    const row = document.createElement("tr");
    row.innerHTML = `
        <td><input type="date" name="rebooked_date[]" class="form-control"></td>
        <td>
            <select name="rebooked_clinic[]" class="form-control" required>
                <option value="">-- Select --</option>
                <?php foreach ($departments as $dept): ?>
                    <option value="<?php echo htmlspecialchars($dept['name']); ?>">
                        <?php echo htmlspecialchars($dept['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </td>
        <td><input type="number" name="rebooked_total[]" class="form-control"></td>
        <td><input type="text" name="rebooked_reason[]" class="form-control"></td>
        <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">Remove</button></td>
    `;
    table.appendChild(row);
}
</script>

<?php include 'components/script.php'; ?>
</body>
</html>
