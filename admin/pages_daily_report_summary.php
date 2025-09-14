<?php
session_start();
date_default_timezone_set('Africa/Nairobi');

include('conf/config.php');
include('conf/checklogin.php');
check_login();

require 'vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

$start_date = $_POST['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? '';
$clinic = trim($_POST['clinic'] ?? '');
$data_type = $_POST['data_type'] ?? 'both';

$daily_summary_records = [];
$rebooked_records = [];

if ($start_date && $end_date && (isset($_POST['filter']) || isset($_POST['export_pdf']) || isset($_POST['export_csv']))) {
    if ($data_type === 'daily_summary' || $data_type === 'both') {
        $params = [$start_date, $end_date];
        $types = 'ss';
        $where1 = "DATE(created_at) BETWEEN ? AND ?";

        if (!empty($clinic)) {
            $where1 .= " AND clinic LIKE ?";
            $params[] = "%$clinic%";
            $types .= 's';
        }

        $query1 = "SELECT * FROM out_patient_daily_summary WHERE $where1 ORDER BY created_at DESC";
        $stmt1 = $mysqli->prepare($query1);
        $stmt1->bind_param($types, ...$params);
        $stmt1->execute();
        $result1 = $stmt1->get_result();
        while ($row = $result1->fetch_assoc()) {
            $daily_summary_records[] = $row;
        }
        $stmt1->close();
    }

    if ($data_type === 'rebooked' || $data_type === 'both') {
        $params = [$start_date, $end_date];
        $types = 'ss';
        $where2 = "DATE(created_at) BETWEEN ? AND ?";

        if (!empty($clinic)) {
            $where2 .= " AND clinic LIKE ?";
            $params[] = "%$clinic%";
            $types .= 's';
        }

        $query2 = "SELECT * FROM out_patient_rebooked WHERE $where2 ORDER BY created_at DESC";
        $stmt2 = $mysqli->prepare($query2);
        $stmt2->bind_param($types, ...$params);
        $stmt2->execute();
        $result2 = $stmt2->get_result();
        while ($row = $result2->fetch_assoc()) {
            $rebooked_records[] = $row;
        }
        $stmt2->close();
    }
}

function download_csv($filename, $headers, $data) {
    header('Content-Type: text/csv');
    header("Content-Disposition: attachment; filename=\"$filename\"");
    $output = fopen("php://output", "w");
    fputcsv($output, $headers);
    foreach ($data as $row) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit;
}

function download_pdf($html, $filename) {
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();

    $canvas = $dompdf->getCanvas();
    $font = $dompdf->getFontMetrics()->getFont('Helvetica', 'normal');
    $canvas->page_script(function ($pageNumber, $pageCount, $canvas, $fontMetrics) use ($font) {
        $canvas->text(700, 570, "Page $pageNumber of $pageCount", $font, 10);
    });

    $dompdf->stream($filename, ["Attachment" => true]);
    exit;
}

if (isset($_POST['export_pdf']) || isset($_POST['export_csv'])) {
    ob_start();
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: DejaVu Sans, sans-serif; }
            h3, h4, p { text-align: center; margin: 0; padding: 4px; }
            h3 { font-size: 20px; }
            h4 { font-size: 16px; margin-top: 20px; }
            table { width: 100%; border-collapse: collapse; font-size: 12px; margin-top: 10px; }
            th, td { border: 1px solid #000; padding: 4px; text-align: center; }
            .watermark {
                position: fixed;
                top: 40%;
                left: 50%;
                transform: translate(-50%, -50%) rotate(-30deg);
                font-size: 60px;
                color: rgba(0, 0, 0, 0.07);
                z-index: -1;
                white-space: nowrap;
            }
        </style>
    </head>
    <body>

    <div class="watermark">JOOTRH Out Patient Report</div>

    <h3>JOOTRH HOSPITAL</h3>
    <h4>Patient Daily Report Summary(Out-Patient)</h4>
    <p><strong>Date Range:</strong> <?= htmlspecialchars($start_date) ?> to <?= htmlspecialchars($end_date) ?></p>
    <?php if (!empty($clinic)): ?>
    <p><strong>Clinic:</strong> <?= htmlspecialchars($clinic) ?></p>
    <?php endif; ?>

    <?php if ($data_type === 'daily_summary' || $data_type === 'both'): ?>
        <h4>Out Patient Daily Summary</h4>
        <table>
            <thead>
                <tr>
                    <th>#</th><th>Clinic</th><th>Booked</th><th>Visited Booked</th><th>New Visits</th>
                    <th>Not Booked</th><th>Total Seen</th><th>Total Not Seen</th><th>Reported By</th><th>Created At</th>
                </tr>
            </thead>
            <tbody>
            <?php $i = 1; foreach ($daily_summary_records as $row): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($row['clinic']) ?></td>
                    <td><?= $row['booked_patients'] ?></td>
                    <td><?= $row['visited_booked'] ?></td>
                    <td><?= $row['new_visits'] ?></td>
                    <td><?= $row['not_booked'] ?></td>
                    <td><?= $row['total_seen'] ?></td>
                    <td><?= $row['total_not_seen'] ?></td>
                    <td><?= htmlspecialchars($row['reported_by']) ?></td>
                    <td><?= $row['created_at'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <?php if ($data_type === 'rebooked' || $data_type === 'both'): ?>
        <h4>Out Patient Rebooked Summary</h4>
        <table>
            <thead>
                <tr>
                    <th>#</th><th>Date</th><th>Clinic</th><th>Total</th><th>Reason</th><th>Reported By</th><th>Created At</th>
                </tr>
            </thead>
            <tbody>
            <?php $i = 1; foreach ($rebooked_records as $row): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= $row['date'] ?></td>
                    <td><?= htmlspecialchars($row['clinic']) ?></td>
                    <td><?= $row['total'] ?></td>
                    <td><?= htmlspecialchars($row['reason']) ?></td>
                    <td><?= htmlspecialchars($row['reported_by']) ?></td>
                    <td><?= $row['created_at'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    </body>
    </html>
    <?php
    $html = ob_get_clean();

    if (isset($_POST['export_pdf'])) {
        download_pdf($html, 'out_patient_report.pdf');
    }

    if (isset($_POST['export_csv'])) {
        $filename = 'out_patient_report.csv';
        $headers = ['#','Clinic','Booked','Visited Booked','New Visits','Not Booked','Total Seen','Total Not Seen','Reported By','Created At'];
        $data = [];
        $i = 1;
        foreach ($daily_summary_records as $row) {
            $data[] = [$i++, $row['clinic'], $row['booked_patients'], $row['visited_booked'], $row['new_visits'], $row['not_booked'], $row['total_seen'], $row['total_not_seen'], $row['reported_by'], $row['created_at']];
        }
        download_csv($filename, $headers, $data);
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
                    <h3>Out Patient Reports</h3>

                    <form method="POST" class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label>Clinic (optional)</label>
                            <input type="text" name="clinic" class="form-control" value="<?= htmlspecialchars($clinic) ?>" autocomplete="off">
                        </div>
                        <div class="col-md-3">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" required value="<?= htmlspecialchars($start_date) ?>">
                        </div>
                        <div class="col-md-3">
                            <label>End Date</label>
                            <input type="date" name="end_date" class="form-control" required value="<?= htmlspecialchars($end_date) ?>">
                        </div>
                        <div class="col-md-3">
                            <label>Data to Display</label>
                            <select name="data_type" class="form-select">
                                <option value="both" <?= $data_type === 'both' ? 'selected' : '' ?>>Both</option>
                                <option value="daily_summary" <?= $data_type === 'daily_summary' ? 'selected' : '' ?>>Out Patient Daily Summary</option>
                                <option value="rebooked" <?= $data_type === 'rebooked' ? 'selected' : '' ?>>Out Patient Rebooked Summary</option>
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end gap-2">
                            <button type="submit" name="filter" class="btn btn-primary">Filter</button>
                            <button type="submit" name="export_pdf" class="btn btn-danger">Export PDF</button>
                            <button type="submit" name="export_csv" class="btn btn-success">Export CSV</button>
                            <button type="button" class="btn btn-secondary" onclick="window.print();">Print</button>
                        </div>
                    </form>

                    <?php if ($daily_summary_records) { ?>
                        <h4>Out Patient Daily Summary</h4>
                        <div class="table-responsive print-area">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th><th>Clinic</th><th>Booked</th><th>Visited Booked</th><th>New Visits</th>
                                        <th>Not Booked</th><th>Total Seen</th><th>Total Not Seen</th><th>Reported By</th><th>Created At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php $i = 1;
                                foreach ($daily_summary_records as $row) { ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><?= htmlspecialchars($row['clinic']) ?></td>
                                        <td><?= $row['booked_patients'] ?></td>
                                        <td><?= $row['visited_booked'] ?></td>
                                        <td><?= $row['new_visits'] ?></td>
                                        <td><?= $row['not_booked'] ?></td>
                                        <td><?= $row['total_seen'] ?></td>
                                        <td><?= $row['total_not_seen'] ?></td>
                                        <td><?= htmlspecialchars($row['reported_by']) ?></td>
                                        <td><?= $row['created_at'] ?></td>
                                    </tr>
                                <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } ?>

                    <?php if ($rebooked_records) { ?>
                        <h4 class="mt-4">Out Patient Rebooked Summary</h4>
                        <div class="table-responsive print-area">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th><th>Date</th><th>Clinic</th><th>Total</th><th>Reason</th><th>Reported By</th><th>Created At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php $i = 1;
                                foreach ($rebooked_records as $row) { ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><?= $row['date'] ?></td>
                                        <td><?= htmlspecialchars($row['clinic']) ?></td>
                                        <td><?= $row['total'] ?></td>
                                        <td><?= htmlspecialchars($row['reason']) ?></td>
                                        <td><?= htmlspecialchars($row['reported_by']) ?></td>
                                        <td><?= $row['created_at'] ?></td>
                                    </tr>
                                <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } ?>

                    <?php if (!$daily_summary_records && !$rebooked_records && isset($_POST['filter'])) { ?>
                        <div class="alert alert-info">No records found for the selected filters.</div>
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
