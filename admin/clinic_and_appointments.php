<?php
session_start();
date_default_timezone_set('Africa/Nairobi');

include('conf/config.php');
include('conf/checklogin.php');
check_login();

use Dompdf\Dompdf;
require_once 'vendor/autoload.php';

$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';
$appointments = [];

// Pagination setup
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = $page < 1 ? 1 : $page;
$per_page = 10;
$offset = ($page - 1) * $per_page;
$total_pages = 1;

// Handle Export
if (isset($_POST['export_pdf']) || isset($_POST['export_csv'])) {
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $stmt = $mysqli->prepare("SELECT * FROM clinic_bookings WHERE booking_date BETWEEN ? AND ? ORDER BY booking_date DESC");
    $stmt->bind_param("ss", $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    $appointments = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    if (isset($_POST['export_csv'])) {
        header('Content-Type: text/csv');
        header("Content-Disposition: attachment; filename=clinic_appointments.csv");
        $output = fopen('php://output', 'w');
        fputcsv($output, ['#', 'Clinic', 'Patient Name', 'Patient ID', 'Visit Type', 'Booking Date', 'Visiting Date', 'Priority', 'Overbooked', 'Confirmed', 'Booked By']);
        $i = 1;
        foreach ($appointments as $row) {
            fputcsv($output, [
                $i++,
                $row['clinic'],
                $row['patient_name'],
                $row['patient_id'],
                $row['visit_type'],
                $row['created_at'],
                $row['booking_date'],
                $row['booking_priority'],
                $row['is_overbooked'] ? 'Yes' : 'No',
                $row['is_confirmed'] ? 'Yes' : 'No',
                $row['reported_by']
            ]);
        }
        fclose($output);
        exit;
    }

    if (isset($_POST['export_pdf'])) {
        $html = '
        <div style="text-align: center; font-family: Arial, sans-serif;">
            <h2 style="margin-bottom: 2px;">JOOTRH LEVEL 6A NATIONAL HOSPITAL</h2>
            <h3 style="margin: 0;">Consultant Clinic</h3>
            <h4 style="margin: 10px 0;">Appointments Report</h4>
            <p style="margin-bottom: 20px;">
                Date: <strong>' . htmlspecialchars($start_date) . '</strong> to <strong>' . htmlspecialchars($end_date) . '</strong>
            </p>
        </div>';

        $html .= '<table border="1" cellspacing="0" cellpadding="4" width="100%" style="font-size:12px; font-family: Arial, sans-serif;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Clinic</th>
                    <th>Patient Name</th>
                    <th>Patient ID</th>
                    <th>Visit Type</th>
                    <th>Booking Date</th>
                    <th>Visiting Date</th>
                    <th>Priority</th>
                    <th>Overbooked</th>
                    <th>Confirmed</th>
                    <th>Booked By</th>
                </tr>
            </thead>
            <tbody>';

        $i = 1;
        foreach ($appointments as $row) {
            $html .= '<tr>
                <td>' . $i++ . '</td>
                <td>' . htmlspecialchars($row['clinic']) . '</td>
                <td>' . htmlspecialchars($row['patient_name']) . '</td>
                <td>' . htmlspecialchars($row['patient_id']) . '</td>
                <td>' . htmlspecialchars($row['visit_type']) . '</td>
                <td>' . htmlspecialchars($row['created_at']) . '</td>
                <td>' . htmlspecialchars($row['booking_date']) . '</td>
                <td>' . htmlspecialchars($row['booking_priority']) . '</td>
                <td>' . ($row['is_overbooked'] ? 'Yes' : 'No') . '</td>
                <td>' . ($row['is_confirmed'] ? 'Yes' : 'No') . '</td>
                <td>' . htmlspecialchars($row['reported_by']) . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream("clinic_appointments.pdf");
        exit;
    }
}

// Show filtered table in UI if GET request
if (!empty($start_date) && !empty($end_date)) {
    $stmt = $mysqli->prepare("SELECT SQL_CALC_FOUND_ROWS * FROM clinic_bookings WHERE booking_date BETWEEN ? AND ? ORDER BY booking_date DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("ssii", $start_date, $end_date, $per_page, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    $appointments = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    // Get total rows
    $total_result = $mysqli->query("SELECT FOUND_ROWS() as total");
    $total_row = $total_result->fetch_assoc();
    $total_records = $total_row['total'];
    $total_pages = ceil($total_records / $per_page);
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
                    <h3>All Clinic Appointments</h3>

                    <div class="card mb-4 p-3 border shadow-sm">
                        <form method="GET" class="row g-3">
                            <div class="col-md-5">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($start_date) ?>" required>
                            </div>
                            <div class="col-md-5">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($end_date) ?>" required>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">Search</button>
                            </div>
                        </form>
                    </div>

                    <?php if ($start_date && $end_date): ?>
                        <div class="card p-3 shadow-sm mb-4">
                            <h5>Date Range: <strong><?= htmlspecialchars($start_date) ?></strong> to <strong><?= htmlspecialchars($end_date) ?></strong></h5>

                            <form method="POST" class="mt-3 mb-2 d-flex gap-2">
                                <input type="hidden" name="start_date" value="<?= htmlspecialchars($start_date) ?>">
                                <input type="hidden" name="end_date" value="<?= htmlspecialchars($end_date) ?>">
                                <button type="submit" name="export_csv" class="btn btn-success btn-sm">Download CSV</button>
                                <button type="submit" name="export_pdf" class="btn btn-danger btn-sm">Download PDF</button>
                            </form>

                            <?php if ($appointments): ?>
                                <div class="table-responsive mt-2">
                                    <table class="table table-bordered table-striped">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>#</th>
                                                <th>Clinic</th>
                                                <th>Patient Name</th>
                                                <th>Patient ID</th>
                                                <th>Visit Type</th>
                                                <th>Booking Date</th>
                                                <th>Visiting Date</th>
                                                <th>Priority</th>
                                                <th>Overbooked</th>
                                                <th>Confirmed</th>
                                                <th>Reported By</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i = 1 + $offset; foreach ($appointments as $row): ?>
                                                <tr>
                                                    <td><?= $i++ ?></td>
                                                    <td><?= htmlspecialchars($row['clinic']) ?></td>
                                                    <td><?= htmlspecialchars($row['patient_name']) ?></td>
                                                    <td><?= htmlspecialchars($row['patient_id']) ?></td>
                                                    <td><?= htmlspecialchars($row['visit_type']) ?></td>
                                                    <td><?= htmlspecialchars($row['created_at']) ?></td>
                                                    <td><?= htmlspecialchars($row['booking_date']) ?></td>
                                                    <td><?= htmlspecialchars($row['booking_priority']) ?></td>
                                                    <td><?= $row['is_overbooked'] ? 'Yes' : 'No' ?></td>
                                                    <td><?= $row['is_confirmed'] ? 'Yes' : 'No' ?></td>
                                                    <td><?= htmlspecialchars($row['reported_by']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Pagination UI -->
                                <nav>
                                    <ul class="pagination justify-content-center mt-4">
                                        <?php if ($page > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?start_date=<?= urlencode($start_date) ?>&end_date=<?= urlencode($end_date) ?>&page=<?= $page - 1 ?>">Previous</a>
                                            </li>
                                        <?php endif; ?>

                                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                                <a class="page-link" href="?start_date=<?= urlencode($start_date) ?>&end_date=<?= urlencode($end_date) ?>&page=<?= $i ?>"><?= $i ?></a>
                                            </li>
                                        <?php endfor; ?>

                                        <?php if ($page < $total_pages): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?start_date=<?= urlencode($start_date) ?>&end_date=<?= urlencode($end_date) ?>&page=<?= $page + 1 ?>">Next</a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>

                            <?php else: ?>
                                <div class="alert alert-warning mt-3">No appointments found for the selected date range.</div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'components/script.php'; ?>
</body>
</html>
