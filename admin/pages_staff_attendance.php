<?php
session_start();
date_default_timezone_set('Africa/Nairobi');

include('conf/config.php');
include('conf/checklogin.php');
check_login();

use Dompdf\Dompdf;
require_once 'vendor/autoload.php';

$name = trim($_GET['name'] ?? '');
$report_records = [];

// Pagination
$records_per_page = 10;
$current_page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($current_page - 1) * $records_per_page;

// Filters
$params = [];
$types = '';
$where_clauses = [];

if (!empty($name)) {
    $where_clauses[] = "name LIKE ?";
    $params[] = '%' . $name . '%';
    $types .= 's';
}

// Total records for pagination
$count_query = "SELECT COUNT(*) as total FROM ib_clients" . (count($where_clauses) ? " WHERE " . implode(' AND ', $where_clauses) : '');
$stmt = $mysqli->prepare($count_query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$total_rows = $result->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $records_per_page);
$stmt->close();

// Fetch paginated results (client_number removed)
$query = "SELECT name, national_id, phone, address, ward, email, acc_type 
          FROM ib_clients " . 
          (count($where_clauses) ? "WHERE " . implode(' AND ', $where_clauses) : '') . 
          " ORDER BY name ASC 
          LIMIT $records_per_page OFFSET $offset";
$stmt = $mysqli->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$report_records = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Handle export limit
$export_limit = $_POST['export_limit'] ?? 'all';
$limit_clause = "";
if ($export_limit !== 'all') {
    $export_limit = (int)$export_limit;
    $limit_clause = "LIMIT $export_limit";
}

// Re-fetch all matching records for export
if ((isset($_POST['export_csv']) || isset($_POST['export_pdf']))) {
    $export_query = "SELECT name, national_id, phone, address, ward, email, acc_type 
                     FROM ib_clients " . 
                     (count($where_clauses) ? "WHERE " . implode(' AND ', $where_clauses) : '') . 
                     " ORDER BY name ASC $limit_clause";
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
    header("Content-Disposition: attachment; filename=staff_report.csv");
    $output = fopen('php://output', 'w');
    fputcsv($output, ['#', 'Name', 'National ID', 'Phone', 'Address', 'Ward', 'Email', 'Account Type']);
    $i = 1;
    foreach ($report_records as $row) {
        fputcsv($output, [$i++, $row['name'], $row['national_id'], $row['phone'], $row['address'], $row['ward'], $row['email'], $row['acc_type']]);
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
    .generated-date { margin-bottom: 20px; font-size: 12px; text-align: center; }
    table { font-size: 12px; border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #000; padding: 4px; }
    @page { margin: 100px 50px 60px 50px; }
    body::before {
        content: "JOOTRH Staff Report";
        position: fixed;
        top: 40%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-30deg);
        font-size: 48px;
        color: rgba(0, 0, 0, 0.08);
        z-index: -1;
        white-space: nowrap;
    }
    footer {
        position: fixed; 
        bottom: -40px; 
        left: 0; 
        right: 0; 
        height: 30px; 
        text-align: center; 
        font-size: 12px;
    }
</style>
<html><body>
    <h1>JOOTRH HOSPITAL</h1>
    <h3>Staff List Report</h3>';

    if (!empty($name)) {
        $html .= '<p><strong>Filtered by Name:</strong> ' . htmlspecialchars($name) . '</p>';
    }

    $html .= '<p class="generated-date"><strong>Date Generated:</strong> ' . $generated_date . '</p>
    <table>
        <thead>
            <tr>
                <th>#</th><th>Name</th><th>National ID</th><th>Phone</th><th>Address</th><th>Ward</th><th>Email</th><th>Account Type</th>
            </tr>
        </thead><tbody>';

    $i = 1;
    foreach ($report_records as $row) {
        $html .= '<tr>
            <td>' . $i++ . '</td>
            <td>' . htmlspecialchars($row['name']) . '</td>
            <td>' . htmlspecialchars($row['national_id']) . '</td>
            <td>' . htmlspecialchars($row['phone']) . '</td>
            <td>' . htmlspecialchars($row['address']) . '</td>
            <td>' . htmlspecialchars($row['ward']) . '</td>
            <td>' . htmlspecialchars($row['email']) . '</td>
            <td>' . htmlspecialchars($row['acc_type']) . '</td>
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
    $dompdf->stream("staff_report.pdf");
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
                    <h3>Staff Report</h3>

                    <form method="GET" class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label>Search Name (optional)</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($name) ?>" autocomplete="off">
                        </div>
                        <div class="col-md-8 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">Filter</button>
                            <button type="button" class="btn btn-secondary" onclick="window.print();">Print</button>
                        </div>
                    </form>

                    <?php if ($report_records) { ?>
                    <form method="POST" class="d-flex align-items-end mb-3">
                        <input type="hidden" name="name" value="<?= htmlspecialchars($name) ?>">

                        <div class="me-2">
                            <label class="form-label">Export Limit</label>
                            <select name="export_limit" class="form-select">
                                <option value="10">Top 10</option>
                                <option value="20">Top 20</option>
                                <option value="50">Top 50</option>
                                <option value="100">Top 100</option>
                                <option value="all" selected>Export All</option>
                            </select>
                        </div>

                        <div class="d-flex">
                            <button type="submit" name="export_csv" class="btn btn-success btn-sm me-2 mt-4">Export CSV</button>
                            <button type="submit" name="export_pdf" class="btn btn-danger btn-sm mt-4">Export PDF</button>
                        </div>
                    </form>

                    <div class="table-responsive print-area mt-3">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>National ID</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>Ward</th>
                                    <th>Email</th>
                                    <th>Account Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1 + $offset;
                                foreach ($report_records as $row) {
                                    echo "<tr>
                                        <td>{$i}</td>
                                        <td>" . htmlspecialchars($row['name']) . "</td>
                                        <td>" . htmlspecialchars($row['national_id']) . "</td>
                                        <td>" . htmlspecialchars($row['phone']) . "</td>
                                        <td>" . htmlspecialchars($row['address']) . "</td>
                                        <td>" . htmlspecialchars($row['ward']) . "</td>
                                        <td>" . htmlspecialchars($row['email']) . "</td>
                                        <td>" . htmlspecialchars($row['acc_type']) . "</td>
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
                                        <a class="page-link" href="?page=<?= $page ?>&name=<?= urlencode($name) ?>">
                                            <?= $page ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>

                    <?php } else { ?>
                        <div class="alert alert-info">No staff found.</div>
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
