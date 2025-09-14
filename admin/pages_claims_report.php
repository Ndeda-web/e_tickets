<?php
session_start();
date_default_timezone_set('Africa/Nairobi');

include('conf/config.php');
include('conf/checklogin.php');
check_login();

use Dompdf\Dompdf;
require_once 'vendor/autoload.php';

$sha_fields = include('sha_fields.php');

$start_date = $_POST['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? '';
$report_records = [];

if (($start_date && $end_date) && (isset($_POST['filter']) || isset($_POST['export_csv']) || isset($_POST['export_pdf']))) {
    $query = "SELECT * FROM sha_claims WHERE entry_date BETWEEN ? AND ? ORDER BY entry_date DESC";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('ss', $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $row['claim_data'] = json_decode($row['claim_data'], true);
        $report_records[] = $row;
    }
    $stmt->close();
}

// CSV Export
if (isset($_POST['export_csv'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename=sha_claims_report.csv');
    $output = fopen('php://output', 'w');

    $headers = ['Date'];
    foreach ($sha_fields as $field) $headers[] = $field;
    $headers[] = 'Grand Total';
    $headers[] = 'Emergency Cases';
    $headers[] = 'Reported By';
    fputcsv($output, $headers);

    foreach ($report_records as $row) {
        $line = [ $row['entry_date'] ];
        foreach (array_keys($sha_fields) as $i) {
            $line[] = $row['claim_data'][$i] ?? 0;
        }
        $line[] = $row['grand_total'];
        $line[] = $row['emergency_cases'];
        $line[] = $row['created_by'];
        fputcsv($output, $line);
    }
    fclose($output);
    exit;
}

// PDF Export
if (isset($_POST['export_pdf'])) {
    $html = '<h2>SHA Claims Breakdown Report</h2>';
    foreach ($report_records as $row) {
        $html .= '<table border="1" cellpadding="5" cellspacing="0" width="100%" style="margin-bottom: 20px;">';
        $html .= '<tr><th colspan="2" style="background:#f2f2f2;">Claim Entry - ' . htmlspecialchars($row['entry_date']) . '</th></tr>';
        foreach ($sha_fields as $index => $label) {
            $val = $row['claim_data'][$index] ?? 0;
            $html .= "<tr><td><strong>" . htmlspecialchars($label) . "</strong></td><td>$val</td></tr>";
        }
        $html .= '<tr><td><strong>Grand Total</strong></td><td>' . $row['grand_total'] . '</td></tr>';
        $html .= '<tr><td><strong>Emergency Cases</strong></td><td>' . $row['emergency_cases'] . '</td></tr>';
        $html .= '<tr><td><strong>Reported By</strong></td><td>' . htmlspecialchars($row['created_by']) . '</td></tr>';
        $html .= '</table>';
    }

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream("sha_claims_breakdown_report.pdf");
    exit;
}

$chart_labels = $grand_totals = $emergency_cases = [];
foreach ($report_records as $row) {
    $label = $row['entry_date'] . ' - ' . $row['created_by'];
    $chart_labels[] = $label;
    $grand_totals[] = (float)$row['grand_total'];
    $emergency_cases[] = (float)$row['emergency_cases'];
}
$report_count = count($report_records);
$total_grand = array_sum($grand_totals);
$total_emergency = array_sum($emergency_cases);
$average_grand = $report_count ? round($total_grand / $report_count, 2) : 0;
$max_total = $grand_totals ? max($grand_totals) : 0;
$max_label = $grand_totals ? $chart_labels[array_search($max_total, $grand_totals)] : 'N/A';
?>

<!DOCTYPE html>
<html lang="en">
<?php include("components/head.php"); ?>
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
                    <h3>SHA Claims Reports</h3>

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
                                <button type="submit" name="export_csv" class="btn btn-success me-2">Export CSV</button>
                                <button type="submit" name="export_pdf" class="btn btn-danger me-2">Export PDF</button>
                            <?php } ?>
                            <button type="button" class="btn btn-secondary" onclick="window.print();">Print</button>
                        </div>
                    </form>

                    <?php if ($report_records) { ?>
                        <div class="table-responsive print-area">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <?php foreach ($sha_fields as $label): ?>
                                            <th><?= htmlspecialchars($label) ?></th>
                                        <?php endforeach; ?>
                                        <th>Grand Total</th>
                                        <th>Emergency Cases</th>
                                        <th>Reported By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1;
                                    foreach ($report_records as $row): ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><?= $row['entry_date'] ?></td>
                                            <?php foreach (array_keys($sha_fields) as $index): ?>
                                                <td><?= $row['claim_data'][$index] ?? 0 ?></td>
                                            <?php endforeach; ?>
                                            <td><?= $row['grand_total'] ?></td>
                                            <td><?= $row['emergency_cases'] ?></td>
                                            <td><?= htmlspecialchars($row['created_by']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header"><h5>Summary</h5></div>
                            <div class="card-body">
                                <ul>
                                    <li><strong>Total Reports:</strong> <?= $report_count ?></li>
                                    <li><strong>Total Emergency:</strong> <?= $total_emergency ?></li>
                                    <li><strong>Total Claims:</strong> <?= $total_grand ?></li>
                                    <li><strong>Average per Report:</strong> <?= $average_grand ?></li>
                                    <li><strong>Highest Claim:</strong> <?= $max_total ?> (<?= htmlspecialchars($max_label) ?>)</li>
                                </ul>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header"><h5>Claims Chart</h5></div>
                            <div class="card-body">
                                <canvas id="claimChart" height="100"></canvas>
                            </div>
                        </div>
                    <?php } elseif (isset($_POST['filter'])) { ?>
                        <div class="alert alert-info">No data found.</div>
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
    form, button, .card { display: none !important; }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
<?php if (!empty($chart_labels)) { ?>
    const ctx = document.getElementById('claimChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($chart_labels) ?>,
            datasets: [
                { label: 'Emergency', data: <?= json_encode($emergency_cases) ?>, backgroundColor: 'rgba(255, 99, 132, 0.6)' },
                { label: 'Grand Total', data: <?= json_encode($grand_totals) ?>, backgroundColor: 'rgba(54, 162, 235, 0.6)' }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                title: { display: true, text: 'Claim Totals per Entry' }
            },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } }
            }
        }
    });
<?php } ?>
</script>

<?php include 'components/script.php'; ?>
</body>
</html>
