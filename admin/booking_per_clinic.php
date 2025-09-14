<?php
session_start();
date_default_timezone_set('Africa/Nairobi');

include('conf/config.php');
include('conf/checklogin.php');
check_login();

use Dompdf\Dompdf;
require_once 'vendor/autoload.php';

$clinic = $_GET['clinic'] ?? '';
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';
$bookings = [];

// Fetch clinic options
$clinic_options = $mysqli->query("SELECT DISTINCT clinic FROM clinic_bookings ORDER BY clinic ASC");

// Handle Export
if (isset($_POST['export_pdf']) || isset($_POST['export_csv'])) {
    $clinic = $_POST['clinic'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $stmt = $mysqli->prepare("SELECT * FROM clinic_bookings WHERE clinic = ? AND booking_date BETWEEN ? AND ? ORDER BY booking_date DESC");
    $stmt->bind_param("sss", $clinic, $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    $bookings = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    if (isset($_POST['export_csv'])) {
        header('Content-Type: text/csv');
        header("Content-Disposition: attachment; filename=clinic_bookings.csv");
        $output = fopen('php://output', 'w');
        fputcsv($output, ['#', 'Patient Name', 'Patient ID', 'Visit Type', 'Booking Date', 'Visiting Date', 'Priority', 'Overbooked', 'Confirmed', 'Reported By']);
        $i = 1;
        foreach ($bookings as $row) {
            fputcsv($output, [
                $i++,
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
            <h4 style="margin: 10px 0;">Bookings Per Clinic</h4>
            <p style="margin-bottom: 20px;">
                Clinic: <strong>' . htmlspecialchars($clinic) . '</strong> | 
                Date: <strong>' . htmlspecialchars($start_date) . '</strong> to <strong>' . htmlspecialchars($end_date) . '</strong>
            </p>
        </div>';

        $html .= '<table border="1" cellspacing="0" cellpadding="4" width="100%" style="font-size:12px; font-family: Arial, sans-serif;">
            <thead>
                <tr>
                    <th>#</th>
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
        foreach ($bookings as $row) {
            $html .= '<tr>
                <td>' . $i++ . '</td>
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
        $dompdf->stream("clinic_bookings.pdf");
        exit;
    }
}

// Show filtered table in UI if GET request
$total_pages = 0;
$total_records = 0;
if (!empty($clinic) && !empty($start_date) && !empty($end_date)) {
    // Pagination setup
    $limit = 10;
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
    $offset = ($page - 1) * $limit;

    // Count total records
    $total_stmt = $mysqli->prepare("SELECT COUNT(*) as total FROM clinic_bookings WHERE clinic = ? AND booking_date BETWEEN ? AND ?");
    $total_stmt->bind_param("sss", $clinic, $start_date, $end_date);
    $total_stmt->execute();
    $total_result = $total_stmt->get_result()->fetch_assoc();
    $total_records = $total_result['total'];
    $total_pages = ceil($total_records / $limit);
    $total_stmt->close();

    // Fetch paginated data
    $stmt = $mysqli->prepare("SELECT * FROM clinic_bookings WHERE clinic = ? AND booking_date BETWEEN ? AND ? ORDER BY booking_date DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("sssii", $clinic, $start_date, $end_date, $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    $bookings = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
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
                    <h3>Bookings Per Clinic Report</h3>

                    <div class="card mb-4 p-3 border shadow-sm">
                        <form method="GET" class="row g-3">
                            <div class="col-md-4">
                                <label for="clinic" class="form-label">Select Clinic</label>
                                <select name="clinic" id="clinic" class="form-select" required>
                                    <option value="">-- Choose Clinic --</option>
                                    <?php while($c = $clinic_options->fetch_assoc()): ?>
                                        <option value="<?= htmlspecialchars($c['clinic']) ?>" <?= $clinic === $c['clinic'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($c['clinic']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($start_date) ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($end_date) ?>" required>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">Search</button>
                            </div>
                        </form>
                    </div>

                    <?php if ($clinic && $start_date && $end_date): ?>
                        <div class="card p-3 shadow-sm mb-4">
                            <h5>Results for Clinic: <strong><?= htmlspecialchars($clinic) ?></strong><br>
                                Date Range: <strong><?= htmlspecialchars($start_date) ?></strong> to <strong><?= htmlspecialchars($end_date) ?></strong>
                            </h5>

                            <!-- Record count info -->
                            <?php if ($total_records > 0): ?>
                                <p class="mb-2">
                                    Showing records <strong><?= ($offset + 1) ?></strong> to 
                                    <strong><?= min($offset + $limit, $total_records) ?></strong> of 
                                    <strong><?= $total_records ?></strong>
                                </p>
                            <?php endif; ?>

                            <form method="POST" class="mt-3 mb-2 d-flex gap-2">
                                <input type="hidden" name="clinic" value="<?= htmlspecialchars($clinic) ?>">
                                <input type="hidden" name="start_date" value="<?= htmlspecialchars($start_date) ?>">
                                <input type="hidden" name="end_date" value="<?= htmlspecialchars($end_date) ?>">
                                <button type="submit" name="export_csv" class="btn btn-success btn-sm">Download CSV</button>
                                <button type="submit" name="export_pdf" class="btn btn-danger btn-sm">Download PDF</button>
                            </form>

                            <?php if ($bookings): ?>
                                <div class="table-responsive mt-2">
                                    <table class="table table-bordered table-striped">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>#</th>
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
                                            <?php $i = ($page - 1) * $limit + 1; foreach ($bookings as $row): ?>
                                                <tr>
                                                    <td><?= $i++ ?></td>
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

                                <!-- Pagination -->
                                <?php if ($total_pages > 1): ?>
                                    <nav>
                                        <ul class="pagination justify-content-center">
                                            <?php if ($page > 1): ?>
                                                <li class="page-item">
                                                    <a class="page-link" href="?clinic=<?= urlencode($clinic) ?>&start_date=<?= urlencode($start_date) ?>&end_date=<?= urlencode($end_date) ?>&page=<?= $page - 1 ?>">Previous</a>
                                                </li>
                                            <?php endif; ?>

                                            <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                                                <li class="page-item <?= ($p == $page) ? 'active' : '' ?>">
                                                    <a class="page-link" href="?clinic=<?= urlencode($clinic) ?>&start_date=<?= urlencode($start_date) ?>&end_date=<?= urlencode($end_date) ?>&page=<?= $p ?>"><?= $p ?></a>
                                                </li>
                                            <?php endfor; ?>

                                            <?php if ($page < $total_pages): ?>
                                                <li class="page-item">
                                                    <a class="page-link" href="?clinic=<?= urlencode($clinic) ?>&start_date=<?= urlencode($start_date) ?>&end_date=<?= urlencode($end_date) ?>&page=<?= $page + 1 ?>">Next</a>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </nav>
                                <?php endif; ?>

                            <?php else: ?>
                                <div class="alert alert-warning mt-3">No bookings found for selected filters.</div>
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
