<?php
session_start();
date_default_timezone_set('Africa/Nairobi');

require_once 'conf/config.php';
require_once 'conf/checklogin.php';
require_once 'vendor/autoload.php';

use Dompdf\Dompdf;

check_login();

$start_date = $_POST['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? '';
$today_filter = isset($_POST['filter_today']);
$generated_date = date('Y-m-d');
$report_records = [];

$total_deaths = 0;
$sex_counts = ['Male' => 0, 'Female' => 0];
$ward_counts = [];

if (
    ($start_date && $end_date && (isset($_POST['filter']) || isset($_POST['export_csv']) || isset($_POST['export_pdf']))) ||
    $today_filter
) {
    if ($today_filter) {
        $stmt = $mysqli->prepare("SELECT * FROM mortality_review WHERE DATE(created_at) = CURDATE() ORDER BY created_at ASC");
    } else {
        $stmt = $mysqli->prepare("SELECT * FROM mortality_review WHERE DATE(created_at) BETWEEN ? AND ? ORDER BY created_at ASC");
        $stmt->bind_param('ss', $start_date, $end_date);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $report_records = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    $total_deaths = count($report_records);
    foreach ($report_records as $rec) {
        $sex = ucfirst(strtolower($rec['sex'] ?? 'Unknown'));
        $sex_counts[$sex] = ($sex_counts[$sex] ?? 0) + 1;
        $ward = $rec['ward'] ?? 'Unknown';
        $ward_counts[$ward] = ($ward_counts[$ward] ?? 0) + 1;
    }

    if (isset($_POST['export_csv'])) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="mortality_review_report.csv"');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Patient Name', 'Sex', 'Age', 'DFA', 'IP No', 'Ward', 'Date of Death', 'Diagnosis']);
        foreach ($report_records as $row) {
            fputcsv($output, [
                $row['patient_name'], $row['sex'], $row['age'], $row['dfa'],
                $row['ip_no'], $row['ward'], $row['dod'], $row['diagnosis']
            ]);
        }
        fputcsv($output, []);
        fputcsv($output, ['SUMMARY']);
        fputcsv($output, ['Total Deaths', $total_deaths]);
        foreach ($sex_counts as $key => $val) {
            fputcsv($output, ["Sex - $key", $val]);
        }
        foreach ($ward_counts as $key => $val) {
            fputcsv($output, ["Ward - $key", $val]);
        }
        fclose($output);
        exit;
    }

    if (isset($_POST['export_pdf'])) {
        ob_start(); ?>
        <style>
            body { font-family: Arial, sans-serif; font-size: 10px; }
            table { border-collapse: collapse; width: 100%; }
            th, td { border: 1px solid #000; padding: 3px; text-align: left; }
            h1, h3, p { text-align: center; margin: 5px 0; }
        </style>
        <h1>JOOTRH HOSPITAL</h1>
        <h3>MORTALITY REVIEW REPORT</h3>
        <p><strong>Date Range:</strong> <?= $today_filter ? 'Today ('. $generated_date .')' : htmlspecialchars($start_date) . ' to ' . htmlspecialchars($end_date) ?></p>
        <p><strong>Date Generated:</strong> <?= $generated_date ?></p>
        <table>
            <thead>
                <tr>
                    <th>Patient Name</th>
                    <th>Sex</th>
                    <th>Age</th>
                    <th>DFA</th>
                    <th>IP No</th>
                    <th>Ward</th>
                    <th>Date of Death</th>
                    <th>Diagnosis</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($report_records as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['patient_name']) ?></td>
                        <td><?= htmlspecialchars($row['sex']) ?></td>
                        <td><?= htmlspecialchars($row['age']) ?></td>
                        <td><?= htmlspecialchars($row['dfa']) ?></td>
                        <td><?= htmlspecialchars($row['ip_no']) ?></td>
                        <td><?= htmlspecialchars($row['ward']) ?></td>
                        <td><?= htmlspecialchars($row['dod']) ?></td>
                        <td><?= htmlspecialchars($row['diagnosis']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <br><h4>Summary</h4>
        <p><strong>Total Deaths:</strong> <?= $total_deaths ?></p>
        <p><strong>Deaths by Sex:</strong>
            <?php foreach ($sex_counts as $sex => $count): ?>
                <?= $sex ?>: <?= $count ?>&nbsp;&nbsp;
            <?php endforeach; ?>
        </p>
        <p><strong>Deaths by Ward:</strong>
            <?php foreach ($ward_counts as $ward => $count): ?>
                <?= $ward ?>: <?= $count ?>&nbsp;&nbsp;
            <?php endforeach; ?>
        </p>
        <?php
        $html = ob_get_clean();
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream("mortality_review_report.pdf", ["Attachment" => true]);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include("components/head.php"); ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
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
                    <h3 class="mb-4">Mortality Review Reports (MOH 364)</h3>

                    <form method="POST" class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" required value="<?= htmlspecialchars($start_date) ?>">
                        </div>
                        <div class="col-md-4">
                            <label>End Date</label>
                            <input type="date" name="end_date" class="form-control" required value="<?= htmlspecialchars($end_date) ?>">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" name="filter" class="btn btn-primary me-2">Filter</button>
                            <button type="submit" name="filter_today" class="btn btn-info me-2">Today</button>
                            <?php if ($report_records) { ?>
                                <button type="submit" name="export_csv" class="btn btn-success btn-sm me-2">Export CSV</button>
                                <button type="submit" name="export_pdf" class="btn btn-danger btn-sm me-2">Export PDF</button>
                            <?php } ?>
                            <button type="button" class="btn btn-secondary" onclick="window.print();">Print</button>
                        </div>
                    </form>

                    <?php if ($report_records): ?>
                        <div class="table-responsive print-area mb-4">
                            <table class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Patient Name</th>
                                        <th>Sex</th>
                                        <th>Age</th>
                                        <th>DFA</th>
                                        <th>IP No</th>
                                        <th>Ward</th>
                                        <th>Date of Death</th>
                                        <th>Diagnosis</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($report_records as $row): ?>
                                        <tr>
                                            <td>
                                                <a href="#" class="view-details" data-id="<?= $row['id'] ?>" title="View History">
                                                    <i class="bi bi-eye text-primary me-1"></i> <?= htmlspecialchars($row['patient_name']) ?>
                                                </a>
                                            </td>
                                            <td><?= htmlspecialchars($row['sex']) ?></td>
                                            <td><?= htmlspecialchars($row['age']) ?></td>
                                            <td><?= htmlspecialchars($row['dfa']) ?></td>
                                            <td><?= htmlspecialchars($row['ip_no']) ?></td>
                                            <td><?= htmlspecialchars($row['ward']) ?></td>
                                            <td><?= htmlspecialchars($row['dod']) ?></td>
                                            <td><?= htmlspecialchars($row['diagnosis']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header" data-bs-toggle="collapse" href="#summaryCollapse" style="cursor:pointer">
                                <strong>Summary (click to expand)</strong>
                            </div>
                            <div id="summaryCollapse" class="collapse">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4"><strong>Total Deaths:</strong> <?= $total_deaths ?></div>
                                        <div class="col-md-4">
                                            <strong>Deaths by Sex:</strong><br>
                                            <?php foreach ($sex_counts as $sex => $count): ?>
                                                <?= $sex ?>: <?= $count ?><br>
                                            <?php endforeach; ?>
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Deaths by Ward:</strong><br>
                                            <?php foreach ($ward_counts as $ward => $count): ?>
                                                <?= $ward ?>: <?= $count ?><br>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php elseif (isset($_POST['filter']) || $today_filter): ?>
                        <div class="alert alert-info">No records found for the selected date range.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="patientModal" tabindex="-1" aria-labelledby="patientModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="patientModalLabel">Patient Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="patientDetails">
        <!-- Loaded dynamically -->
      </div>
    </div>
  </div>
</div>

<style>
@media print {
    body * { visibility: hidden; }
    .print-area, .print-area * { visibility: visible; }
    .print-area { position: absolute; top: 0; left: 0; width: 100%; }
    form, button, .card, .modal { display: none !important; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.view-details').forEach(el => {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            const id = this.dataset.id;
            fetch('get_patient_death_details.php?id=' + id)
                .then(res => res.text())
                .then(data => {
                    document.getElementById('patientDetails').innerHTML = data;
                    new bootstrap.Modal(document.getElementById('patientModal')).show();
                });
        });
    });

    // Activate tooltips (optional if needed elsewhere)
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.forEach(function (el) {
        new bootstrap.Tooltip(el);
    });
});
</script>

<?php include 'components/script.php'; ?>
</body>
</html>
