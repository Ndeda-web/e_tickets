<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

use Dompdf\Dompdf;
use Dompdf\Options;

require_once 'vendor/autoload.php';

$staff = $_GET['staff'] ?? '';
$staff = trim($staff);

if (!$staff) {
    die("Invalid request: Staff not specified.");
}

// Fetch logs for this staff
$stmt = $mysqli->prepare("
    SELECT r.client_name, r.age, r.sex, r.date_admitted,
           p.entry_date, p.psychosocial_assessment, p.plan_of_care
    FROM register_patient r
    JOIN psychosocial_notes p ON r.id = p.patient_id
    WHERE p.created_by = ?
    ORDER BY p.entry_date DESC
");
$stmt->bind_param('s', $staff);
$stmt->execute();
$result = $stmt->get_result();
$logs = [];
while ($row = $result->fetch_assoc()) {
    $logs[] = $row;
}
$stmt->close();

// PDF export
if (isset($_GET['export']) && $_GET['export'] === 'pdf') {
    ob_start();
    ?>
    <h2>Patient Assessment Logs - <?= htmlspecialchars($staff) ?></h2>
    <table border="1" cellpadding="5" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>#</th>
                <th>Client Name</th>
                <th>Age</th>
                <th>Sex</th>
                <th>Date Admitted</th>
                <th>Entry Date</th>
                <th>Psychosocial Assessment</th>
                <th>Plan of Care</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1;
            foreach ($logs as $log): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($log['client_name']) ?></td>
                    <td><?= htmlspecialchars($log['age']) ?></td>
                    <td><?= htmlspecialchars($log['sex']) ?></td>
                    <td><?= htmlspecialchars($log['date_admitted']) ?></td>
                    <td><?= htmlspecialchars($log['entry_date']) ?></td>
                    <td><?= nl2br(htmlspecialchars($log['psychosocial_assessment'])) ?></td>
                    <td><?= nl2br(htmlspecialchars($log['plan_of_care'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php
    $html = ob_get_clean();

    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("Patient_Log_" . $staff . ".pdf", ["Attachment" => true]);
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
                    <h4 class="mb-3">Patient Assessment Logs - <?= htmlspecialchars($staff) ?></h4>

                    <?php if ($logs) { ?>
                        <div class="mb-3">
                            <button class="btn btn-secondary" onclick="window.print()">🖨️ Print</button>
                            <a href="?staff=<?= urlencode($staff) ?>&export=pdf" class="btn btn-danger">📄 Export as PDF</a>
                        </div>

                        <div class="table-responsive print-area">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Client Name</th>
                                        <th>Age</th>
                                        <th>Sex</th>
                                        <th>Date Admitted</th>
                                        <th>Entry Date</th>
                                        <th>Psychosocial Assessment</th>
                                        <th>Plan of Care</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1;
                                    foreach ($logs as $log): ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><?= htmlspecialchars($log['client_name']) ?></td>
                                            <td><?= htmlspecialchars($log['age']) ?></td>
                                            <td><?= htmlspecialchars($log['sex']) ?></td>
                                            <td><?= htmlspecialchars($log['date_admitted']) ?></td>
                                            <td><?= htmlspecialchars($log['entry_date']) ?></td>
                                            <td><?= nl2br(htmlspecialchars($log['psychosocial_assessment'])) ?></td>
                                            <td><?= nl2br(htmlspecialchars($log['plan_of_care'])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } else { ?>
                        <div class="alert alert-warning">No treatment logs found for <?= htmlspecialchars($staff) ?>.</div>
                    <?php } ?>

                    <a href="https://nurse.care.jootrh.go.ke/admin/pages_staff_performance.php" class="btn btn-primary mt-3">← Back to Report</a>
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
    button, a.btn, .layout-menu, .layout-navbar { display: none !important; }
}
</style>

<?php include 'components/script.php'; ?>
</body>
</html>
