<?php
session_start();
date_default_timezone_set('Africa/Nairobi');

include('conf/config.php');
include('conf/checklogin.php');
check_login();

use Dompdf\Dompdf;
require_once 'vendor/autoload.php';

// Define current quarter range
$month = (int)date('n');
$year = (int)date('Y');

if ($month <= 3) {
    $start_date = "$year-01-01";
    $end_date = "$year-03-31";
} elseif ($month <= 6) {
    $start_date = "$year-04-01";
    $end_date = "$year-06-30";
} elseif ($month <= 9) {
    $start_date = "$year-07-01";
    $end_date = "$year-09-30";
} else {
    $start_date = "$year-10-01";
    $end_date = "$year-12-31";
}

$name = trim($_GET['name'] ?? '');
$report_records = [];

// Pagination setup
$records_per_page = 10;
$current_page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($current_page - 1) * $records_per_page;

// Filters
$params = [$start_date, $end_date];
$types = 'ss';
$where_clauses = ["created_at BETWEEN ? AND ?"];

if (!empty($name)) {
    $where_clauses[] = "created_by LIKE ?";
    $params[] = '%' . $name . '%';
    $types .= 's';
}

// Total records for pagination
$count_query = "SELECT COUNT(DISTINCT created_by) as total FROM psychosocial_notes " . 
               (count($where_clauses) ? "WHERE " . implode(' AND ', $where_clauses) : '');
$stmt = $mysqli->prepare($count_query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$total_rows = $result->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $records_per_page);
$stmt->close();

// Fetch performance data
$query = "SELECT created_by, COUNT(*) as patients_seen 
          FROM psychosocial_notes " .
          (count($where_clauses) ? "WHERE " . implode(' AND ', $where_clauses) : '') .
          " GROUP BY created_by 
            ORDER BY patients_seen DESC 
            LIMIT $records_per_page OFFSET $offset";
$stmt = $mysqli->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $created_by = $row['created_by'];
    $patients_seen = $row['patients_seen'];

    // Count distinct patients within quarter
    $stmt2 = $mysqli->prepare("SELECT COUNT(DISTINCT patient_id) 
                               FROM psychosocial_notes 
                               WHERE created_by = ? AND created_at BETWEEN ? AND ?");
    $stmt2->bind_param('sss', $created_by, $start_date, $end_date);
    $stmt2->execute();
    $stmt2->bind_result($distinct_patients);
    $stmt2->fetch();
    $stmt2->close();

    // Grade
    $grade = "Needs Review";
    if ($distinct_patients >= 20) $grade = "Excellent";
    elseif ($distinct_patients >= 10) $grade = "Good";
    elseif ($distinct_patients >= 5) $grade = "Average";

    // Performance index
    $distinct_patients_weight = $distinct_patients * 2;
    $sessions_weight = $patients_seen * 1;
    $max_score = 60;
    $performance_index = min(100, round((($distinct_patients_weight + $sessions_weight) / $max_score) * 100));

    $report_records[] = [
        'name' => $created_by,
        'patients_seen' => $patients_seen,
        'distinct_patients' => $distinct_patients,
        'grade' => $grade,
        'performance_index' => $performance_index
    ];
}
$stmt->close();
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
                    <h3>Staff Performance Report</h3>
                    <p class="text-muted">
                        Showing data from <strong><?= $start_date ?></strong> to <strong><?= $end_date ?></strong>
                    </p>

                    <form method="GET" class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label>Search Staff Name (optional)</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($name) ?>" autocomplete="off">
                        </div>
                        <div class="col-md-8 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">Filter</button>
                            <button type="button" class="btn btn-secondary" onclick="window.print();">Print</button>
                        </div>
                    </form>

                    <?php if ($report_records) { ?>
                        <div class="table-responsive print-area mt-3">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Staff Name</th>
                                        <th>Sessions Recorded</th>
                                        <th>Unique Patients</th>
                                        <th>Performance Grade & Actions</th>
                                        <th>Performance Index</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1 + $offset;
                                    foreach ($report_records as $row):
                                        $index = $row['performance_index'];
                                        $bar_class = 'bg-danger';
                                        if ($index >= 75) $bar_class = 'bg-success';
                                        elseif ($index >= 50) $bar_class = 'bg-warning';
                                    ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><?= htmlspecialchars($row['name']) ?></td>
                                            <td><?= $row['patients_seen'] ?></td>
                                            <td><?= $row['distinct_patients'] ?></td>
                                            <td>
                                                <strong><?= $row['grade'] ?></strong><br>
                                                <a href="view_log.php?staff=<?= urlencode($row['name']) ?>" class="btn btn-sm btn-info mt-1">View Logs</a>
                                            </td>
                                            <td>
                                                <div class="progress" style="height: 20px;" title="Quarter: <?= $start_date ?> to <?= $end_date ?>">
                                                    <div class="progress-bar <?= $bar_class ?>" role="progressbar"
                                                         style="width: <?= $index ?>%;" aria-valuenow="<?= $index ?>"
                                                         aria-valuemin="0" aria-valuemax="100">
                                                        <?= $index ?>%
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <?php if ($total_pages > 1): ?>
                            <nav aria-label="Page navigation">
                                <ul class="pagination justify-content-center mt-3">
                                    <?php for ($page = 1; $page <= $total_pages; $page++): ?>
                                        <li class="page-item <?= $page == $current_page ? 'active' : '' ?>">
                                            <a class="page-link" href="?page=<?= $page ?>&name=<?= urlencode($name) ?>">
                                                <?= $page ?>
                                            </a>
                                        </li>
                                    <?php endfor; ?>
                                </ul>
                            </nav>
                        <?php endif; ?>
                    <?php } else { ?>
                        <div class="alert alert-info">No staff activity found for this quarter.</div>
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
    form, button, .card, nav, .layout-menu, .layout-navbar { display: none !important; }
}
</style>

<?php include 'components/script.php'; ?>
</body>
</html>
