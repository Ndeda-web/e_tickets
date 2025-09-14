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
        SELECT entry_date, emergency_cases, grand_total, created_by
        FROM sha_claims
        WHERE entry_date BETWEEN ? AND ?
        ORDER BY entry_date DESC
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
        $summary = [
            'total_claims' => count($report_records),
            'total_emergency_cases' => array_sum(array_column($report_records, 'emergency_cases')),
            'total_grand_total' => array_sum(array_column($report_records, 'grand_total')),
        ];
    }

    // Export CSV
    if (isset($_POST['export_csv'])) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename=sha_claims_report.csv');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Entry Date', 'Emergency Cases', 'Grand Total', 'Reported By']);
        foreach ($report_records as $row) {
            fputcsv($output, [
                $row['entry_date'],
                $row['emergency_cases'],
                $row['grand_total'],
                $row['created_by']
            ]);
        }
        fputcsv($output, []); // Empty row
        fputcsv($output, ['TOTALS', $summary['total_emergency_cases'], $summary['total_grand_total'], '']);
        fclose($output);
        exit;
    }

    // Export PDF
    if (isset($_POST['export_pdf'])) {
        ob_start(); ?>
        <html>
        <head>
            <style>
                body {
                    font-family: DejaVu Sans, sans-serif;
                    font-size: 12px;
                }
                .watermark {
                    position: fixed;
                    top: 35%;
                    left: 20%;
                    opacity: 0.08;
                    font-size: 100px;
                    color: #000;
                    transform: rotate(-30deg);
                    z-index: -1;
                }
                table {
                    border-collapse: collapse;
                    width: 100%;
                }
                table, th, td {
                    border: 1px solid black;
                    padding: 6px;
                }
            </style>
        </head>
        <body>
            <div class="watermark">CONFIDENTIAL</div>
            <h2 style="text-align:center;">SHA Claims Report</h2>
            <p><strong>Report Period:</strong> <?= htmlspecialchars($start_date) ?> to <?= htmlspecialchars($end_date) ?></p>

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Entry Date</th>
                        <th>Emergency Cases</th>
                        <th>Grand Total</th>
                        <th>Reported By</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($report_records as $row): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= $row['entry_date'] ?></td>
                            <td><?= $row['emergency_cases'] ?></td>
                            <td><?= number_format($row['grand_total'], 2) ?></td>
                            <td><?= htmlspecialchars($row['created_by']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <br><br>
            <h3>Summary</h3>
            <table width="50%">
                <tr><th>Total Claims</th><td><?= $summary['total_claims'] ?></td></tr>
                <tr><th>Total Emergency Cases</th><td><?= $summary['total_emergency_cases'] ?></td></tr>
                <tr><th>Grand Total Amount</th><td><?= number_format($summary['total_grand_total'], 2) ?></td></tr>
            </table>
        </body>
        </html>
        <?php
        $html = ob_get_clean();
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream('sha_claims_report.pdf');
        exit;
    }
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
                    <h3>SHA Claims Report</h3>

                    <form method="POST" class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" required value="<?= htmlspecialchars($start_date) ?>">
                        </div>
                        <div class="col-md-4">
                            <label>End Date</label>
                            <input type="date" name="end_date" class="form-control" required value="<?= htmlspecialchars($end_date) ?>">
                        </div>
                        <div class="col-md-4 d-flex align-items-end flex-wrap gap-2">
                            <button type="submit" name="filter" class="btn btn-primary">Filter</button>
                            <button type="submit" name="export_csv" class="btn btn-success">Export Excel</button>
                            <button type="submit" name="export_pdf" class="btn btn-danger">Export PDF</button>
                            <button type="button" class="btn btn-secondary" onclick="window.print();">Print</button>
                        </div>
                    </form>

                    <?php if ($report_records) { ?>
                    <div class="table-responsive print-area mb-4">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Entry Date</th>
                                    <th>Emergency Cases</th>
                                    <th>Grand Total</th>
                                    <th>Reported By</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                foreach ($report_records as $row) {
                                    echo "<tr>
                                        <td>{$i}</td>
                                        <td>{$row['entry_date']}</td>
                                        <td>{$row['emergency_cases']}</td>
                                        <td>" . number_format($row['grand_total'], 2) . "</td>
                                        <td>" . htmlspecialchars($row['created_by']) . "</td>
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
                                <li><strong>Total Claims:</strong> <?= $summary['total_claims'] ?></li>
                                <li><strong>Total Emergency Cases:</strong> <?= $summary['total_emergency_cases'] ?></li>
                                <li><strong>Grand Total Amount:</strong> <?= number_format($summary['total_grand_total'], 2) ?></li>
                            </ul>
                        </div>
                    </div>
                    <?php } elseif (isset($_POST['filter'])) { ?>
                        <div class="alert alert-info">No SHA claims found for the selected date range.</div>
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

<?php include 'components/script.php'; ?>
</body>
</html>
