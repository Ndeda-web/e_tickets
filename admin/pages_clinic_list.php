<?php
session_start();
date_default_timezone_set('Africa/Nairobi');

include('conf/config.php');
include('conf/checklogin.php');
check_login();

use Dompdf\Dompdf;
require_once 'vendor/autoload.php';

$clinic_day = trim($_GET['clinic_day'] ?? '');
$report_records = [];

// Pagination setup
$records_per_page = 10;
$current_page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($current_page - 1) * $records_per_page;

// Filters
$params = [];
$types = '';
$where_clauses = [];

if (!empty($clinic_day)) {
    $where_clauses[] = "c.clinic_days LIKE ?";
    $params[] = '%' . $clinic_day . '%';
    $types .= 's';
}

// Count total records
$count_query = "SELECT COUNT(*) as total 
                FROM clinic_capacity c 
                JOIN departments d ON c.department_id = d.id " .
                (count($where_clauses) ? "WHERE " . implode(' AND ', $where_clauses) : '');
$stmt = $mysqli->prepare($count_query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$total_rows = $result->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $records_per_page);
$stmt->close();

// Fetch paginated records
$query = "SELECT c.id, c.department_id, c.capacity, c.clinic_days, c.created_at, c.updated_at,
                 c.allow_overbook, c.overbook_capacity, c.max_age, d.name AS clinic_name 
          FROM clinic_capacity c 
          JOIN departments d ON c.department_id = d.id " .
          (count($where_clauses) ? "WHERE " . implode(' AND ', $where_clauses) : '') .
          " ORDER BY c.created_at DESC 
            LIMIT $records_per_page OFFSET $offset";
$stmt = $mysqli->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$report_records = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Export
$export_limit = $_POST['export_limit'] ?? 'all';
$limit_clause = ($export_limit !== 'all') ? "LIMIT " . (int)$export_limit : "";

