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
$report_records = [];

$summary_totals = [
    'no_of_pts' => 0,
    'icu_pts' => 0,
    'oncology_pts' => 0,
    'oxygen_therapy' => 0,
    'ngt' => 0,
    'deaths' => 0,
    'admissions' => 0,
    'referrals' => 0,
];

$admin_id = $_SESSION['admin_id'];
$admin_stmt = $mysqli->prepare("SELECT name FROM ib_admin WHERE admin_id = ?");
$admin_stmt->bind_param('i', $admin_id);
$admin_stmt->execute();
$admin_result = $admin_stmt->get_result();
$admin_data = $admin_result->fetch_assoc();
$logged_in_user = $admin_data['name'] ?? 'Unknown User';
$admin_stmt->close();

// Updated logic to get total beds from latest report per ward
$total_beds = 0;
$bed_query = "
    SELECT SUM(latest.b_capacity) as total_capacity
    FROM (
        SELECT ward, MAX(report_date) as latest_date
        FROM ward_bed_capacity
        GROUP BY ward
    ) latest_dates
    JOIN ward_bed_capacity latest 
      ON latest.ward = latest_dates.ward AND latest.report_date = latest_dates.latest_date
";
$bed_stmt = $mysqli->prepare($bed_query);
$bed_stmt->execute();
$bed_result = $bed_stmt->get_result();
if ($bed_data = $bed_result->fetch_assoc()) {
    $total_beds = (int)$bed_data['total_capacity'];
}
$bed_stmt->close();

