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

if ($start_date && $end_date && (isset($_POST['filter']) || isset($_POST['export_csv']) || isset($_POST['export_pdf']))) {
    $stmt = $mysqli->prepare("SELECT * FROM sha_late_notifications WHERE DATE(created_at) BETWEEN ? AND ? ORDER BY created_at DESC");
    $stmt->bind_param("ss", $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) $records[] = $row;
    $stmt->close();
}

// CSV EXPORT
if (isset($_POST['export_csv'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename=sha_late_notifications.csv');
    $output = fopen('php://output', 'w');
    $headers = [
        'Created At', 'Patient Name', 'IP/OP No', 'DOA', 'SHA Notified Date',
        'Amount SHA', 'Amount Cash', 'Total Bill', 'Days w/o SHA',
        'SHA Member No', 'Cash Payment Method', 'Mpesa Ref', 'Cheque No',
        'Bank Name', 'Reported By', 'Created By'
    ];
    fputcsv($output, $headers);
    foreach ($records as $r) {
        fputcsv($output, [
            $r['created_at'], $r['patient_name'], $r['ip_no'], $r['doa'], $r['sha_notified_date'],
            $r['amount_sha'], $r['amount_cash'], $r['total_bill'], $r['days_without_sha'],
            $r['sha_member_no'], $r['cash_payment_method'], $r['mpesa_ref_code'],
            $r['cheque_number'], $r['bank_name'], $r['reported_by'], $r['created_by']
        ]);
    }
    fclose($output);
    exit;
}

// PDF EXPORT (table format)
if (isset($_POST['export_pdf'])) {
    $html = '
    <h3 style="text-align:center;">SHA Late Notifications Report</h3>
    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>#</th>
                <th>Created At</th>
                <th>Patient</th>
                <th>IP/OP No</th>
                <th>DOA</th>
                <th>SHA Notified</th>
                <th>Amount SHA</th>
                <th>Cash</th>
                <th>Total</th>
                <th>Days w/o SHA</th>
                <th>SHA Member</th>
                <th>Payment Method</th>
                <th>Mpesa Ref</th>
                <th>Cheque No</th>
                <th>Bank</th>
                <th>Reported By</th>
                <th>Created By</th>
            </tr>
        </thead>
        <tbody>';
    $i = 1;
    foreach ($records as $r) {
        $html .= '<tr>
            <td>' . $i++ . '</td>
            <td>' . htmlspecialchars($r['created_at']) . '</td>
            <td>' . htmlspecialchars($r['patient_name']) . '</td>
            <td>' . htmlspecialchars($r['ip_no']) . '</td>
            <td>' . htmlspecialchars($r['doa']) . '</td>
            <td>' . htmlspecialchars($r['sha_notified_date']) . '</td>
            <td>' . htmlspecialchars($r['amount_sha']) . '</td>
            <td>' . htmlspecialchars($r['amount_cash']) . '</td>
            <td>' . htmlspecialchars($r['total_bill']) . '</td>
            <td>' . htmlspecialchars($r['days_without_sha']) . '</td>
            <td>' . htmlspecialchars($r['sha_member_no']) . '</td>
            <td>' . htmlspecialchars($r['cash_payment_method']) . '</td>
            <td>' . htmlspecialchars($r['mpesa_ref_code']) . '</td>
            <td>' . htmlspecialchars($r['cheque_number']) . '</td>
            <td>' . htmlspecialchars($r['bank_name']) . '</td>
            <td>' . htmlspecialchars($r['reported_by']) . '</td>
            <td>' . htmlspecialchars($r['created_by']) . '</td>
        </tr>';
    }
    $html .= '</tbody></table>';

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("sha_late_notifications_report.pdf");
    exit;
}

// Summary data
$labels = $totals = [];
foreach ($records as $r) {
    $labels[] = $r['created_at'] . ' - ' . $r['created_by'];
    $totals[] = (float)$r['total_bill'];
}
$count = count($records);
$sum_total = array_sum($totals);
$avg_total = $count ? round($sum_total / $count, 2) : 0;
$max_total = $totals ? max($totals) : 0;
$max_label = $totals ? $labels[array_search($max_total, $totals)] : 'N/A';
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
                                    <th>Created At</th>
                                    <th>Patient</th>
                                    <th>IP/OP No</th>
                                    <th>DOA</th>
                                    <th>SHA Notified</th>
                                    <th>Amount SHA</th>
                                    <th>Cash</th>
                                    <th>Total</th>
                                    <th>Days w/o SHA</th>
                                    <th>SHA Member</th>
                                    <th>Payment Method</th>
                                    <th>Mpesa Ref</th>
                                    <th>Cheque No</th>
                                    <th>Bank</th>
                                    <th>Reported By</th>
                                    <th>Created By</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $i = 1; foreach ($records as $r): ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><?= $r['created_at'] ?></td>
                                        <td><?= htmlspecialchars($r['patient_name']) ?></td>
                                        <td><?= $r['ip_no'] ?></td>
                                        <td><?= $r['doa'] ?></td>
                                        <td><?= $r['sha_notified_date'] ?></td>
                                        <td><?= $r['amount_sha'] ?></td>
                                        <td><?= $r['amount_cash'] ?></td>
                                        <td><?= $r['total_bill'] ?></td>
                                        <td><?= $r['days_without_sha'] ?></td>
                                        <td><?= $r['sha_member_no'] ?></td>
                                        <td><?= $r['cash_payment_method'] ?></td>
                                        <td><?= $r['mpesa_ref_code'] ?></td>
                                        <td><?= $r['cheque_number'] ?></td>
                                        <td><?= $r['bank_name'] ?></td>
                                        <td><?= $r['reported_by'] ?></td>
                                        <td><?= $r['created_by'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header"><h5>Summary</h5></div>
                            <div class="card-body">
                                <ul>
                                    <li><strong>Total Records:</strong> <?= $count ?></li>
                                    <li><strong>Total Bill:</strong> <?= $sum_total ?></li>
                                    <li><strong>Average Total:</strong> <?= $avg_total ?></li>
                                    <li><strong>Highest Bill:</strong> <?= $max_total ?> (<?= $max_label ?>)</li>
                                </ul>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header"><h5>Total Bill Chart</h5></div>
                            <div class="card-body">
                                <canvas id="reportChart" height="100"></canvas>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
<?php if (!empty($labels)) { ?>
const ctx = document.getElementById('reportChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'Total Bill',
            data: <?= json_encode($totals) ?>,
            backgroundColor: 'rgba(75, 192, 192, 0.6)'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            title: {
                display: true,
                text: 'Total Bill per Notification Entry'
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
