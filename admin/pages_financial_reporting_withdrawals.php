<?php
session_start();
date_default_timezone_set('Africa/Nairobi');

require_once 'conf/config.php';
require_once 'conf/checklogin.php';
require_once 'vendor/autoload.php';

use Dompdf\Dompdf;

check_login();

$start_date = $_POST['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? '';
$generated_date = date('Y-m-d');
$report_records = [];

if ($start_date && $end_date && (isset($_POST['filter']) || isset($_POST['export_csv']) || isset($_POST['export_pdf']))) {
    $stmt = $mysqli->prepare("
        SELECT * FROM admission_report
        WHERE report_date BETWEEN ? AND ?
        ORDER BY report_date ASC
    ");
    $stmt->bind_param('ss', $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    $report_records = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    $totals_adm = $totals_ref = [
        'casualty' => 0, 'maternity' => 0, 'obama' => 0,
        'rta' => 0, 'prime_care' => 0, 'physical_assault' => 0, 'sexual_assault' => 0
    ];

    foreach ($report_records as $row) {
        foreach ($totals_adm as $key => $_) {
            $totals_adm[$key] += (int)$row["{$key}_admission"];
            $totals_ref[$key] += (int)$row["{$key}_referral"];
        }
    }

    if (isset($_POST['export_csv'])) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="admission_report.csv"');
        $output = fopen('php://output', 'w');
        fputcsv($output, [
            'Report Date', 'Nurse', 'Account Type',
            'Casualty Admission', 'Casualty Referral',
            'Maternity Admission', 'Maternity Referral',
            'Obama Admission', 'Obama Referral',
            'RTA Admission', 'RTA Referral',
            'Prime Care Admission', 'Prime Care Referral',
            'Physical Assault Admission', 'Physical Assault Referral',
            'Sexual Assault Admission', 'Sexual Assault Referral',
            'Created At'
        ]);
        foreach ($report_records as $row) {
            fputcsv($output, [
                $row['report_date'], $row['client_name'], $row['acc_type'],
                $row['casualty_admission'], $row['casualty_referral'],
                $row['maternity_admission'], $row['maternity_referral'],
                $row['obama_admission'], $row['obama_referral'],
                $row['rta_admission'], $row['rta_referral'],
                $row['prime_care_admission'], $row['prime_care_referral'],
                $row['physical_assault_admission'], $row['physical_assault_referral'],
                $row['sexual_assault_admission'], $row['sexual_assault_referral'],
                $row['created_at']
            ]);
        }
        fclose($output);
        exit;
    }

    if (isset($_POST['export_pdf'])) {
        ob_start();
        ?>
        <style>
            body {
                font-family: Arial, sans-serif;
                font-size: 10px;
                position: relative;
            }

            .watermark {
                position: fixed;
                top: 35%;
                left: 10%;
                width: 80%;
                text-align: center;
                font-size: 50px;
                color: rgba(0, 0, 0, 0.08);
                transform: rotate(-30deg);
                z-index: -1;
            }

            table {
                border-collapse: collapse;
                width: 100%;
            }

            th, td {
                border: 1px solid #000;
                padding: 3px;
                text-align: center;
            }

            h1, h3, p {
                text-align: center;
                margin: 2px 0;
            }
        </style>

        <div class="watermark">Admission Nurse Covering Report</div>

        <h1>JOOTRH HOSPITAL</h1>
        <h3>NURSE COVERING REPORT</h3>
        <p><strong>Date Range:</strong> <?= htmlspecialchars($start_date) ?> to <?= htmlspecialchars($end_date) ?></p>
        <p><strong>Date Generated:</strong> <?= $generated_date ?></p>

        <table>
            <thead>
                <tr>
                    <th>Report Date</th><th>Nurse</th><th>Acc Type</th>
                    <th>Cas Adm</th><th>Cas Ref</th>
                    <th>Mat Adm</th><th>Mat Ref</th>
                    <th>Oba Adm</th><th>Oba Ref</th>
                    <th>RTA Adm</th><th>RTA Ref</th>
                    <th>Prime Adm</th><th>Prime Ref</th>
                    <th>Phys Adm</th><th>Phys Ref</th>
                    <th>Sex Adm</th><th>Sex Ref</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($report_records as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['report_date']) ?></td>
                    <td><?= htmlspecialchars($row['client_name']) ?></td>
                    <td><?= htmlspecialchars($row['acc_type']) ?></td>
                    <td><?= $row['casualty_admission'] ?></td>
                    <td><?= $row['casualty_referral'] ?></td>
                    <td><?= $row['maternity_admission'] ?></td>
                    <td><?= $row['maternity_referral'] ?></td>
                    <td><?= $row['obama_admission'] ?></td>
                    <td><?= $row['obama_referral'] ?></td>
                    <td><?= $row['rta_admission'] ?></td>
                    <td><?= $row['rta_referral'] ?></td>
                    <td><?= $row['prime_care_admission'] ?></td>
                    <td><?= $row['prime_care_referral'] ?></td>
                    <td><?= $row['physical_assault_admission'] ?></td>
                    <td><?= $row['physical_assault_referral'] ?></td>
                    <td><?= $row['sexual_assault_admission'] ?></td>
                    <td><?= $row['sexual_assault_referral'] ?></td>
                    <td><?= htmlspecialchars($row['created_at']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h3>Totals Summary</h3>
        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Total Admissions</th>
                    <th>Total Referrals</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($totals_adm as $key => $adm): ?>
                <tr>
                    <td><?= ucwords(str_replace('_', ' ', $key)) ?></td>
                    <td><?= $adm ?></td>
                    <td><?= $totals_ref[$key] ?></td>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <th>Total</th>
                    <th><?= array_sum($totals_adm) ?></th>
                    <th><?= array_sum($totals_ref) ?></th>
                </tr>
            </tbody>
        </table>
        <?php
        $html = ob_get_clean();
        $dompdf = new Dompdf();
        $dompdf->set_option('isHtml5ParserEnabled', true);
        $dompdf->set_option('isRemoteEnabled', true);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream("admission_report.pdf", ["Attachment" => true]);
        exit;
    }
}

// Make sure $totals_adm and $totals_ref are always initialized for UI
if (empty($totals_adm)) {
    $totals_adm = $totals_ref = [
        'casualty' => 0, 'maternity' => 0, 'obama' => 0,
        'rta' => 0, 'prime_care' => 0, 'physical_assault' => 0, 'sexual_assault' => 0
    ];
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <?php include("components/head.php"); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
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
                    <h3>Admission Reports</h3>

                    <form method="POST" class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" required value="<?= htmlspecialchars($start_date) ?>">
                        </div>
                        <div class="col-md-4">
                            <label>End Date</label>
                            <input type="date" name="end_date" class="form-control" required value="<?= htmlspecialchars($end_date) ?>">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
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
                                    <th>#</th><th>Report Date</th><th>Nurse</th><th>Acc Type</th>
                                    <th>Casualty Adm</th><th>Casualty Ref</th>
                                    <th>Maternity Adm</th><th>Maternity Ref</th>
                                    <th>Obama Adm</th><th>Obama Ref</th>
                                    <th>RTA Adm</th><th>RTA Ref</th>
                                    <th>Prime Adm</th><th>Prime Ref</th>
                                    <th>Phys Assault Adm</th><th>Phys Assault Ref</th>
                                    <th>Sexual Assault Adm</th><th>Sexual Assault Ref</th>
                                    <th>Created At</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                foreach ($report_records as $row) {
                                    echo "<tr>
                                        <td>{$i}</td>
                                        <td>{$row['report_date']}</td>
                                        <td>" . htmlspecialchars($row['client_name']) . "</td>
                                        <td>" . htmlspecialchars($row['acc_type']) . "</td>
                                        <td>{$row['casualty_admission']}</td>
                                        <td>{$row['casualty_referral']}</td>
                                        <td>{$row['maternity_admission']}</td>
                                        <td>{$row['maternity_referral']}</td>
                                        <td>{$row['obama_admission']}</td>
                                        <td>{$row['obama_referral']}</td>
                                        <td>{$row['rta_admission']}</td>
                                        <td>{$row['rta_referral']}</td>
                                        <td>{$row['prime_care_admission']}</td>
                                        <td>{$row['prime_care_referral']}</td>
                                        <td>{$row['physical_assault_admission']}</td>
                                        <td>{$row['physical_assault_referral']}</td>
                                        <td>{$row['sexual_assault_admission']}</td>
                                        <td>{$row['sexual_assault_referral']}</td>
                                        <td>{$row['created_at']}</td>
                                    </tr>";
                                    $i++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Totals Summary Section -->
                    <div class="card mt-4">
                        <div class="card-body">
                            <h5 class="card-title">Admission & Referral Totals Summary</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered w-auto">
                                    <thead>
                                        <tr>
                                            <th>Category</th>
                                            <th>Total Admissions</th>
                                            <th>Total Referrals</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($totals_adm as $key => $adm_total): ?>
                                            <tr>
                                                <td><?= ucwords(str_replace('_', ' ', $key)) ?></td>
                                                <td><?= $adm_total ?></td>
                                                <td><?= $totals_ref[$key] ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <tr class="fw-bold">
                                            <td>Total</td>
                                            <td><?= array_sum($totals_adm) ?></td>
                                            <td><?= array_sum($totals_ref) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-body">
                            <h5 class="card-title">Admission & Referral Summary Chart</h5>
                            <canvas id="summaryChart" style="height: 300px;"></canvas>
                        </div>
                    </div>

                    <?php } elseif (isset($_POST['filter'])) { ?>
                        <div class="alert alert-info">No admission reports found for the selected date range.</div>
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
<script>
<?php if (!empty($report_records)) : ?>
const ctx = document.getElementById('summaryChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Casualty', 'Maternity', 'Obama', 'RTA', 'Prime Care', 'Physical Assault', 'Sexual Assault'],
        datasets: [
            {
                label: 'Admissions',
                data: [
                    <?= $totals_adm['casualty'] ?>,
                    <?= $totals_adm['maternity'] ?>,
                    <?= $totals_adm['obama'] ?>,
                    <?= $totals_adm['rta'] ?>,
                    <?= $totals_adm['prime_care'] ?>,
                    <?= $totals_adm['physical_assault'] ?>,
                    <?= $totals_adm['sexual_assault'] ?>
                ],
                backgroundColor: 'rgba(54, 162, 235, 0.7)'
            },
            {
                label: 'Referrals',
                data: [
                    <?= $totals_ref['casualty'] ?>,
                    <?= $totals_ref['maternity'] ?>,
                    <?= $totals_ref['obama'] ?>,
                    <?= $totals_ref['rta'] ?>,
                    <?= $totals_ref['prime_care'] ?>,
                    <?= $totals_ref['physical_assault'] ?>,
                    <?= $totals_ref['sexual_assault'] ?>
                ],
                backgroundColor: 'rgba(255, 99, 132, 0.7)'
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            title: {
                display: true,
                text: 'Admissions vs Referrals by Category'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                title: { display: true, text: 'Count' }
            }
        }
    }
});
<?php endif; ?>
</script>
</body>
</html>