if (($start_date && $end_date) && (isset($_POST['filter']) || isset($_POST['export_csv']) || isset($_POST['export_pdf']))) {
    $query = "SELECT * FROM ward_daily_stats WHERE report_date BETWEEN ? AND ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('ss', $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $report_records[] = $row;
        $summary_totals['no_of_pts'] += (int)$row['no_of_pts'];
        $summary_totals['oncology_pts'] += (int)$row['oncology_pts'];
        $summary_totals['oxygen_therapy'] += (int)$row['oxygen_therapy'];
        $summary_totals['ngt'] += (int)$row['ngt'];
        $summary_totals['deaths'] += (int)$row['deaths'];
    }

    $icu_query = "SELECT SUM(no_of_pts) as icu_total FROM ward_daily_stats WHERE ward = 'ICU' AND report_date BETWEEN ? AND ?";
    $icu_stmt = $mysqli->prepare($icu_query);
    $icu_stmt->bind_param('ss', $start_date, $end_date);
    $icu_stmt->execute();
    $icu_result = $icu_stmt->get_result();
    $icu_data = $icu_result->fetch_assoc();
    $summary_totals['icu_pts'] = $icu_data['icu_total'] ?? 0;

    $admission_query = "
        SELECT 
            SUM(casualty_admission + maternity_admission + obama_admission + rta_admission + prime_care_admission + physical_assault_admission + sexual_assault_admission) AS total_admissions,
            SUM(casualty_referral + maternity_referral + obama_referral + rta_referral + prime_care_referral + physical_assault_referral + sexual_assault_referral) AS total_referrals
        FROM admission_report
        WHERE report_date BETWEEN ? AND ?
    ";
    $adm_stmt = $mysqli->prepare($admission_query);
    $adm_stmt->bind_param('ss', $start_date, $end_date);
    $adm_stmt->execute();
    $adm_result = $adm_stmt->get_result();
    $adm_data = $adm_result->fetch_assoc();
    $summary_totals['admissions'] = $adm_data['total_admissions'] ?? 0;
    $summary_totals['referrals'] = $adm_data['total_referrals'] ?? 0;

    $stmt->close();
    $icu_stmt->close();
    $adm_stmt->close();

    $nurse_stmt = $mysqli->prepare("SELECT DISTINCT client_name FROM ward_daily_stats WHERE report_date BETWEEN ? AND ?");
    $nurse_stmt->bind_param('ss', $start_date, $end_date);
    $nurse_stmt->execute();
    $nurse_result = $nurse_stmt->get_result();
    $nurse_names = [];
    while ($nurse_row = $nurse_result->fetch_assoc()) {
        if (!empty($nurse_row['client_name'])) {
            $nurse_names[] = $nurse_row['client_name'];
        }
    }
    $nurse_stmt->close();

    if (isset($_POST['export_pdf'])) {
        $logoLeft = 'data:image/jpeg;base64,' . base64_encode(file_get_contents('components/files/hospital_logo.jpg'));
        $logoRight = 'data:image/jpeg;base64,' . base64_encode(file_get_contents('components/files/kenya.jpg'));

        ob_start();
        ?>
        <style>
            body { font-family: sans-serif; font-size: 12px; }
            table { border-collapse: collapse; width: 100%; margin-top: 10px; }
            th, td { border: 1px solid #000; padding: 6px; text-align: center; }
            h2, h4, h5 { text-align: center; margin: 0; }
            .summary-table { margin: 0 auto; width: 90%; }
            p, ul { margin-top: 10px; line-height: 1.5; }
            ul { padding-left: 20px; }
        </style>

        <div style="width: 100%; display: table; margin-bottom: 10px;">
            <div style="display: table-cell; width: 20%; vertical-align: middle; text-align: left;">
                <img src="<?= $logoLeft ?>" alt="Hospital Logo" style="height: 60px;">
            </div>
            <div style="display: table-cell; width: 60%; text-align: center; vertical-align: middle;">
                <h4>REPUBLIC OF KENYA</h4>
                <h5>STATE DEPARTMENT FOR MEDICAL SERVICES</h5>
                <h4>JARAMOGI OGINGA ODINGA TEACHING & REFERRAL HOSPITAL(13939)</h4>
            </div>
            <div style="display: table-cell; width: 20%; vertical-align: middle; text-align: right;">
                <img src="<?= $logoRight ?>" alt="Kenya Logo" style="height: 60px;">
            </div>
        </div>

        <h4 style="text-align:center;">Daily Summary Report</h4>
        <p style="text-align:center;"><strong>From:</strong> <?= htmlspecialchars($start_date) ?> <strong>To:</strong> <?= htmlspecialchars($end_date) ?></p>

        <table class="summary-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Patients</th>
                    <th>ICU</th>
                    <th>Oncology</th>
                    <th>Oxygen</th>
                    <th>NGT</th>
                    <th>Deaths</th>
                    <th>Admissions</th>
                    <th>Referrals</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= "$start_date to $end_date" ?></td>
                    <td><?= $summary_totals['no_of_pts'] ?></td>
                    <td><?= $summary_totals['icu_pts'] ?></td>
                    <td><?= $summary_totals['oncology_pts'] ?></td>
                    <td><?= $summary_totals['oxygen_therapy'] ?></td>
                    <td><?= $summary_totals['ngt'] ?></td>
                    <td><?= $summary_totals['deaths'] ?></td>
                    <td><?= $summary_totals['admissions'] ?></td>
                    <td><?= $summary_totals['referrals'] ?></td>
                </tr>
            </tbody>
        </table>

        <p>
            This report summarizes the hospital’s ward activity and patient trends from <strong><?= htmlspecialchars($start_date) ?></strong> to <strong><?= htmlspecialchars($end_date) ?></strong>. 
        </p>
        <p>
            During this period:
            <ul>
                <li>A total of <strong><?= $summary_totals['no_of_pts'] ?></strong> patients were attended to across the wards.</li>
                <li><strong><?= $summary_totals['icu_pts'] ?></strong> patients were admitted to the Intensive Care Unit (ICU).</li>
                <li><strong><?= $summary_totals['oncology_pts'] ?></strong> were oncology patients receiving specialized treatment.</li>
                <li><strong><?= $summary_totals['oxygen_therapy'] ?></strong> patients required oxygen therapy, while <strong><?= $summary_totals['ngt'] ?></strong> were managed with nasogastric tubes (NGT).</li>
                <li>A total of <strong><?= $summary_totals['deaths'] ?></strong> deaths were recorded <?= $summary_totals['deaths'] > 20 ? '<span style="color:red;">(⚠️ Above normal range)</span>' : '(within normal range)' ?>.</li>
                <li>Admissions totaled <strong><?= $summary_totals['admissions'] ?></strong> and referrals stood at <strong><?= $summary_totals['referrals'] ?></strong>.</li>
            </ul>
        </p>

        <div style="margin-top: 40px;">
            <?php if (!empty($nurse_names)): ?>
                <p><strong>Nurse Covering Name:</strong> <?= htmlspecialchars(implode(', ', $nurse_names)) ?></p>
            <?php endif; ?>
            <p><strong>Report Generated By:</strong> <?= htmlspecialchars($logged_in_user) ?></p>
            <p><strong>Date Generated:</strong> <?= date('F j, Y, g:i a') ?></p>
            <p><strong>Signature:</strong> ____________________________</p>
        </div>

        <p style="margin-top: 60px; font-style: italic; text-align: center;">
            <strong>Disclaimer:</strong> The total hospital bed capacity during this reporting period is <strong><?= $total_beds ?></strong> beds.
        </p>

        <script type="text/php">
        if (isset($pdf)) {
            $font = $fontMetrics->getFont("Helvetica", "normal");
            $size = 10;

            $footerText = "STATE DEPARTMENT FOR MEDICAL SERVICES";
            $footerWidth = $fontMetrics->getTextWidth($footerText, $font, $size);
            $xFooter = ($pdf->get_width() - $footerWidth) / 2;
            $yFooter = $pdf->get_height() - 30;
            $pdf->get_canvas()->text($xFooter, $yFooter, $footerText, $font, $size);

            $pdf->get_canvas()->page_text(
                $pdf->get_width() - 80,
                $pdf->get_height() - 30,
                "Page {PAGE_NUM} of {PAGE_COUNT}",
                $font,
                $size,
                array(0,0,0)
            );
        }
        </script>
        <?php
        $html = ob_get_clean();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream("ward_summary_{$start_date}_to_{$end_date}.pdf");
        exit;
    }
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
                    <h4>Hospital Daily Summary Report</h4>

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
                            <?php if (!empty($report_records)) { ?>
                                <button type="submit" name="export_csv" class="btn btn-success btn-sm me-2">Export CSV</button>
                                <button type="submit" name="export_pdf" class="btn btn-danger btn-sm me-2">Export PDF</button>
                            <?php } ?>
                            <button type="button" class="btn btn-secondary" onclick="window.print();">Print</button>
                        </div>
                    </form>

                    <?php if (!empty($report_records)) { ?>
                        <div class="table-responsive print-area">
                            <table class="table table-bordered table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Date Reported</th>
                                        <th>Total Patients</th>
                                        <th>ICU Patients</th>
                                        <th>Oncology Patients</th>
                                        <th>Oxygen Therapy</th>
                                        <th>NGT</th>
                                        <th>Deaths</th>
                                        <th>Admissions</th>
                                        <th>Referrals</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><?= "$start_date to $end_date" ?></td>
                                        <td><?= $summary_totals['no_of_pts'] ?></td>
                                        <td><?= $summary_totals['icu_pts'] ?></td>
                                        <td><?= $summary_totals['oncology_pts'] ?></td>
                                        <td><?= $summary_totals['oxygen_therapy'] ?></td>
                                        <td><?= $summary_totals['ngt'] ?></td>
                                        <td><?= $summary_totals['deaths'] ?></td>
                                        <td><?= $summary_totals['admissions'] ?></td>
                                        <td><?= $summary_totals['referrals'] ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Chart Area -->
                        <div class="mt-4" style="width: 100%; max-width: 1000px; height: 500px;">
                            <canvas id="summaryChart"></canvas>
                        </div>
                    <?php } elseif (isset($_POST['filter'])) { ?>
                        <div class="alert alert-info">No records found for the selected date range.</div>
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
    form, button, .card, canvas { display: none !important; }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('summaryChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Patients', 'ICU', 'Oncology', 'Oxygen', 'NGT', 'Deaths', 'Admissions', 'Referrals'],
            datasets: [{
                label: 'Summary',
                data: [
                    <?= $summary_totals['no_of_pts'] ?>,
                    <?= $summary_totals['icu_pts'] ?>,
                    <?= $summary_totals['oncology_pts'] ?>,
                    <?= $summary_totals['oxygen_therapy'] ?>,
                    <?= $summary_totals['ngt'] ?>,
                    <?= $summary_totals['deaths'] ?>,
                    <?= $summary_totals['admissions'] ?>,
                    <?= $summary_totals['referrals'] ?>
                ],
                backgroundColor: [
                    'rgba(75, 192, 192, 0.6)',
                    'rgba(255, 99, 132, 0.6)',
                    'rgba(255, 206, 86, 0.6)',
                    'rgba(54, 162, 235, 0.6)',
                    'rgba(153, 102, 255, 0.6)',
                    'rgba(255, 159, 64, 0.6)',
                    'rgba(100, 255, 218, 0.6)',
                    'rgba(201, 203, 207, 0.6)'
                ],
                borderColor: [
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)',
                    'rgba(100, 255, 218, 1)',
                    'rgba(201, 203, 207, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                tooltip: { enabled: true },
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
});
</script>

<?php include 'components/script.php'; ?>
</body>
</html>
