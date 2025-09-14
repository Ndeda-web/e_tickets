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

if (($start_date && $end_date) && (isset($_POST['filter']) || isset($_POST['export_csv']) || isset($_POST['export_pdf']))) {
    $query = "
        SELECT * FROM ward_daily_stats
        WHERE report_date BETWEEN ? AND ?
        ORDER BY report_date DESC
    ";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('ss', $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        if (isset($row['client_name'])) {
            $row['nurse_name'] = $row['client_name'];
            unset($row['client_name']);
        }
        unset($row['acc_type']); // ❌ Remove acc_type from the result
        $report_records[] = $row;
    }
    $stmt->close();
}

$report_count = count($report_records);
$summary_totals = [
    'bed_capacity' => 0,
    'no_of_pts' => 0,
    'caretakers' => 0,
    'discharges' => 0,
    'deaths' => 0,
    'transfers' => 0,
    'oxygen_therapy' => 0,
    'feeding_support' => 0,
    'pending_surgeries' => 0,
    'oncology_pts' => 0,
    'abscondees' => 0,
    'discharge_in' => 0,
    'ngt' => 0,
];

$nurse_names = [];
$created_at_dates = [];

foreach ($report_records as $row) {
    foreach ($summary_totals as $key => $val) {
        if (isset($row[$key])) {
            $summary_totals[$key] += (int)$row[$key];
        }
    }
    if (!empty($row['nurse_name'])) {
        $nurse_names[] = $row['nurse_name'];
    }
    if (!empty($row['created_at'])) {
        $created_at_dates[] = $row['created_at'];
    }
}

$max_patients = 0;
$max_label = 'N/A';
foreach ($report_records as $row) {
    if ($row['no_of_pts'] > $max_patients) {
        $max_patients = $row['no_of_pts'];
        $max_label = $row['report_date'] . ' - ' . $row['ward'];
    }
}

$average_patients = $report_count ? round($summary_totals['no_of_pts'] / $report_count, 2) : 0;

if ($summary_totals['deaths'] > 20 && !isset($_POST['export_pdf']) && !isset($_POST['export_csv'])) {
    echo "<script>alert('⚠️ Alert: Total deaths exceed 20 during this period.');</script>";
}

// Export to CSV
if (isset($_POST['export_csv']) && $report_records) {
    header('Content-Type: text/csv');
    header("Content-Disposition: attachment; filename=ward_daily_stats_{$start_date}_to_{$end_date}.csv");
    $output = fopen('php://output', 'w');
    fputcsv($output, array_keys($report_records[0]));
    foreach ($report_records as $row) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit;
}

