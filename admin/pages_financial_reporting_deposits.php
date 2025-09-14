<?php
session_start();
date_default_timezone_set('Africa/Nairobi'); // ✅ Set timezone to correct region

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
        SELECT *
        FROM patient_reports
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
}

// Prepare chart and summary data
$chart_labels = [];
$totals_data = $adults_data = $children_data = $mothers_data = $babies_data = [];

foreach ($report_records as $row) {
    $label = $row['report_date'] . ' - ' . $row['client_name'];
    $chart_labels[] = $label;
    $adults_data[] = (int)($row['adults'] ?? 0);
    $children_data[] = (int)($row['children'] ?? 0);
    $mothers_data[] = (int)($row['mothers'] ?? 0);
    $babies_data[] = (int)($row['babies'] ?? 0);
    $totals_data[] = (int)($row['total'] ?? 0);
}

// Summary
$report_count = count($report_records);
$total_adults = array_sum($adults_data);
$total_children = array_sum($children_data);
$total_mothers = array_sum($mothers_data);
$total_babies = array_sum($babies_data);
$total_patients = array_sum($totals_data);
$average_total = $report_count ? round($total_patients / $report_count, 2) : 0;
$max_total = $totals_data ? max($totals_data) : 0;
$max_label = $totals_data ? $chart_labels[array_search($max_total, $totals_data)] : 'N/A';

// Export to CSV
if (isset($_POST['export_csv']) && $report_records) {
    header('Content-Type: text/csv');
    header("Content-Disposition: attachment; filename=patient_report_{$start_date}_to_{$end_date}.csv");
    $output = fopen('php://output', 'w');
    fputcsv($output, ['#', 'Date', 'Nurse', 'Adults', 'Children', 'Mothers', 'Babies', 'Total']);
    $i = 1;
    foreach ($report_records as $row) {
        fputcsv($output, [
            $i++,
            $row['report_date'],
            $row['client_name'],
            $row['adults'],
            $row['children'],
            $row['mothers'],
            $row['babies'],
            $row['total'],
        ]);
    }
    fclose($output);
    exit;
}

