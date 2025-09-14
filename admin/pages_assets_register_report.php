<?php
session_start();
date_default_timezone_set('Africa/Nairobi');

include('conf/config.php');
include('conf/checklogin.php');
check_login();

use Dompdf\Dompdf;
require_once 'vendor/autoload.php';

// Retrieve filters
$branch        = trim($_POST['branch'] ?? '');
$item_category = trim($_POST['item_category'] ?? '');
$report_records = [];

// 🔹 Get branches from hospital_branches
$branches = [];
$branch_query = $mysqli->query("SELECT id, branch_name FROM hospital_branches ORDER BY branch_name ASC");
while ($b = $branch_query->fetch_assoc()) {
    $branches[] = $b;
}

// 🔹 Get item categories dynamically
$item_categories = [];
$cat_query = $mysqli->query("SELECT id, name FROM items ORDER BY name ASC");
while ($c = $cat_query->fetch_assoc()) {
    $item_categories[] = $c;
}

// 🔹 Fetch records if filters applied
if (isset($_POST['filter']) || isset($_POST['export_csv']) || isset($_POST['export_pdf'])) {
    $params = [];
    $types  = '';
    $where_clauses = [];

    if (!empty($branch)) {
        $where_clauses[] = "a.branch = ?";
        $params[] = $branch;
        $types   .= 's';
    }

    if (!empty($item_category)) {
        $where_clauses[] = "a.item_category = ?";
        $params[] = $item_category;
        $types   .= 's';
    }

    $query = "
        SELECT 
            a.id,
            i.name AS item_category,
            a.item_description,
            a.serial_number,
            a.purchase_date,
            a.vendor,
            a.assigned_user,
            d.name AS department,
            hb.branch_name AS branch,
            a.warranty_maintenance,
            a.license_info,
            a.created_by,
            a.created_at,
            a.warranty_months,
            a.warranty_expiry,
            a.attachment_path,
            a.status
        FROM ict_assets a
        LEFT JOIN items i ON a.item_category = i.id
        LEFT JOIN departments d ON a.department = d.id
        LEFT JOIN hospital_branches hb ON a.branch = hb.id
    ";

    if ($where_clauses) {
        $query .= " WHERE " . implode(' AND ', $where_clauses);
    }

    $query .= " ORDER BY a.purchase_date DESC";

    $stmt = $mysqli->prepare($query);
    if ($params) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $report_records[] = $row;
    }
    $stmt->close();
}

/* ---------------------- EXPORT CSV ---------------------- */
if (isset($_POST['export_csv']) && !empty($report_records)) {
    header('Content-Type: text/csv');
    header("Content-Disposition: attachment; filename=ict_assets_report.csv");
    $output = fopen('php://output', 'w');
    fputcsv($output, [
        'ID','Category','Description','Serial Number','Purchase Date',
        'Vendor','Assigned User','Department','Branch','Warranty/Maintenance',
        'License Info','Warranty Months','Warranty Expiry','Attachment',
        'Status','Created By','Created At'
    ]);
    foreach ($report_records as $row) {
        fputcsv($output, [
            $row['id'],
            $row['item_category'],
            $row['item_description'],
            $row['serial_number'],
            $row['purchase_date'],
            $row['vendor'],
            $row['assigned_user'],
            $row['department'],
            $row['branch'],
            $row['warranty_maintenance'],
            $row['license_info'],
            $row['warranty_months'],
            $row['warranty_expiry'],
            $row['attachment_path'],
            $row['status'],
            $row['created_by'],
            $row['created_at']
        ]);
    }
    fclose($output);
    exit;
}

