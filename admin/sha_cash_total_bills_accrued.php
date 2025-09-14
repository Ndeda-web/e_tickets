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
$records = [];

$total_cash = $total_sha = $total_bill = 0;

if ($start_date && $end_date && (isset($_POST['filter']) || isset($_POST['export_csv']) || isset($_POST['export_pdf']))) {
    $stmt = $mysqli->prepare("
        SELECT 
            s.patient_name, s.ip_no, s.amount_cash, s.amount_sha, s.cash_payment_method,
            s.total_bill, s.date_of_discharge, d.name AS ward_name
        FROM sha_late_notifications s
        LEFT JOIN departments d ON s.ward_id = d.id
        WHERE DATE(s.created_at) BETWEEN ? AND ?
        ORDER BY s.created_at DESC
    ");
    $stmt->bind_param("ss", $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $records[] = $row;
        $total_cash += $row['amount_cash'];
        $total_sha += $row['amount_sha'];
        $total_bill += $row['total_bill'];
    }

    $stmt->close();
}

// CSV Export
if (isset($_POST['export_csv'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename=sha_late_notifications.csv');
    $output = fopen('php://output', 'w');
    $headers = ['Patient Name', 'IP/OP No', 'Ward', 'Date of Discharge', 'Amount Cash', 'Amount SHA', 'Payment Method', 'Total Bill'];
    fputcsv($output, $headers);
    foreach ($records as $r) {
        fputcsv($output, [
            $r['patient_name'], $r['ip_no'], $r['ward_name'], $r['date_of_discharge'],
            $r['amount_cash'], $r['amount_sha'], $r['cash_payment_method'], $r['total_bill']
        ]);
    }
    fputcsv($output, ['', '', '', '', $total_cash, $total_sha, 'TOTAL', $total_bill]);
    fclose($output);
    exit;
}

// PDF Export
if (isset($_POST['export_pdf'])) {
    $html = '<h3 style="text-align:center;">SHA Late Notifications Report</h3>
    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>#</th>
                <th>Patient</th>
                <th>IP/OP No</th>
                <th>Ward</th>
                <th>Date of Discharge</th>
                <th>Amount Cash</th>
                <th>Amount SHA</th>
                <th>Payment Method</th>
                <th>Total Bill</th>
            </tr>
        </thead>
        <tbody>';
    $i = 1;
    foreach ($records as $r) {
        $html .= '<tr>
            <td>' . $i++ . '</td>
            <td>' . htmlspecialchars($r['patient_name']) . '</td>
            <td>' . htmlspecialchars($r['ip_no']) . '</td>
            <td>' . htmlspecialchars($r['ward_name']) . '</td>
            <td>' . htmlspecialchars($r['date_of_discharge']) . '</td>
            <td>' . number_format($r['amount_cash'], 2) . '</td>
            <td>' . number_format($r['amount_sha'], 2) . '</td>
            <td>' . htmlspecialchars($r['cash_payment_method']) . '</td>
            <td>' . number_format($r['total_bill'], 2) . '</td>
        </tr>';
    }

    $html .= '<tr>
        <td colspan="5"><strong>Grand Totals</strong></td>
        <td><strong>' . number_format($total_cash, 2) . '</strong></td>
        <td><strong>' . number_format($total_sha, 2) . '</strong></td>
        <td></td>
        <td><strong>' . number_format($total_bill, 2) . '</strong></td>
    </tr>';

    $html .= '</tbody></table>';

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("sha_late_notifications_report.pdf");
    exit;
}

$count = count($records);
$avg_total = $count ? round($total_bill / $count, 2) : 0;
$max_total = $records ? max(array_column($records, 'total_bill')) : 0;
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
                    <h3>SHA Late Notifications Report</h3>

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
                            <?php if ($records) { ?>
                                <button type="submit" name="export_csv" class="btn btn-success me-2">Export CSV</button>
                                <button type="submit" name="export_pdf" class="btn btn-danger me-2">Export PDF</button>
                            <?php } ?>
                            <button type="button" class="btn btn-secondary" onclick="window.print();">Print</button>
                        </div>
                    </form>

                    <?php if ($records) { ?>
                        <div class="table-responsive print-area">
                            <table class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Patient Name</th>
                                    <th>IP/OP No</th>
                                    <th>Ward</th>
                                    <th>Date of Discharge</th>
                                    <th>Amount Cash</th>
                                    <th>Amount SHA</th>
                                    <th>Payment Method</th>
                                    <th>Total Bill</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $i = 1; foreach ($records as $r): ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><?= htmlspecialchars($r['patient_name']) ?></td>
                                        <td><?= $r['ip_no'] ?></td>
                                        <td><?= htmlspecialchars($r['ward_name']) ?></td>
                                        <td><?= $r['date_of_discharge'] ?></td>
                                        <td><?= number_format($r['amount_cash'], 2) ?></td>
                                        <td><?= number_format($r['amount_sha'], 2) ?></td>
                                        <td><?= $r['cash_payment_method'] ?></td>
                                        <td><?= number_format($r['total_bill'], 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr>
                                    <th colspan="5">Grand Totals</th>
                                    <th><?= number_format($total_cash, 2) ?></th>
                                    <th><?= number_format($total_sha, 2) ?></th>
                                    <th></th>
                                    <th><?= number_format($total_bill, 2) ?></th>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header"><h5>Summary</h5></div>
                            <div class="card-body">
                                <ul>
                                    <li><strong>Total Records:</strong> <?= $count ?></li>
                                    <li><strong>Total Amount in Cash:</strong> <?= number_format($total_cash, 2) ?></li>
                                    <li><strong>Total Amount in SHA:</strong> <?= number_format($total_sha, 2) ?></li>
                                    <li><strong>Total Bill:</strong> <?= number_format($total_bill, 2) ?></li>
                                    <li><strong>Average Bill:</strong> <?= number_format($avg_total, 2) ?></li>
                                    <li><strong>Highest Bill:</strong> <?= number_format($max_total, 2) ?></li>
                                </ul>
                            </div>
                        </div>
                    <?php } elseif (isset($_POST['filter'])) { ?>
                        <div class="alert alert-info">No records found for selected range.</div>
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

<?php include 'components/script.php'; ?>
</body>
</html>