// Export to PDF
if (isset($_POST['export_pdf']) && $report_records) {
    $generated_date = date('Y-m-d H:i:s');
   $html = '
<style>
    h1, h3, p { text-align: center; margin: 0; padding: 0; }
    h1 { font-size: 20px; margin-bottom: 5px; }
    h3 { font-size: 16px; margin-bottom: 5px; }
    .report-range { margin-bottom: 5px; font-size: 14px; }
    .generated-date { margin-bottom: 20px; font-size: 12px; text-align: center; }
    table { font-size: 12px; border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #000; padding: 4px; }
    @page { margin: 100px 50px 60px 50px; }

    /* Watermark styling */
    body::before {
        content: "JOOTRH Nurse Covering Report";
        position: fixed;
        top: 40%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-30deg);
        font-size: 48px;
        color: rgba(0, 0, 0, 0.08);
        z-index: -1;
        white-space: nowrap;
    }

    footer {
        position: fixed; 
        bottom: -40px; 
        left: 0; 
        right: 0; 
        height: 30px; 
        text-align: center; 
        font-size: 12px;
    }
</style>

<html><body>
    <h1>JOOTRH HOSPITAL</h1>
    <h3>NURSE COVERING REPORT</h3>
    <p class="report-range"><strong>Date Range:</strong> ' . htmlspecialchars($start_date) . ' to ' . htmlspecialchars($end_date) . '</p>
    <p class="generated-date"><strong>Date Generated:</strong> ' . $generated_date . '</p>

    <table>
        <thead>
            <tr>
                <th>#</th><th>Date</th><th>Nurse</th><th>Adults</th>
                <th>Children</th><th>Mothers</th><th>Babies</th><th>Total</th>
            </tr>
        </thead><tbody>';

    $i = 1;
    foreach ($report_records as $row) {
        $html .= '<tr>
            <td>' . $i++ . '</td>
            <td>' . $row['report_date'] . '</td>
            <td>' . htmlspecialchars($row['client_name']) . '</td>
            <td>' . $row['adults'] . '</td>
            <td>' . $row['children'] . '</td>
            <td>' . $row['mothers'] . '</td>
            <td>' . $row['babies'] . '</td>
            <td>' . $row['total'] . '</td>
        </tr>';
    }

    $html .= '</tbody></table>';
    $html .= "<p><strong>Total Patients:</strong> $total_patients</p>";
    $html .= '<footer><script type="text/php">
        if (isset($pdf)) {
            $pdf->page_script("if ($PAGE_COUNT > 1) { 
                $font = $fontMetrics->get_font(\'Helvetica\', \'normal\'); 
                $size = 10; 
                $pdf->text(270, 820, \'Page \' . $PAGE_NUM . \' of \' . $PAGE_COUNT, $font, $size); 
            }");
        }
    </script></footer>';
    $html .= '</body></html>';

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream("patient_report_{$start_date}_to_{$end_date}.pdf");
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
                    <h3>Patient Reports</h3>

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
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Report Date</th>
                                    <th>Nurse Name</th>
                                    <th>Account Type</th>
                                    <th>Adults</th>
                                    <th>Children</th>
                                    <th>Mothers</th>
                                    <th>Babies</th>
                                    <th>Total</th>
                                    <th>Created At</th>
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
                                        <td>" . htmlspecialchars($row['adults']) . "</td>
                                        <td>" . htmlspecialchars($row['children']) . "</td>
                                        <td>" . htmlspecialchars($row['mothers']) . "</td>
                                        <td>" . htmlspecialchars($row['babies']) . "</td>
                                        <td>" . htmlspecialchars($row['total']) . "</td>
                                        <td>{$row['created_at']}</td>
                                    </tr>";
                                    $i++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Summary -->
                    <div class="card mt-4">
                        <div class="card-header"><h5>Patient Report Summary</h5></div>
                        <div class="card-body">
                            <ul>
                                <li><strong>Total Reports:</strong> <?= $report_count ?></li>
                                <li><strong>Total Patients:</strong> <?= $total_patients ?></li>
                                <li><strong>Total Adults:</strong> <?= $total_adults ?></li>
                                <li><strong>Total Children:</strong> <?= $total_children ?></li>
                                <li><strong>Total Mothers:</strong> <?= $total_mothers ?></li>
                                <li><strong>Total Babies:</strong> <?= $total_babies ?></li>
                                <li><strong>Average Patients per Report:</strong> <?= $average_total ?></li>
                                <li><strong>Highest Patient Count:</strong> <?= $max_total ?> (<?= htmlspecialchars($max_label) ?>)</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Chart -->
                    <div class="card mt-4">
                        <div class="card-header"><h5>Patients Breakdown Chart</h5></div>
                        <div class="card-body">
                            <canvas id="patientChart" height="100"></canvas>
                        </div>
                    </div>

                    <?php } elseif (isset($_POST['filter'])) { ?>
                        <div class="alert alert-info">No patient reports found for the selected date range.</div>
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
    const ctx = document.getElementById('patientChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($chart_labels) ?>,
            datasets: [
                { label: 'Adults', data: <?= json_encode($adults_data) ?>, backgroundColor: 'rgba(255, 99, 132, 0.6)' },
                { label: 'Children', data: <?= json_encode($children_data) ?>, backgroundColor: 'rgba(54, 162, 235, 0.6)' },
                { label: 'Mothers', data: <?= json_encode($mothers_data) ?>, backgroundColor: 'rgba(255, 206, 86, 0.6)' },
                { label: 'Babies', data: <?= json_encode($babies_data) ?>, backgroundColor: 'rgba(75, 192, 192, 0.6)' },
                { label: 'Total', data: <?= json_encode($totals_data) ?>, backgroundColor: 'rgba(153, 102, 255, 0.6)' }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Patient Category Breakdown per Report'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });
<?php } ?>
</script>

<?php include 'components/script.php'; ?>
</body>
</html>
