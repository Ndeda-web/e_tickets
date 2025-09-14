<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

// ✅ Fetch ward names dynamically from the DB
$wards = [];
$result = $mysqli->query("SELECT DISTINCT ward FROM ward_bed_capacity ORDER BY ward ASC");
while ($row = $result->fetch_assoc()) {
    $wards[] = $row['ward'];
}

// Metrics for each ward
$metrics = ['b_capacity', 'pts', 'caretakers', 'discharges', 'discharge_in', 'abscondees', 'onco_pts', 'deaths', 'oxygen_therapy', 'ngt', 'pending_surgeries'];

// Nurse info
$account_id = $_GET['account_id'] ?? null;
$client_name = '';
$acc_type = '';

if ($account_id) {
    $stmt = $mysqli->prepare("SELECT client_name, acc_type FROM ib_bankaccounts WHERE account_id = ?");
    if ($stmt) {
        $stmt->bind_param('i', $account_id);
        $stmt->execute();
        $stmt->bind_result($client_name, $acc_type);
        $stmt->fetch();
        $stmt->close();
    }
}

// Set default date
$report_date = $_POST['report_date'] ?? date('Y-m-d');

// Get bed capacities
$bed_capacities = [];
$stmt = $mysqli->prepare("SELECT ward, b_capacity FROM ward_bed_capacity");
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $bed_capacities[strtolower($row['ward'])] = $row['b_capacity'];
    }
    $stmt->close();
}

// Handle submission
if (isset($_POST['submit_ward_stats'])) {
    $report_date = $_POST['report_date'];
    $client_name = $_POST['client_name'];
    $acc_type = $_POST['acc_type'];

    foreach ($wards as $ward) {
        $data = [];
        foreach ($metrics as $metric) {
            $key = strtolower(str_replace([' ', '/'], ['_', '_'], $ward)) . '_' . $metric;
            $data[$metric] = $_POST[$key] ?? 0;
        }

        $ward_key = strtolower($ward);
        $bed_capacity = $bed_capacities[$ward_key] ?? 0;

        $stmt = $mysqli->prepare("INSERT INTO ward_daily_stats 
            (report_date, ward, client_name, acc_type, bed_capacity, no_of_pts, caretakers, discharges, discharge_in, abscondees, oncology_pts, deaths, oxygen_therapy, ngt, pending_surgeries)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        if ($stmt) {
            $stmt->bind_param("ssssiiiiiiiiiii",
                $report_date, $ward, $client_name, $acc_type,
                $bed_capacity, $data['pts'], $data['caretakers'],
                $data['discharges'], $data['discharge_in'], $data['abscondees'],
                $data['onco_pts'], $data['deaths'], $data['oxygen_therapy'],
                $data['ngt'], $data['pending_surgeries']
            );
            $stmt->execute();
            $stmt->close();
        }
    }

    $success = "Ward statistics submitted successfully.";
}
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr"
      data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template-free">

<?php include 'components/head.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.uniform-input {
    min-width: 70px;
    height: 38px;
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
    text-align: center;
}
@media screen and (max-width: 768px) {
    .uniform-input {
        min-width: 55px;
        font-size: 0.75rem;
    }
}
</style>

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
                                    <h5 class="mb-0">Ward Daily Statistics Report</h5>
                                </div>
                                <div class="card-body">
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

                                    <form method="post">
                                        <div class="row g-4">
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" readonly name="client_name"
                                                           value="<?= htmlspecialchars($client_name) ?>" class="form-control" required>
                                                    <label>Nurse Name</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" readonly name="acc_type"
                                                           value="<?= htmlspecialchars($acc_type) ?>" class="form-control" required>
                                                    <label>Account Type</label>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <label class="form-label">Date</label>
                                                <input type="date" name="report_date" class="form-control"
                                                       value="<?= htmlspecialchars($report_date) ?>" required
                                                       onchange="this.form.submit()">
                                            </div>
                                        </div>

                                        <div class="table-responsive mt-4">
                                            <table class="table table-bordered text-center align-middle small">
                                                <thead class="bg-light">
                                                <tr>
                                                    <th>Ward</th>
                                                    <?php foreach ($metrics as $metric): ?>
                                                        <th><?= ucwords(str_replace('_', ' ', $metric)) ?></th>
                                                    <?php endforeach; ?>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php foreach ($wards as $ward): ?>
                                                    <tr>
                                                        <td><strong><?= strtoupper($ward) ?></strong></td>
                                                        <?php foreach ($metrics as $metric):
                                                            $input_name = strtolower(str_replace([' ', '/'], ['_', '_'], $ward)) . '_' . $metric;
                                                            $default_value = ($metric === 'b_capacity') ? ($bed_capacities[strtolower($ward)] ?? '') : '';
                                                        ?>
                                                            <td>
                                                                <input type="number"
                                                                       name="<?= $input_name ?>"
                                                                       class="form-control uniform-input"
                                                                       min="0"
                                                                       value="<?= htmlspecialchars($default_value) ?>"
                                                                       <?= $metric === 'b_capacity' ? 'readonly' : '' ?>
                                                                       required>
                                                            </td>
                                                        <?php endforeach; ?>
                                                    </tr>
                                                <?php endforeach; ?>

                                                <tr class="table-secondary fw-bold">
                                                    <td>Total</td>
                                                    <?php foreach ($metrics as $metric): ?>
                                                        <td><span id="total_<?= $metric ?>">0</span></td>
                                                    <?php endforeach; ?>
                                                </tr>

                                                </tbody>
                                            </table>
                                        </div>

                                        <button type="button" id="confirmSubmit" class="btn btn-primary mt-3">Submit Statistics</button>
                                        <input type="submit" name="submit_ward_stats" id="realSubmit" style="display:none;">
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
document.addEventListener('DOMContentLoaded', () => {
    const metrics = <?= json_encode($metrics) ?>;

    function updateTotals() {
        const totals = {};
        metrics.forEach(metric => totals[metric] = 0);

        document.querySelectorAll('tbody tr').forEach(row => {
            const inputs = row.querySelectorAll('input[type="number"]');
            inputs.forEach(input => {
                metrics.forEach(metric => {
                    if (input.name.endsWith('_' + metric)) {
                        const val = parseInt(input.value) || 0;
                        totals[metric] += val;
                    }
                });
            });
        });

        metrics.forEach(metric => {
            const cell = document.getElementById('total_' + metric);
            if (cell) cell.textContent = totals[metric];
        });
    }

    updateTotals();

    document.querySelectorAll('input[type="number"]').forEach(input => {
        input.addEventListener('input', updateTotals);
    });

    document.getElementById("confirmSubmit").addEventListener("click", function () {
        let summary = "";
        metrics.forEach(metric => {
            const total = document.getElementById("total_" + metric)?.textContent || "0";
            summary += `${metric.replace(/_/g, ' ')}: <b>${total}</b><br>`;
        });

        Swal.fire({
            title: 'Submit Ward Statistics?',
            html: summary,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Submit',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById("realSubmit").click();
            }
        });
    });
});
</script>

<?php include 'components/script.php'; ?>
</body>
</html>