/* ---------------------- EXPORT PDF ---------------------- */
if (isset($_POST['export_pdf']) && !empty($report_records)) {
    $generated_date = date('Y-m-d H:i:s');
    $branch_label = $branch !== '' ? array_column(array_filter($branches, fn($b) => $b['id'] == $branch), 'branch_name')[0] : 'All Branches';
    $category_label = $item_category !== '' ? array_column(array_filter($item_categories, fn($c) => $c['id'] == $item_category), 'name')[0] : 'All Categories';

    $html = '
<html>
<head>
<style>
body { font-family: DejaVu Sans, Helvetica, Arial, sans-serif; font-size: 9px; }
h1, h3, p { margin: 0; padding: 0; text-align: center; }
h1 { font-size: 18px; margin-bottom: 4px; }
h3 { font-size: 12px; margin-bottom: 6px; }
.meta { font-size: 9px; margin: 2px 0; text-align: center; }
.divider { border-bottom: 1px solid #000; margin: 8px 0; }

table { border-collapse: collapse; width: 100%; font-size: 8px; table-layout: fixed; margin-top: 5px; }
th, td { border: 0.5px solid #444; padding: 3px; word-break: break-word; white-space: nowrap; }
th { background: #f2f2f2; font-weight: bold; }
tr:nth-child(even) { background: #fafafa; }

@page { margin: 160px 20px 70px 20px; }
header { position: fixed; top: -140px; left: 0; right: 0; text-align: center; }
footer { position: fixed; bottom: -60px; left: 0; right: 0; height: 40px; text-align: center; font-size: 9px; color: #555; }
</style>
</head>
<body>

<header>
<h1>JOOTRH HOSPITAL</h1>
<h3>ICT Assets Report</h3>
<div class="divider"></div>
<p class="meta"><strong>Branch:</strong> ' . htmlspecialchars($branch_label) . '</p>
<p class="meta"><strong>Category:</strong> ' . htmlspecialchars($category_label) . '</p>
</header>

<p class="meta" style="text-align:center; margin-bottom:5px;"><strong>Total Records:</strong> ' . count($report_records) . '</p>

<main>
<table>
<thead>
<tr>
<th>ID</th><th>Category</th><th>Description</th><th>Serial Number</th>
<th>Purchase Date</th><th>Vendor</th><th>User</th><th>Department</th>
<th>Branch</th><th>Warranty</th><th>License</th>
<th>Warr. Months</th><th>Warr. Exp.</th>
<th>Status</th><th>Created By</th><th>Created At</th>
</tr>
</thead>
<tbody>';
foreach ($report_records as $row) {
    $html .= '<tr>
<td>'.(int)$row['id'].'</td>
<td>'.htmlspecialchars($row['item_category']).'</td>
<td>'.htmlspecialchars($row['item_description']).'</td>
<td>'.htmlspecialchars($row['serial_number']).'</td>
<td>'.htmlspecialchars($row['purchase_date']).'</td>
<td>'.htmlspecialchars($row['vendor']).'</td>
<td>'.htmlspecialchars($row['assigned_user']).'</td>
<td>'.htmlspecialchars($row['department']).'</td>
<td>'.htmlspecialchars($row['branch']).'</td>
<td>'.htmlspecialchars($row['warranty_maintenance']).'</td>
<td>'.htmlspecialchars($row['license_info']).'</td>
<td>'.htmlspecialchars($row['warranty_months']).'</td>
<td>'.htmlspecialchars($row['warranty_expiry']).'</td>
<td>'.htmlspecialchars($row['status']).'</td>
<td>'.htmlspecialchars($row['created_by']).'</td>
<td>'.htmlspecialchars($row['created_at']).'</td>
</tr>';
}
$html .= '</tbody></table>
</main>

<footer>
<script type="text/php">
if (isset($pdf)) {
$font = $fontMetrics->get_font("Helvetica", "normal");
$size = 9;
$pdf->page_script("
    $pdf->text(40, 570, \'Generated on: ' . $generated_date . '\', $font, $size);
    $pdf->text(750, 570, \'Page \' . $PAGE_NUM . \' of \' . $PAGE_COUNT, $font, $size);
");
}
</script>
</footer>

</body>
</html>';

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("ict_assets_report.pdf");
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

               <!-- 🔹 Centered Filter Card -->
               <div class="d-flex justify-content-center align-items-center mb-5" style="min-height: 70vh;">
                   <div class="card shadow-lg p-4" style="max-width: 450px; border-radius: 12px; width: 100%;">
                       <div class="card-header text-center bg-primary text-white rounded mb-3">
                           <h5 class="mb-0">Search ICT Assets Report</h5>
                       </div>
                       <form method="POST" class="row g-3">

                           <!-- Branch filter -->
                           <div class="col-12">
                               <label class="form-label"><i class="bi bi-building"></i> Branch</label>
                               <select name="branch" class="form-select form-select-sm">
                                   <option value="">All Branches</option>
                                   <?php foreach ($branches as $b) { ?>
                                       <option value="<?= htmlspecialchars($b['id']) ?>" <?= ($branch == $b['id']) ? 'selected' : '' ?>>
                                           <?= htmlspecialchars($b['branch_name']) ?>
                                       </option>
                                   <?php } ?>
                               </select>
                           </div>

                           <!-- Category filter -->
                           <div class="col-12">
                               <label class="form-label"><i class="bi bi-tags"></i> Item Category</label>
                               <select name="item_category" class="form-select form-select-sm">
                                   <option value="">All Categories</option>
                                   <?php foreach ($item_categories as $c) { ?>
                                       <option value="<?= htmlspecialchars($c['id']) ?>" <?= ($item_category == $c['id']) ? 'selected' : '' ?>>
                                           <?= htmlspecialchars($c['name']) ?>
                                       </option>
                                   <?php } ?>
                               </select>
                           </div>

                           <!-- Filter button -->
                           <div class="col-12">
                               <button type="submit" name="filter" class="btn btn-primary btn-sm w-100">
                                   <i class="bi bi-search"></i> Filter
                               </button>
                           </div>

                           <?php if ($report_records) { ?>
                               <div class="col-12 d-flex gap-2">
                                   <button type="submit" name="export_csv" class="btn btn-success btn-sm flex-fill">
                                       <i class="bi bi-file-earmark-spreadsheet"></i> CSV
                                   </button>
                                   <button type="submit" name="export_pdf" class="btn btn-danger btn-sm flex-fill">
                                       <i class="bi bi-file-earmark-pdf"></i> PDF
                                   </button>
                                   <button type="button" class="btn btn-secondary btn-sm flex-fill" onclick="window.print();">
                                       <i class="bi bi-printer"></i> Print
                                   </button>
                               </div>
                           <?php } ?>
                       </form>
                   </div>
               </div>

            </div>
        </div>
    </div>
</div>
</div>

<?php include 'components/script.php'; ?>
</body>
</html>
