<?php
session_start();
date_default_timezone_set('Africa/Nairobi');

include('conf/config.php');
include('conf/checklogin.php');
check_login();

use Dompdf\Dompdf;
require_once 'vendor/autoload.php';

$start_date = $_POST['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? '';
$client_name = trim($_POST['client_name'] ?? '');
$report_records = [];

if (($start_date && $end_date) && (isset($_POST['filter']) || isset($_POST['export_csv']) || isset($_POST['export_pdf']))) {
    $params = [];
    $types = '';
    $where_clauses = ["n.entry_date BETWEEN ? AND ?"];
    $params[] = $start_date;
    $params[] = $end_date;
    $types .= 'ss';

    if (!empty($client_name)) {
        $where_clauses[] = "r.client_name LIKE ?";
        $params[] = '%' . $client_name . '%';
        $types .= 's';
    }

    $query = "
        SELECT 
            n.entry_date, 
            n.psychosocial_assessment, 
            n.plan_of_care, 
            n.created_by, 
            n.created_at, 
            r.client_name
        FROM psychosocial_notes n
        JOIN register_patient r ON n.patient_id = r.id
        WHERE " . implode(' AND ', $where_clauses) . "
        ORDER BY n.entry_date DESC
    ";

    $stmt = $mysqli->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $report_records[] = $row;
    }
    $stmt->close();
}

if (isset($_POST['export_csv']) && $report_records) {
    header('Content-Type: text/csv');
    header("Content-Disposition: attachment; filename=psychosocial_notes_{$start_date}_to_{$end_date}.csv");
    $output = fopen('php://output', 'w');
    fputcsv($output, ['#', 'Patient Name', 'Entry Date', 'Psychosocial Assessment', 'Plan of Care', 'Created By', 'Created At']);
    $i = 1;
    foreach ($report_records as $row) {
        fputcsv($output, [
            $i++,
            $row['client_name'],
            $row['entry_date'],
            $row['psychosocial_assessment'],
            $row['plan_of_care'],
            $row['created_by'],
            $row['created_at']
        ]);
    }
    fclose($output);
    exit;
}

if (isset($_POST['export_pdf']) && $report_records) {
    $generated_date = date('Y-m-d H:i:s');
    $html = '
<style>
    h1, h3, p { text-align: center; margin: 0; padding: 0; }
    h1 { font-size: 20px; margin-bottom: 5px; }
    h3 { font-size: 16px; margin-bottom: 5px; }
    .report-range { margin-bottom: 5px; font-size: 14px; }
    .generated-date { margin-bottom: 20px; font-size: 12px; text-align: center; }
    table { font-size: 12px; border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #000; padding: 4px; }
    @page { margin: 100px 50px 60px 50px; }
    body::before {
        content: "JOOTRH Psychosocial Notes";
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
    <h3>Psychosocial Notes Report</h3>
    <p class="report-range"><strong>Date Range:</strong> ' . htmlspecialchars($start_date) . ' to ' . htmlspecialchars($end_date) . '</p>';
    
    if (!empty($client_name)) {
        $html .= '<p class="report-range"><strong>Patient:</strong> ' . htmlspecialchars($client_name) . '</p>';
    }

    $html .= '<p class="generated-date"><strong>Date Generated:</strong> ' . $generated_date . '</p>
    <table>
        <thead>
            <tr>
                <th>#</th><th>Patient Name</th><th>Entry Date</th><th>Psychosocial Assessment</th><th>Plan of Care</th><th>Created By</th><th>Created At</th>
            </tr>
        </thead><tbody>';

    $i = 1;
    foreach ($report_records as $row) {
        $html .= '<tr>
            <td>' . $i++ . '</td>
            <td>' . htmlspecialchars($row['client_name']) . '</td>
            <td>' . $row['entry_date'] . '</td>
            <td>' . htmlspecialchars($row['psychosocial_assessment']) . '</td>
            <td>' . htmlspecialchars($row['plan_of_care']) . '</td>
            <td>' . htmlspecialchars($row['created_by']) . '</td>
            <td>' . $row['created_at'] . '</td>
        </tr>';
    }

    $html .= '</tbody></table>';
    $html .= '<footer><script type="text/php">
        if (isset($pdf)) {
            $pdf->page_script("if ($PAGE_COUNT > 1) { 
                $font = $fontMetrics->get_font(\'Helvetica\', \'normal\'); 
                $size = 10; 
                $pdf->text(270, 820, \'Page \' . $PAGE_NUM . \' of \' . $PAGE_COUNT, $font, $size); 
            }");
        }
    </script></footer>';
    $html .= '</body></html>';

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream("psychosocial_notes_{$start_date}_to_{$end_date}.pdf");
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
                    <h3>Psychosocial Notes Report</h3>

                    <form method="POST" class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label>Patient Name (optional)</label>
                            <div class="position-relative">
                                <input type="text" name="client_name" id="client_name" class="form-control" value="<?= htmlspecialchars($client_name) ?>" autocomplete="off">
                                <div id="client_suggestions" class="list-group position-absolute w-100" style="z-index: 1000;"></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" required value="<?= htmlspecialchars($start_date) ?>">
                        </div>
                        <div class="col-md-3">
                            <label>End Date</label>
                            <input type="date" name="end_date" class="form-control" required value="<?= htmlspecialchars($end_date) ?>">
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" name="filter" class="btn btn-primary me-2">Filter</button>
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
                                    <th>Patient Name</th>
                                    <th>Entry Date</th>
                                    <th>Psychosocial Assessment</th>
                                    <th>Plan of Care</th>
                                    <th>Created By</th>
                                    <th>Created At</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                foreach ($report_records as $row) {
                                    echo "<tr>
                                        <td>{$i}</td>
                                        <td>" . htmlspecialchars($row['client_name']) . "</td>
                                        <td>{$row['entry_date']}</td>
                                        <td>" . htmlspecialchars($row['psychosocial_assessment']) . "</td>
                                        <td>" . htmlspecialchars($row['plan_of_care']) . "</td>
                                        <td>" . htmlspecialchars($row['created_by']) . "</td>
                                        <td>{$row['created_at']}</td>
                                    </tr>";
                                    $i++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <?php } elseif (isset($_POST['filter'])) { ?>
                        <div class="alert alert-info">No psychosocial notes found for the selected filters.</div>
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

<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('client_name');
    const suggestionBox = document.getElementById('client_suggestions');

    input.addEventListener('keyup', function () {
        const query = this.value;

        if (query.length < 2) {
            suggestionBox.innerHTML = '';
            return;
        }

        fetch(`search_clients.php?term=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                suggestionBox.innerHTML = '';
                if (data.length) {
                    data.forEach(name => {
                        const div = document.createElement('div');
                        div.classList.add('list-group-item', 'list-group-item-action');
                        div.textContent = name;
                        div.addEventListener('click', () => {
                            input.value = name;
                            suggestionBox.innerHTML = '';
                        });
                        suggestionBox.appendChild(div);
                    });
                }
            })
            .catch(error => console.error('Error:', error));
    });

    document.addEventListener('click', (e) => {
        if (!suggestionBox.contains(e.target) && e.target !== input) {
            suggestionBox.innerHTML = '';
        }
    });
});
</script>

<?php include 'components/script.php'; ?>
</body>
</html>
