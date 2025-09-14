<?php
session_start();
date_default_timezone_set('Africa/Nairobi');

include('conf/config.php');
include('conf/checklogin.php');
check_login();

require_once 'vendor/autoload.php';
use Dompdf\Dompdf;

$start_date = $_GET['start_date'] ?? date('Y-m-d');
$end_date   = $_GET['end_date'] ?? date('Y-m-d');

function fetch_stats($mysqli, $sql, $start, $end, $key_field = null) {
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('ss', $start, $end);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $key = $row[$key_field ?? array_keys($row)[0]];
        $data[$key ?: 'Unspecified'] = $row['total'];
    }
    $stmt->close();
    return $data;
}

$where_clause = "booking_date BETWEEN ? AND ? AND is_confirmed = 1";

$visit_type_stats = fetch_stats($mysqli, "SELECT visit_type, COUNT(*) AS total FROM clinic_bookings WHERE $where_clause GROUP BY visit_type", $start_date, $end_date, 'visit_type');
$priority_stats   = fetch_stats($mysqli, "SELECT booking_priority, COUNT(*) AS total FROM clinic_bookings WHERE $where_clause GROUP BY booking_priority", $start_date, $end_date, 'booking_priority');
$seen_stats       = fetch_stats($mysqli, "SELECT seen_status, COUNT(*) AS total FROM clinic_bookings WHERE $where_clause GROUP BY seen_status", $start_date, $end_date, 'seen_status');
$not_seen_reasons = fetch_stats($mysqli, "SELECT not_seen_reason, COUNT(*) AS total FROM clinic_bookings WHERE $where_clause AND seen_status = 'Not Seen' GROUP BY not_seen_reason", $start_date, $end_date, 'not_seen_reason');
$clinic_stats     = fetch_stats($mysqli, "SELECT clinic, COUNT(*) AS total FROM clinic_bookings WHERE $where_clause GROUP BY clinic", $start_date, $end_date, 'clinic');

// PDF Export
if (isset($_GET['export']) && $_GET['export'] === 'pdf') {
    ob_start();
    ?>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h2, h4 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        .section-title { background: #eee; font-weight: bold; padding: 8px; }
    </style>

    <h2>Clinic Bookings Report</h2>
    <h4>From <?= $start_date ?> to <?= $end_date ?> (Confirmed Only)</h4>

    <table>
        <tr><th>Total New Patients</th><td><?= $visit_type_stats['New'] ?? 0 ?></td></tr>
        <tr><th>Total Revisit Patients</th><td><?= $visit_type_stats['Revisit'] ?? 0 ?></td></tr>
        <tr><th>Total Bookings</th><td><?= array_sum($visit_type_stats) ?></td></tr>
        <tr><th>Seen</th><td><?= $seen_stats['Seen'] ?? 0 ?></td></tr>
        <tr><th>Not Seen</th><td><?= $seen_stats['Not Seen'] ?? 0 ?></td></tr>
    </table>

    <h4 class="section-title">Booking Priorities</h4>
    <table>
        <tr><th>Priority</th><th>Count</th></tr>
        <?php foreach ($priority_stats as $k => $v): ?>
            <tr><td><?= htmlspecialchars($k) ?></td><td><?= $v ?></td></tr>
        <?php endforeach; ?>
    </table>

    <h4 class="section-title">Not Seen Reasons</h4>
    <table>
        <tr><th>Reason</th><th>Count</th></tr>
        <?php if ($not_seen_reasons): ?>
            <?php foreach ($not_seen_reasons as $k => $v): ?>
                <tr><td><?= htmlspecialchars($k) ?></td><td><?= $v ?></td></tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="2">No records found.</td></tr>
        <?php endif; ?>
    </table>

    <h4 class="section-title">Clinics Seen</h4>
    <table>
        <tr><th>Clinic</th><th>Bookings</th></tr>
        <?php foreach ($clinic_stats as $clinic => $count): ?>
            <tr><td><?= htmlspecialchars($clinic) ?></td><td><?= $count ?></td></tr>
        <?php endforeach; ?>
    </table>
    <?php
    $html = ob_get_clean();

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream("Clinic_Bookings_Report_{$start_date}_to_{$end_date}.pdf", ["Attachment" => true]);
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

                    <form method="get" class="row g-3 align-items-end mb-4">
                        <div class="col-md-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" value="<?= htmlspecialchars($start_date) ?>" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" value="<?= htmlspecialchars($end_date) ?>" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="?export=pdf&start_date=<?= $start_date ?>&end_date=<?= $end_date ?>" class="btn btn-danger">Export PDF</a>
                        </div>
                    </form>

                    <h4>Clinic Bookings Analysis (<?= $start_date ?> to <?= $end_date ?>)</h4>

                    <div class="row">
                        <div class="col-md-3"><div class="card"><div class="card-body"><h5>New Patients</h5><p><?= $visit_type_stats['New'] ?? 0 ?></p></div></div></div>
                        <div class="col-md-3"><div class="card"><div class="card-body"><h5>Revisit Patients</h5><p><?= $visit_type_stats['Revisit'] ?? 0 ?></p></div></div></div>
                        <div class="col-md-3"><div class="card"><div class="card-body"><h5>Seen</h5><p><?= $seen_stats['Seen'] ?? 0 ?></p></div></div></div>
                        <div class="col-md-3"><div class="card"><div class="card-body"><h5>Not Seen</h5><p><?= $seen_stats['Not Seen'] ?? 0 ?></p></div></div></div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h5>Booking Priorities</h5>
                            <ul class="list-group">
                                <?php foreach ($priority_stats as $priority => $count): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <?= htmlspecialchars($priority) ?>
                                        <span class="badge bg-primary rounded-pill"><?= $count ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5>Not Seen Reasons</h5>
                            <ul class="list-group">
                                <?php foreach ($not_seen_reasons as $reason => $count): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <?= htmlspecialchars($reason) ?>
                                        <span class="badge bg-danger rounded-pill"><?= $count ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h5>Clinics Seen (Confirmed Only)</h5>
                        <ul class="list-group">
                            <?php foreach ($clinic_stats as $clinic => $count): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?= htmlspecialchars($clinic) ?>
                                    <span class="badge bg-success rounded-pill"><?= $count ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'components/script.php'; ?>
</body>
</html>
