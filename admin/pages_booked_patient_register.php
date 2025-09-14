<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

use Dompdf\Dompdf;
require_once 'vendor/autoload.php';

// Step 1: Date Filter
$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';
$dateFilterSql = '';
$params = [];
$types = '';

if ($startDate && $endDate) {
    $dateFilterSql = " AND DATE(booking_date) BETWEEN ? AND ? ";
    $params[] = $startDate;
    $params[] = $endDate;
    $types .= 'ss';
}

// Export Logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['export_csv']) || isset($_POST['export_pdf']))) {
    $exportSql = "SELECT clinic, patient_name, patient_id, booking_date, phone_number, comments, seen_status, not_seen_reason 
                  FROM clinic_bookings 
                  WHERE is_confirmed = 1 
                  $dateFilterSql 
                  ORDER BY booking_date DESC";
    $exportStmt = $mysqli->prepare($exportSql);
    if (!empty($params)) {
        $exportStmt->bind_param($types, ...$params);
    }
    $exportStmt->execute();
    $exportData = $exportStmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $exportStmt->close();

    if (isset($_POST['export_csv'])) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename=clinic_attendance.csv');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['#', 'Clinic', 'Patient Name', 'Patient ID', 'Booking Date', 'Phone Number', 'Diagnosis', 'Seen Status', 'Not Seen Reason']);
        $i = 1;
        foreach ($exportData as $row) {
            fputcsv($out, array_merge([$i++], array_values($row)));
        }
        fclose($out);
        exit;
    }

    if (isset($_POST['export_pdf'])) {
        $rangeTitle = '';
        if ($startDate && $endDate) {
            $rangeTitle = "From " . date("F j, Y", strtotime($startDate)) . " to " . date("F j, Y", strtotime($endDate));
        }

        $html = '
            <div style="text-align: center; font-family: sans-serif;">
                <h2 style="margin-bottom: 5px;">STATE DEPARTMENT FOR MEDICAL SERVICES</h2>
                <h3 style="margin-bottom: 5px;">JOOTRH HOSPITAL</h3>
                <h4 style="margin-bottom: 10px;">SPECIAL CLINIC ATTENDANCE REGISTER</h4>
                ' . ($rangeTitle ? "<div style='font-size:14px; margin-bottom: 15px;'><strong>Date Range:</strong> $rangeTitle</div>" : '') . '
            </div>
            <table border="1" width="100%" cellspacing="0" cellpadding="5">
                <thead>
                    <tr style="background-color: #f0f0f0; font-weight: bold;">
                        <th>#</th>
                        <th>Clinic</th>
                        <th>Patient Name</th>
                        <th>Patient ID</th>
                        <th>Booking Date</th>
                        <th>Phone</th>
                        <th>Diagnosis</th>
                        <th>Seen Status</th>
                        <th>Not Seen Reason</th>
                    </tr>
                </thead>
                <tbody>
        ';

        $i = 1;
        foreach ($exportData as $row) {
            $html .= "<tr>";
            $html .= "<td>" . $i++ . "</td>";
            foreach ($row as $cell) {
                $html .= "<td>" . htmlspecialchars($cell) . "</td>";
            }
            $html .= "</tr>";
        }

        $html .= '</tbody></table>';

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream("clinic_attendance.pdf", ["Attachment" => true]);
        exit;
    }
}

// Step 2: Pagination
$limit = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

// Step 3: Total Count
$countSql = "SELECT COUNT(*) AS total FROM clinic_bookings WHERE is_confirmed = 1 $dateFilterSql";
$countStmt = $mysqli->prepare($countSql);
if ($params) $countStmt->bind_param($types, ...$params);
$countStmt->execute();
$total = $countStmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($total / $limit);
$countStmt->close();

// Step 4: Fetch Paginated Data
$dataSql = "SELECT clinic, patient_name, patient_id, booking_date, phone_number, comments, seen_status, not_seen_reason 
            FROM clinic_bookings 
            WHERE is_confirmed = 1 
            $dateFilterSql 
            ORDER BY booking_date DESC 
            LIMIT ?, ?";
$types .= 'ii';
$params[] = $offset;
$params[] = $limit;

$dataStmt = $mysqli->prepare($dataSql);
$dataStmt->bind_param($types, ...$params);
$dataStmt->execute();
$bookings = $dataStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$dataStmt->close();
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
                    <h3>Clinic Attendance Register</h3>

                    <!-- Export Buttons -->
                    <form method="POST" class="mb-3 d-flex gap-2">
                        <button name="export_csv" class="btn btn-success btn-sm">
                            <i class="bx bx-download"></i> Export CSV
                        </button>
                        <button name="export_pdf" class="btn btn-danger btn-sm">
                            <i class="bx bx-file"></i> Export PDF
                        </button>
                    </form>

                    <!-- Date Filter -->
                    <form method="GET" class="row g-3 align-items-end mb-4">
                        <div class="col-md-4">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($startDate) ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($endDate) ?>">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary"><i class="bx bx-filter"></i> Filter</button>
                            <a href="pages_booked_patient_register.php" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    </form>

                    <!-- Attendance Table -->
                    <div class="card p-3 shadow-sm">
                        <?php if ($bookings): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>Clinic</th>
                                            <th>Patient Name</th>
                                            <th>Patient ID</th>
                                            <th>Booking Date</th>
                                            <th>Phone</th>
                                            <th>Diagnosis</th>
                                            <th>Seen Status</th>
                                            <th>Not Seen Reason</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = $offset + 1; foreach ($bookings as $row): ?>
                                            <tr>
                                                <td><?= $i++ ?></td>
                                                <td><?= htmlspecialchars($row['clinic']) ?></td>
                                                <td><?= htmlspecialchars($row['patient_name']) ?></td>
                                                <td><?= htmlspecialchars($row['patient_id']) ?></td>
                                                <td><?= htmlspecialchars($row['booking_date']) ?></td>
                                                <td><?= htmlspecialchars($row['phone_number']) ?></td>
                                                <td><?= htmlspecialchars($row['comments']) ?></td>
                                                <td><?= htmlspecialchars($row['seen_status']) ?></td>
                                                <td><?= htmlspecialchars($row['not_seen_reason']) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <?php
                            $queryStr = http_build_query([
                                'start_date' => $startDate,
                                'end_date' => $endDate
                            ]);
                            ?>
                            <nav>
                                <ul class="pagination justify-content-center mt-3">
                                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                                        <a class="page-link" href="?<?= $queryStr ?>&page=<?= $page - 1 ?>">Previous</a>
                                    </li>
                                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                                        <li class="page-item <?= ($p == $page) ? 'active' : '' ?>">
                                            <a class="page-link" href="?<?= $queryStr ?>&page=<?= $p ?>"><?= $p ?></a>
                                        </li>
                                    <?php endfor; ?>
                                    <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                                        <a class="page-link" href="?<?= $queryStr ?>&page=<?= $page + 1 ?>">Next</a>
                                    </li>
                                </ul>
                            </nav>
                        <?php else: ?>
                            <div class="alert alert-info">No confirmed bookings found in this date range.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'components/script.php'; ?>
</body>
</html>