// Export to PDF
if (isset($_POST['export_pdf']) && $report_records) {
    $generated_date = date('Y-m-d H:i:s');
    ob_start();
    ?>
    <style>
        h1, h3, p { text-align: center; margin: 0; padding: 0; }
        h1 { font-size: 20px; margin-bottom: 5px; }
        h3 { font-size: 16px; margin-bottom: 5px; }
        table { font-size: 10px; border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 3px; }
        .summary { font-size: 12px; margin-top: 10px; }
        @page { margin: 80px 50px 60px 50px; }
        body::before {
            content: "Ward Daily Report";
            position: fixed;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 48px;
            color: rgba(0, 0, 0, 0.08);
            z-index: -1;
            white-space: nowrap;
        }
    </style>
    <html><body>
        <h1>JOOTRH HOSPITAL</h1>
        <h3>WARD DAILY STATISTICS</h3>
        <p><strong>Date Range:</strong> <?= htmlspecialchars($start_date) ?> to <?= htmlspecialchars($end_date) ?></p>
        <p><strong>Date Generated:</strong> <?= $generated_date ?></p>
        <?php if ($summary_totals['deaths'] > 20): ?>
            <p style="color: red; font-weight: bold;">⚠️ Alert: Total deaths exceed 20 during this period.</p>
        <?php endif; ?>
        <table><thead><tr>
        <?php foreach (array_keys($report_records[0]) as $header): ?>
            <th><?= htmlspecialchars($header === 'client_name' ? 'Nurse Name' : $header) ?></th>
        <?php endforeach; ?>
        </tr></thead><tbody>
        <?php foreach ($report_records as $row): ?>
            <tr>
            <?php foreach ($row as $cell): ?>
                <td><?= htmlspecialchars($cell) ?></td>
            <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
        </tbody></table>
        <div class='summary'>
            <p><strong>Total Records:</strong> <?= $report_count ?></p>
            <p><strong>Total Bed Capacity:</strong> <?= $summary_totals['bed_capacity'] ?></p>
            <p><strong>Total Patients:</strong> <?= $summary_totals['no_of_pts'] ?></p>
            <p><strong>Total Caretakers:</strong> <?= $summary_totals['caretakers'] ?></p>
            <p><strong>Total Discharges:</strong> <?= $summary_totals['discharges'] ?></p>
            <p><strong>Total Discharge In:</strong> <?= $summary_totals['discharge_in'] ?></p>
            <p><strong>Total Abscondees:</strong> <?= $summary_totals['abscondees'] ?></p>
            <p><strong>Total Oncology Patients:</strong> <?= $summary_totals['oncology_pts'] ?></p>
            <p><strong>Total Deaths:</strong> <?= $summary_totals['deaths'] ?></p>
            <p><strong>Total on Oxygen Therapy:</strong> <?= $summary_totals['oxygen_therapy'] ?></p>
            <p><strong>Total on NGT:</strong> <?= $summary_totals['ngt'] ?></p>
            <p><strong>Total Pending Surgeries:</strong> <?= $summary_totals['pending_surgeries'] ?></p>
            <p><strong>Average Patients/Report:</strong> <?= $average_patients ?></p>
            <p><strong>Max Patients:</strong> <?= $max_patients ?> on <?= $max_label ?></p>
            <p><strong>Unique Nurse Count:</strong> <?= count(array_unique($nurse_names)) ?></p>
            <p><strong>Report Dates Captured:</strong> <?= count(array_unique($created_at_dates)) ?></p>
        </div>
    </body></html>
    <?php
    $html = ob_get_clean();
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("ward_daily_stats_{$start_date}_to_{$end_date}.pdf");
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
                    <h4>Ward Daily Statistics</h4>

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
                    <div class="table-responsive print-area">
                        <table class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr>
                                    <?php foreach (array_keys($report_records[0]) as $field): ?>
                                        <th><?= htmlspecialchars($field === 'client_name' ? 'Nurse Name' : $field) ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($report_records as $row): ?>
                                    <tr>
                                        <?php foreach ($row as $val): ?>
                                            <td><?= htmlspecialchars($val) ?></td>
                                        <?php endforeach; ?>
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
                                <li><strong>Total Bed Capacity:</strong> <?= $summary_totals['bed_capacity'] ?></li>
                                <li><strong>Total Patients:</strong> <?= $summary_totals['no_of_pts'] ?></li>
                                <li><strong>Total Discharges:</strong> <?= $summary_totals['discharges'] ?></li>
                                <li><strong>Total Deaths:</strong> <?= $summary_totals['deaths'] ?></li>
                                <li><strong>Total Transfers:</strong> <?= $summary_totals['transfers'] ?></li>
                                <li><strong>Total on Oxygen Therapy:</strong> <?= $summary_totals['oxygen_therapy'] ?></li>
                                <li><strong>Total on Feeding Support:</strong> <?= $summary_totals['feeding_support'] ?></li>
                                <li><strong>Average Patients per Report:</strong> <?= $average_patients ?></li>
                                <li><strong>Max Patient Count:</strong> <?= $max_patients ?> (<?= $max_label ?>)</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Charts Section -->
                    <div class="row mt-4">
                        <div class="col-md-6"><canvas id="patientsLineChart"></canvas></div>
                        <div class="col-md-6"><canvas id="summaryBarChart"></canvas></div>
                    </div>

                    <?php } elseif (isset($_POST['filter'])) { ?>
                        <div class="alert alert-info">No records found for the selected date range.</div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Chart Data Script -->
<?php if ($report_records): ?>
<script>
    const rawData = <?= json_encode($report_records) ?>;
    const labels = [...new Set(rawData.map(r => r.report_date))];

    const wardGroups = {};
    rawData.forEach(row => {
        const ward = row.ward || 'Unknown';
        const date = row.report_date;
        const pts = parseInt(row.no_of_pts, 10) || 0;

        if (!wardGroups[ward]) wardGroups[ward] = {};
        wardGroups[ward][date] = pts;
    });

    const datasets = Object.keys(wardGroups).map((ward, index) => {
        const color = `hsl(${index * 60 % 360}, 70%, 50%)`;
        return {
            label: ward,
            data: labels.map(date => wardGroups[ward][date] ?? 0),
            borderColor: color,
            backgroundColor: color + '33',
            fill: false,
            tension: 0.3
        };
    });

    new Chart(document.getElementById('patientsLineChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: datasets
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                title: { display: true, text: 'Patients Per Day by Ward' },
                legend: { position: 'bottom' }
            },
            scales: {
                y: { beginAtZero: true, title: { display: true, text: 'Patients' } },
                x: { title: { display: true, text: 'Date' } }
            }
        }
    });

    const summaryData = {
        discharges: <?= $summary_totals['discharges'] ?>,
        deaths: <?= $summary_totals['deaths'] ?>,
        transfers: <?= $summary_totals['transfers'] ?>,
        oxygen_therapy: <?= $summary_totals['oxygen_therapy'] ?>,
        feeding_support: <?= $summary_totals['feeding_support'] ?>
    };

    new Chart(document.getElementById('summaryBarChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: Object.keys(summaryData),
            datasets: [{
                label: 'Summary Metrics',
                data: Object.values(summaryData),
                backgroundColor: ['#4caf50', '#f44336', '#2196f3', '#ff9800', '#9c27b0']
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
<?php endif; ?>

<style>
@media print {
    body * { visibility: hidden; }
    .print-area, .print-area * { visibility: visible; }
    .print-area { position: absolute; top: 0; left: 0; width: 100%; }
    form, button, .card, canvas { display: none !important; }
}
</style>

<?php include 'components/script.php'; ?>
</body>
</html>
