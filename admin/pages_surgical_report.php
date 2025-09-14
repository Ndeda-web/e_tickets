<?php
session_start();
date_default_timezone_set('Africa/Nairobi');

include('conf/config.php');
include('conf/checklogin.php');
check_login();

use Dompdf\Dompdf;
require_once 'vendor/autoload.php';

$start_date = $_POST['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? '';
$report_records = [];
$summary = [];

if (($start_date && $end_date) && (isset($_POST['filter']) || isset($_POST['export_csv']) || isset($_POST['export_pdf']))) {
    $query = "
        SELECT *
        FROM surgical_reports
        WHERE report_date BETWEEN ? AND ?
        ORDER BY report_date DESC
    ";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('ss', $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $report_records[] = $row;
    }
    $stmt->close();

    if ($report_records) {
        $genders = array_column($report_records, 'gender');
        $gender_counts = array_count_values(array_map('strtolower', $genders));

        $surgeon_counts = array_count_values(array_column($report_records, 'surgeon'));
        arsort($surgeon_counts);
        $most_pending_surgeon = key($surgeon_counts);

        $operation_counts = array_count_values(array_column($report_records, 'operation'));
        arsort($operation_counts);
        $most_common_pending_reason = key($operation_counts);

        $diagnosis_counts = array_count_values(array_column($report_records, 'diagnosis'));
        arsort($diagnosis_counts);
        $most_common_diagnosis = key($diagnosis_counts);

        $summary = [
            'total_reports' => count($report_records),
            'unique_surgeons' => count(array_unique(array_column($report_records, 'surgeon'))),
            'unique_operations' => count(array_unique(array_column($report_records, 'operation'))),
            'most_common_operation' => $most_common_diagnosis,
            'most_common_pending_reason' => $most_common_pending_reason,
            'most_pending_surgeon' => $most_pending_surgeon,
            'male_patients' => $gender_counts['male'] ?? 0,
            'female_patients' => $gender_counts['female'] ?? 0,
        ];
    }
}