if (isset($_POST['export_csv']) || isset($_POST['export_pdf'])) {
    $export_query = "SELECT c.id, c.department_id, c.capacity, c.clinic_days, c.created_at, c.updated_at,
                            c.allow_overbook, c.overbook_capacity, c.max_age, d.name AS clinic_name 
                     FROM clinic_capacity c 
                     JOIN departments d ON c.department_id = d.id " .
                     (count($where_clauses) ? "WHERE " . implode(' AND ', $where_clauses) : '') .
                     " ORDER BY c.created_at DESC $limit_clause";
    $stmt = $mysqli->prepare($export_query);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $report_records = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

// Export CSV
if (isset($_POST['export_csv']) && $report_records) {
    header('Content-Type: text/csv');
    header("Content-Disposition: attachment; filename=clinic_capacity_report.csv");
    $output = fopen('php://output', 'w');
    fputcsv($output, ['#', 'Clinic Name', 'Capacity', 'Clinic Days', 'Allow Overbook', 'Overbook Capacity', 'Max Age', 'Created At', 'Updated At']);
    $i = 1;
    foreach ($report_records as $row) {
        fputcsv($output, [
            $i++, 
            $row['clinic_name'],
            $row['capacity'], 
            $row['clinic_days'], 
            $row['allow_overbook'] ? 'Yes' : 'No',
            $row['overbook_capacity'],
            $row['max_age'],
            $row['created_at'], 
            $row['updated_at']
        ]);
    }
    fclose($output);
    exit;
}

// Export PDF
if (isset($_POST['export_pdf']) && $report_records) {
    $generated_date = date('Y-m-d H:i:s');
    $html = '
    <style>
        h1, h3, p { text-align: center; margin: 0; padding: 0; }
        h1 { font-size: 20px; margin-bottom: 5px; }
        h3 { font-size: 16px; margin-bottom: 5px; }
        table { font-size: 10px; border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 4px; }
        .generated-date { margin-bottom: 20px; font-size: 12px; text-align: center; }
        footer { position: fixed; bottom: -40px; left: 0; right: 0; height: 30px; text-align: center; font-size: 12px; }
        @page { margin: 100px 50px 60px 50px; }
    </style>
    <html><body>
        <h1>JOOTRH HOSPITAL</h1>
        <h3>Clinic Capacity Report</h3>';

    if (!empty($clinic_day)) {
        $html .= '<p><strong>Filtered by Clinic Day:</strong> ' . htmlspecialchars($clinic_day) . '</p>';
    }

    $html .= '<p class="generated-date"><strong>Generated:</strong> ' . $generated_date . '</p>
        <table>
            <thead>
                <tr>
                    <th>#</th><th>Clinic Name</th><th>Capacity</th><th>Clinic Days</th>
                    <th>Allow Overbook</th><th>Overbook Capacity</th><th>Max Age</th>
                    <th>Created At</th><th>Updated At</th>
                </tr>
            </thead><tbody>';

    $i = 1;
    foreach ($report_records as $row) {
        $html .= '<tr>
            <td>' . $i++ . '</td>
            <td>' . htmlspecialchars($row['clinic_name']) . '</td>
            <td>' . htmlspecialchars($row['capacity']) . '</td>
            <td>' . htmlspecialchars($row['clinic_days']) . '</td>
            <td>' . ($row['allow_overbook'] ? 'Yes' : 'No') . '</td>
            <td>' . htmlspecialchars($row['overbook_capacity']) . '</td>
            <td>' . htmlspecialchars($row['max_age']) . '</td>
            <td>' . htmlspecialchars($row['created_at']) . '</td>
            <td>' . htmlspecialchars($row['updated_at']) . '</td>
        </tr>';
    }

    $html .= '</tbody></table>
    <footer><script type="text/php">
        if (isset($pdf)) {
            $pdf->page_script("if ($PAGE_COUNT > 1) {
                $font = $fontMetrics->get_font(\'Helvetica\', \'normal\');
                $size = 10;
                $pdf->text(270, 820, \'Page \' . $PAGE_NUM . \' of \' . $PAGE_COUNT, $font, $size);
            }");
        }
    </script></footer>
</body></html>';

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("clinic_capacity_report.pdf");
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
                    <h3>Clinic Capacity Report</h3>

                    <form method="GET" class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label>Filter by Clinic Day</label>
                            <input type="text" name="clinic_day" class="form-control" value="<?= htmlspecialchars($clinic_day) ?>" autocomplete="off" placeholder="e.g. Monday">
                        </div>
                        <div class="col-md-8 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">Filter</button>
                            <button type="button" class="btn btn-secondary" onclick="window.print();">Print</button>
                        </div>
                    </form>

                    <?php if ($report_records) { ?>
                    <form method="POST" class="d-flex align-items-end mb-3">
                        <input type="hidden" name="clinic_day" value="<?= htmlspecialchars($clinic_day) ?>">

                        <div class="me-2">
                            <label class="form-label">Export Limit</label>
                            <select name="export_limit" class="form-select">
                                <option value="10">Top 10</option>
                                <option value="20">Top 20</option>
                                <option value="50">Top 50</option>
                                <option value="all" selected>Export All</option>
                            </select>
                        </div>

                        <div class="d-flex">
                            <button type="submit" name="export_csv" class="btn btn-success btn-sm me-2 mt-4">Export CSV</button>
                            <button type="submit" name="export_pdf" class="btn btn-danger btn-sm mt-4">Export PDF</button>
                        </div>
                    </form>

                    <div class="table-responsive print-area">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th><th>Clinic Name</th><th>Capacity</th><th>Clinic Days</th>
                                    <th>Allow Overbook</th><th>Overbook Capacity</th><th>Max Age</th>
                                    <th>Created At</th><th>Updated At</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1 + $offset;
                                foreach ($report_records as $row) {
                                    echo "<tr>
                                        <td>{$i}</td>
                                        <td>" . htmlspecialchars($row['clinic_name']) . "</td>
                                        <td>" . htmlspecialchars($row['capacity']) . "</td>
                                        <td>" . htmlspecialchars($row['clinic_days']) . "</td>
                                        <td>" . ($row['allow_overbook'] ? 'Yes' : 'No') . "</td>
                                        <td>" . htmlspecialchars($row['overbook_capacity']) . "</td>
                                        <td>" . htmlspecialchars($row['max_age']) . "</td>
                                        <td>" . htmlspecialchars($row['created_at']) . "</td>
                                        <td>" . htmlspecialchars($row['updated_at']) . "</td>
                                    </tr>";
                                    $i++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($total_pages > 1): ?>
                        <nav aria-label="Page navigation">
                            <ul class="pagination justify-content-center mt-3">
                                <?php for ($page = 1; $page <= $total_pages; $page++): ?>
                                    <li class="page-item <?= $page == $current_page ? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $page ?>&clinic_day=<?= urlencode($clinic_day) ?>">
                                            <?= $page ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>

                    <?php } else { ?>
                        <div class="alert alert-info">No clinic capacity records found.</div>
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
