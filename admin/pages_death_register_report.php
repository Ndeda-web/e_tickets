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

$where_clause = "death_date BETWEEN ? AND ?";

// Fetch stats
$total_deaths = fetch_stats($mysqli, "SELECT 'Total' as label, COUNT(*) AS total FROM deaths_register WHERE $where_clause", $start_date, $end_date);
$gender_stats = fetch_stats($mysqli, "SELECT gender, COUNT(*) AS total FROM deaths_register WHERE $where_clause GROUP BY gender", $start_date, $end_date, 'gender');
$place_stats  = fetch_stats($mysqli, "SELECT place_of_death, COUNT(*) AS total FROM deaths_register WHERE $where_clause GROUP BY place_of_death", $start_date, $end_date, 'place_of_death');
$county_stats = fetch_stats($mysqli, "SELECT county, COUNT(*) AS total FROM deaths_register WHERE $where_clause GROUP BY county", $start_date, $end_date, 'county');
$subcounty_stats = fetch_stats($mysqli, "SELECT sub_county, COUNT(*) AS total FROM deaths_register WHERE $where_clause GROUP BY sub_county", $start_date, $end_date, 'sub_county');
$diagnosis_stats = fetch_stats($mysqli, "SELECT diagnosis, COUNT(*) AS total FROM deaths_register WHERE $where_clause GROUP BY diagnosis", $start_date, $end_date, 'diagnosis');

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

    <h2>Deaths Register Report</h2>
    <h4>From <?= $start_date ?> to <?= $end_date ?></h4>

    <table>
        <tr><th>Total Deaths</th><td><?= $total_deaths['Total'] ?? 0 ?></td></tr>
    </table>

    <h4 class="section-title">Deaths by Gender</h4>
    <table>
        <tr><th>Gender</th><th>Count</th></tr>
        <?php foreach ($gender_stats as $k => $v): ?>
            <tr><td><?= htmlspecialchars($k) ?></td><td><?= $v ?></td></tr>
        <?php endforeach; ?>
    </table>

    <h4 class="section-title">Deaths by Place of Death</h4>
    <table>
        <tr><th>Place of Death</th><th>Count</th></tr>
        <?php foreach ($place_stats as $k => $v): ?>
            <tr><td><?= htmlspecialchars($k) ?></td><td><?= $v ?></td></tr>
        <?php endforeach; ?>
    </table>

    <h4 class="section-title">Deaths by County</h4>
    <table>
        <tr><th>County</th><th>Count</th></tr>
        <?php foreach ($county_stats as $k => $v): ?>
            <tr><td><?= htmlspecialchars($k) ?></td><td><?= $v ?></td></tr>
        <?php endforeach; ?>
    </table>

    <h4 class="section-title">Deaths by Sub County</h4>
    <table>
        <tr><th>Sub County</th><th>Count</th></tr>
        <?php foreach ($subcounty_stats as $k => $v): ?>
            <tr><td><?= htmlspecialchars($k) ?></td><td><?= $v ?></td></tr>
        <?php endforeach; ?>
    </table>

    <h4 class="section-title">Deaths by Diagnosis</h4>
    <table>
        <tr><th>Diagnosis</th><th>Count</th></tr>
        <?php foreach ($diagnosis_stats as $k => $v): ?>
            <tr><td><?= htmlspecialchars($k) ?></td><td><?= $v ?></td></tr>
        <?php endforeach; ?>
    </table>

    <?php
    $html = ob_get_clean();

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream("Deaths_Report_{$start_date}_to_{$end_date}.pdf", ["Attachment" => true]);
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

                    <h4>Deaths Analysis (<?= $start_date ?> to <?= $end_date ?>)</h4>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5>Total Deaths</h5>
                                    <p><?= $total_deaths['Total'] ?? 0 ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h5>Deaths by Gender</h5>
                            <ul class="list-group">
                                <?php foreach ($gender_stats as $gender => $count): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <?= htmlspecialchars($gender) ?>
                                        <span class="badge bg-primary rounded-pill"><?= $count ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div class="col-md-6">
                            <h5>Deaths by Place of Death</h5>
                            <ul class="list-group">
                                <?php foreach ($place_stats as $place => $count): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <?= htmlspecialchars($place) ?>
                                        <span class="badge bg-danger rounded-pill"><?= $count ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h5>Deaths by County</h5>
                            <ul class="list-group">
                                <?php foreach ($county_stats as $county => $count): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <?= htmlspecialchars($county) ?>
                                        <span class="badge bg-success rounded-pill"><?= $count ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div class="col-md-6">
                            <h5>Deaths by Sub County</h5>
                            <ul class="list-group">
                                <?php foreach ($subcounty_stats as $sub => $count): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <?= htmlspecialchars($sub) ?>
                                        <span class="badge bg-warning rounded-pill"><?= $count ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h5>Deaths by Diagnosis</h5>
                        <ul class="list-group">
                            <?php foreach ($diagnosis_stats as $diag => $count): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?= htmlspecialchars($diag) ?>
                                    <span class="badge bg-secondary rounded-pill"><?= $count ?></span>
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