// Export to PDF
if (isset($_POST['export_pdf']) && $report_records) {
    $generated_date = date('Y-m-d H:i:s');

    // Count pending surgeries per surgeon per day
    $surgeon_day_counts = [];
    foreach ($report_records as $r) {
        $key = $r['surgeon'] . '|' . $r['report_date'];
        if (!isset($surgeon_day_counts[$key])) {
            $surgeon_day_counts[$key] = 0;
        }
        $surgeon_day_counts[$key]++;
    }

    $html = '
<style>
    h1, h3, p { text-align: center; margin: 0; padding: 0; }
    h1 { font-size: 20px; margin-bottom: 5px; }
    h3 { font-size: 16px; margin-bottom: 5px; }
    table { font-size: 12px; border-collapse: collapse; width: 100%; margin-top: 20px; }
    th, td { border: 1px solid #000; padding: 4px; }
    @page { margin: 100px 50px 60px 50px; }
    footer { position: fixed; bottom: -40px; left: 0; right: 0; height: 30px; text-align: center; font-size: 12px; }
    .watermark {
        position: fixed;
        top: 35%;
        left: 25%;
        width: 50%;
        text-align: center;
        opacity: 0.1;
        font-size: 50px;
        transform: rotate(-30deg);
        z-index: -1;
    }
    .alert-flag {
        color: red;
        font-weight: bold;
    }
</style>
<html><body>
<div class="watermark">JOOTRH Pending Surgeries</div>
<h1>JOOTRH HOSPITAL</h1>
<h3>PENDING SURGICAL REPORTS</h3>
<p><strong>Date Range:</strong> ' . htmlspecialchars($start_date) . ' to ' . htmlspecialchars($end_date) . '</p>
<p><strong>Generated:</strong> ' . $generated_date . '</p>
<div style="margin-top:10px;">
    <h4>Summary</h4>
    <ul>
        <li><strong>Total Pending Surgeries:</strong> ' . $summary['total_reports'] . '</li>
        <li><strong>Surgeon With Most Pending Surgeries:</strong> ' . htmlspecialchars($summary['most_pending_surgeon']) . '</li>
        <li><strong>Most Common Reason for Pending:</strong> ' . htmlspecialchars($summary['most_common_pending_reason']) . '</li>
        <li><strong>Most Common Diagnosis/Operation:</strong> ' . htmlspecialchars($summary['most_common_operation']) . '</li>
    </ul>
</div>
<table>
    <thead>
        <tr>
            <th>#</th><th>Date</th><th>Nurse Name</th><th>Account Type</th><th>Patient Name</th>
            <th>Age</th><th>Diagnosis</th><th>Reason for Pending</th><th>Surgeon</th><th>Ward</th>
            <th>Special Report</th><th>Reported By</th><th>Created At</th>
        </tr>
    </thead><tbody>';

    $i = 1;
    foreach ($report_records as $row) {
        $key = $row['surgeon'] . '|' . $row['report_date'];
        $flag = ($surgeon_day_counts[$key] >= 2) ? ' <span class="alert-flag">???</span>' : '';

        $html .= '<tr>
            <td>' . $i++ . '</td>
            <td>' . htmlspecialchars($row['report_date']) . '</td>
            <td>' . htmlspecialchars($row['client_name']) . '</td>
            <td>' . htmlspecialchars($row['acc_type']) . '</td>
            <td>' . htmlspecialchars($row['name']) . '</td>
            <td>' . htmlspecialchars($row['age']) . '</td>
            <td>' . htmlspecialchars($row['diagnosis']) . '</td>
            <td>' . htmlspecialchars($row['operation']) . '</td>
            <td>' . htmlspecialchars($row['surgeon']) . $flag . '</td>
            <td>' . htmlspecialchars($row['ward']) . '</td>
            <td>' . htmlspecialchars($row['special_report']) . '</td>
            <td>' . htmlspecialchars($row['reported_by']) . '</td>
            <td>' . htmlspecialchars($row['created_at']) . '</td>
        </tr>';
    }

    $html .= '</tbody></table>
    <div style="margin-top:20px; font-size:12px;">
        <strong>Legend:</strong>
        <ul>
            <li><span style="color:red; font-weight:bold;">???</span> — Surgeon has 2 or more pending surgeries on the same day. Requires administrative review.</li>
        </ul>
    </div>
<footer><script type="text/php">
    if (isset($pdf)) {
        $pdf->page_script("if ($PAGE_COUNT > 1) {
            $font = $fontMetrics->get_font(\'Helvetica\', \'normal\');
            $size = 10;
            $pdf->text(270, 820, \'Page \' . $PAGE_NUM . \' of \' . $PAGE_COUNT, $font, $size);
        }");
    }
</script></footer>
</body></html>';

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("surgical_report_{$start_date}_to_{$end_date}.pdf");
    exit;
}
?>




<!DOCTYPE html>
<html lang="en">
<?php include("components/head.php"); ?>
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
                    <h3>Pending Surgeries Report</h3>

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
                            <?php if ($report_records) { ?>
                                <button type="submit" name="export_csv" class="btn btn-success btn-sm me-2">Export CSV</button>
                                <button type="submit" name="export_pdf" class="btn btn-danger btn-sm me-2">Export PDF</button>
                            <?php } ?>
                            <button type="button" class="btn btn-secondary" onclick="window.print();">Print</button>
                        </div>
                    </form>

                    <?php if ($report_records) { ?>
                    <div class="table-responsive print-area mb-4">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th><th>Date</th><th>Client Name</th><th>Account Type</th><th>Patient Name</th>
                                    <th>Age</th><th>Diagnosis</th><th>Reason for Pending</th><th>Surgeon</th><th>Ward</th>
                                    <th>Reported By</th><th>Special Report</th><th>Created At</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                foreach ($report_records as $row) {
                                    echo "<tr>
                                        <td>{$i}</td>
                                        <td>{$row['report_date']}</td>
                                        <td>" . htmlspecialchars($row['client_name']) . "</td>
                                        <td>" . htmlspecialchars($row['acc_type']) . "</td>
                                        <td>" . htmlspecialchars($row['name']) . "</td>
                                        <td>" . htmlspecialchars($row['age']) . "</td>
                                        <td>" . htmlspecialchars($row['diagnosis']) . "</td>
                                        <td>" . htmlspecialchars($row['operation']) . "</td>
                                        <td>" . htmlspecialchars($row['surgeon']) . "</td>
                                        <td>" . htmlspecialchars($row['ward']) . "</td>
                                        <td>" . htmlspecialchars($row['reported_by']) . "</td>
                                        <td>" . htmlspecialchars($row['special_report']) . "</td>
                                        <td>{$row['created_at']}</td>
                                    </tr>";
                                    $i++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Summary</h5>
                            <ul>
                                <li><strong>Total Pending Surgeries:</strong> <?= $summary['total_reports'] ?></li>
                                <li><strong>Most Common Operation:</strong> <?= htmlspecialchars($summary['most_common_operation']) ?></li>
                            </ul>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <canvas id="operationsChart"></canvas>
                        </div>
                        <div class="col-md-6">
                            <canvas id="wardChart"></canvas>
                        </div>
                    </div>
                    <?php } elseif (isset($_POST['filter'])) { ?>
                        <div class="alert alert-info">No surgical reports found for the selected date range.</div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    body * { visibility: hidden; }
    .print-area, .print-area * { visibility: visible; }
    .print-area { position: absolute; top: 0; left: 0; width: 100%; }
    form, button, .card, canvas { display: none !important; }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php if ($report_records): ?>
<script>
    const operationData = <?= json_encode(array_count_values(array_column($report_records, 'operation'))) ?>;
    const wardData = <?= json_encode(array_count_values(array_column($report_records, 'ward'))) ?>;

    new Chart(document.getElementById('operationsChart'), {
        type: 'bar',
        data: {
            labels: Object.keys(operationData),
            datasets: [{
                label: 'Operations',
                data: Object.values(operationData),
                backgroundColor: 'rgba(54, 162, 235, 0.7)'
            }]
        },
        options: {
            responsive: true,
            plugins: { title: { display: true, text: 'Operation Frequency' } }
        }
    });

    new Chart(document.getElementById('wardChart'), {
        type: 'pie',
        data: {
            labels: Object.keys(wardData),
            datasets: [{
                label: 'Ward Distribution',
                data: Object.values(wardData),
                backgroundColor: [
                    '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0',
                    '#9966FF', '#FF9F40', '#8BC34A', '#E91E63'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: { title: { display: true, text: 'Ward Distribution' } }
        }
    });
</script>
<?php endif; ?>

<?php include 'components/script.php'; ?>
</body>
</html>
