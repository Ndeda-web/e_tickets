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

if (
    ($start_date && $end_date && (isset($_POST['filter']) || isset($_POST['export_csv']) || isset($_POST['export_pdf']))) ||
    $today_filter
) {
    if ($today_filter) {
        $stmt = $mysqli->prepare("
            SELECT op_ip_no, client_name, client_contact, ward, date_admitted, date_discharged, created_at
            FROM register_patient
            WHERE DATE(created_at) = CURDATE()
            ORDER BY created_at ASC
        ");
    } else {
        $stmt = $mysqli->prepare("
            SELECT op_ip_no, client_name, client_contact, ward, date_admitted, date_discharged, created_at
            FROM register_patient
            WHERE DATE(created_at) BETWEEN ? AND ?
            ORDER BY created_at ASC
        ");
        $stmt->bind_param('ss', $start_date, $end_date);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $report_records = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    if (isset($_POST['export_csv'])) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="patient_register_report.csv"');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['OP/IP No', 'Client Name', 'Client Contact', 'Ward', 'Date Admitted', 'Date Discharged', 'Created At']);
        foreach ($report_records as $row) {
            fputcsv($output, [
                $row['op_ip_no'],
                $row['client_name'],
                $row['client_contact'],
                $row['ward'],
                $row['date_admitted'],
                $row['date_discharged'],
                $row['created_at']
            ]);
        }
        fclose($output);
        exit;
    }

    if (isset($_POST['export_pdf'])) {
        ob_start();
        ?>
        <style>
            body {
                font-family: Arial, sans-serif;
                font-size: 10px;
                position: relative;
            }

            .watermark {
                position: fixed;
                top: 35%;
                left: 10%;
                width: 80%;
                text-align: center;
                font-size: 50px;
                color: rgba(0, 0, 0, 0.08);
                transform: rotate(-30deg);
                z-index: -1;
            }

            table {
                border-collapse: collapse;
                width: 100%;
            }

            th, td {
                border: 1px solid #000;
                padding: 3px;
                text-align: center;
            }

            h1, h3, p {
                text-align: center;
                margin: 2px 0;
            }
        </style>

        <div class="watermark">Patient Register Report</div>

        <h1>JOOTRH HOSPITAL</h1>
        <h3>PATIENT REGISTER REPORT</h3>
        <p><strong>Date Range:</strong>
            <?= $today_filter ? 'Today ('. $generated_date .')' : htmlspecialchars($start_date) . ' to ' . htmlspecialchars($end_date) ?>
        </p>
        <p><strong>Date Generated:</strong> <?= $generated_date ?></p>

        <table>
            <thead>
                <tr>
                    <th>OP/IP No</th>
                    <th>Client Name</th>
                    <th>Client Contact</th>
                    <th>Ward</th>
                    <th>Date Admitted</th>
                    <th>Date Discharged</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($report_records as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['op_ip_no']) ?></td>
                        <td><?= htmlspecialchars($row['client_name']) ?></td>
                        <td><?= htmlspecialchars($row['client_contact']) ?></td>
                        <td><?= htmlspecialchars($row['ward']) ?></td>
                        <td><?= htmlspecialchars($row['date_admitted']) ?></td>
                        <td><?= htmlspecialchars($row['date_discharged']) ?></td>
                        <td><?= htmlspecialchars($row['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php
        $html = ob_get_clean();
        $dompdf = new Dompdf();
        $dompdf->set_option('isHtml5ParserEnabled', true);
        $dompdf->set_option('isRemoteEnabled', true);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream("patient_register_report.pdf", ["Attachment" => true]);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include("components/head.php"); ?>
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
                    <h3>Patient Register Reports</h3>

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

                    <?php if ($report_records) { ?>
                    <div class="table-responsive print-area">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>OP/IP No</th>
                                    <th>Client Name</th>
                                    <th>Client Contact</th>
                                    <th>Ward</th>
                                    <th>Date Admitted</th>
                                    <th>Date Discharged</th>
                                    <th>Created At</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                foreach ($report_records as $row) {
                                    echo "<tr>
                                        <td>{$i}</td>
                                        <td>" . htmlspecialchars($row['op_ip_no']) . "</td>
                                        <td>" . htmlspecialchars($row['client_name']) . "</td>
                                        <td>" . htmlspecialchars($row['client_contact']) . "</td>
                                        <td>" . htmlspecialchars($row['ward']) . "</td>
                                        <td>" . htmlspecialchars($row['date_admitted']) . "</td>
                                        <td>" . htmlspecialchars($row['date_discharged']) . "</td>
                                        <td>" . htmlspecialchars($row['created_at']) . "</td>
                                    </tr>";
                                    $i++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <?php } elseif (isset($_POST['filter']) || $today_filter) { ?>
                        <div class="alert alert-info">No register records found for the selected date range.</div>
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
