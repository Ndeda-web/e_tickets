<?php
session_start();
date_default_timezone_set('Africa/Nairobi');

include('conf/config.php');
include('conf/checklogin.php');
check_login();

use Dompdf\Dompdf;
require_once 'vendor/autoload.php';

$combined_rights_records = [];

// Admins
$admin_query = "
    SELECT 
        a.admin_id AS id,
        a.name,
        a.email,
        a.number AS phone,
        'Admin' AS user_type,
        GROUP_CONCAT(p.name ORDER BY p.menu_order SEPARATOR ', ') AS privileges
    FROM ib_admin a
    LEFT JOIN admin_privileges ap ON a.admin_id = ap.admin_id
    LEFT JOIN privileges p ON ap.privilege_id = p.id
    GROUP BY a.admin_id
";

// Clients/Staff
$client_query = "
    SELECT 
        c.client_id AS id,
        c.name,
        c.email,
        c.phone,
        'Client/Staff' AS user_type,
        GROUP_CONCAT(p.name ORDER BY p.menu_order SEPARATOR ', ') AS privileges
    FROM ib_clients c
    LEFT JOIN user_privileges up ON c.client_id = up.user_id
    LEFT JOIN privileges p ON up.privilege_id = p.id
    GROUP BY c.client_id
";

// Run and combine
$admin_result = $mysqli->query($admin_query);
$client_result = $mysqli->query($client_query);

if ($admin_result) {
    while ($row = $admin_result->fetch_assoc()) {
        $combined_rights_records[] = $row;
    }
}
if ($client_result) {
    while ($row = $client_result->fetch_assoc()) {
        $combined_rights_records[] = $row;
    }
}

// Export to CSV
if (isset($_POST['export_csv']) && $combined_rights_records) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="combined_rights_report.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['#', 'Name', 'Email', 'Phone', 'User Type', 'Privileges']);
    $i = 1;
    foreach ($combined_rights_records as $row) {
        fputcsv($output, [$i++, $row['name'], $row['email'], $row['phone'], $row['user_type'], $row['privileges']]);
    }
    fclose($output);
    exit;
}

// Export to PDF
if (isset($_POST['export_pdf']) && $combined_rights_records) {
    $html = '
    <style>
        h1, p { text-align: center; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #000; padding: 4px; }
        @page { margin: 100px 50px 60px 50px; }
        body::before {
            content: "Combined Rights Report";
            position: fixed;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 48px;
            color: rgba(0, 0, 0, 0.08);
            z-index: -1;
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
    <h3>Combined Admin + Client/Staff Rights Report</h3>
    <p><strong>Date Generated:</strong> ' . date('Y-m-d H:i:s') . '</p>
    <table>
        <thead>
            <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>User Type</th><th>Privileges</th></tr>
        </thead>
        <tbody>';
    $i = 1;
    foreach ($combined_rights_records as $row) {
        $html .= '<tr>
            <td>' . $i++ . '</td>
            <td>' . htmlspecialchars($row['name']) . '</td>
            <td>' . htmlspecialchars($row['email']) . '</td>
            <td>' . htmlspecialchars($row['phone']) . '</td>
            <td>' . $row['user_type'] . '</td>
            <td>' . htmlspecialchars($row['privileges']) . '</td>
        </tr>';
    }
    $html .= '</tbody></table>
    <footer><script type="text/php">
        if (isset($pdf)) {
            $pdf->page_script("if ($PAGE_COUNT > 1) {
                \$font = \$fontMetrics->get_font(\'Helvetica\', \'normal\');
                \$size = 10;
                \$pdf->text(270, 820, \'Page \' . \$PAGE_NUM . \' of \' . \$PAGE_COUNT, \$font, \$size);
            }");
        }
    </script></footer>
    </body></html>';

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("combined_rights_report.pdf");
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
                    <h3>Combined Admin + Client/Staff Rights Report</h3>

                    <form method="POST" class="mb-3">
                        <button type="submit" name="export_csv" class="btn btn-success btn-sm me-2">Export CSV</button>
                        <button type="submit" name="export_pdf" class="btn btn-danger btn-sm">Export PDF</button>
                        <button type="button" class="btn btn-secondary btn-sm ms-2" onclick="window.print();">Print</button>
                    </form>

                    <?php if ($combined_rights_records) { ?>
                        <div class="table-responsive print-area">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>User Type</th>
                                        <th>Assigned Privileges</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1;
                                    foreach ($combined_rights_records as $row) { ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><?= htmlspecialchars($row['name']) ?></td>
                                            <td><?= htmlspecialchars($row['email']) ?></td>
                                            <td><?= htmlspecialchars($row['phone']) ?></td>
                                            <td><?= $row['user_type'] ?></td>
                                            <td><?= htmlspecialchars($row['privileges']) ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } else { ?>
                        <div class="alert alert-info mt-3">No rights records found.</div>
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
    form, button, aside, nav, header { display: none !important; }
}
</style>

<?php include 'components/script.php'; ?>
</body>
</html>
