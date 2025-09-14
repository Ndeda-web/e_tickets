<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Nairobi');

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

// Handle Mark as Seen / Not Seen (AJAX-safe)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'mark_seen') {
    $booking_id = $_POST['booking_id'];
    $seen_status = $_POST['seen_status'];
    $not_seen_reason = $_POST['not_seen_reason'] ?? null;

    $stmt = $mysqli->prepare("UPDATE clinic_bookings SET seen_status = ?, not_seen_reason = ? WHERE id = ?");
    $stmt->bind_param("ssi", $seen_status, $not_seen_reason, $booking_id);
    $stmt->execute();
    $stmt->close();

    echo json_encode(['success' => true]);
    exit;
}

// Filters
$today = date('Y-m-d');
$selectedClinic = $_GET['clinic'] ?? '';
$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';

// If no date filter is provided, default to today's date
$useDefaultDate = empty($startDate) && empty($endDate);
if ($useDefaultDate) {
    $startDate = $today;
    $endDate = $today;
}

$bookings = [];

$queryStr = "SELECT * FROM clinic_bookings WHERE is_confirmed = 1 AND (seen_status IS NULL OR seen_status = '')";
$params = [];
$types = "";

if (!empty($selectedClinic)) {
    $queryStr .= " AND clinic = ?";
    $params[] = $selectedClinic;
    $types .= "s";
}

if (!empty($startDate) && !empty($endDate)) {
    $queryStr .= " AND DATE(booking_date) BETWEEN ? AND ?";
    $params[] = $startDate;
    $params[] = $endDate;
    $types .= "ss";
} elseif (!empty($startDate)) {
    $queryStr .= " AND DATE(booking_date) >= ?";
    $params[] = $startDate;
    $types .= "s";
} elseif (!empty($endDate)) {
    $queryStr .= " AND DATE(booking_date) <= ?";
    $params[] = $endDate;
    $types .= "s";
}

$queryStr .= " ORDER BY booking_date ASC";

$stmt = $mysqli->prepare($queryStr);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}
$stmt->close();

$clinicQuery = $mysqli->query("SELECT DISTINCT clinic FROM clinic_bookings");
$clinics = [];
while ($row = $clinicQuery->fetch_assoc()) {
    $clinics[] = $row['clinic'];
}
sort($clinics);
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr">
<?php include 'components/head.php'; ?>
<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
            <?php include 'components/app_brand.php'; ?>
            <div class="menu-inner-shadow"></div>
            <?php include 'components/side_bar.php'; ?>
        </aside>

        <div class="layout-page">
            <?php include 'components/nav_bar.php'; ?>
            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Clinic Register (Mark Seen / Not Seen)</h5>
                        </div>
                        <div class="card-body">

                            <form class="row g-3 mb-3" method="get">
                                <div class="col-md-3">
                                    <label for="clinic" class="form-label">Clinic</label>
                                    <select id="clinic" name="clinic" class="form-select form-select-sm">
                                        <option value="">-- All Clinics --</option>
                                        <?php foreach ($clinics as $clinic): ?>
                                            <option value="<?= htmlspecialchars($clinic) ?>" <?= ($selectedClinic == $clinic) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($clinic) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="start_date" class="form-label">Start Date</label>
                                    <input type="date" name="start_date" id="start_date" class="form-control form-control-sm" value="<?= htmlspecialchars($startDate) ?>">
                                </div>
                                <div class="col-md-2">
                                    <label for="end_date" class="form-label">End Date</label>
                                    <input type="date" name="end_date" id="end_date" class="form-control form-control-sm" value="<?= htmlspecialchars($endDate) ?>">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-sm">Search</button>
                                </div>
                            </form>

                            <?php if (count($bookings) === 0): ?>
                                <p class="text-muted">No pending patients to mark.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="bookingTable">
                                        <thead class="table-light">
                                        <tr>
                                            <th>Clinic</th>
                                            <th>Patient</th>
                                            <th>ID</th>
                                            <th>Booked Date</th>
                                            <th>Visiting Date</th>
                                            <th>Visit Type</th>
                                            <th>Phone</th>
                                            <th>Seen?</th>
                                            <th>Actions</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach ($bookings as $booking): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($booking['clinic']) ?></td>
                                                <td><?= htmlspecialchars($booking['patient_name']) ?></td>
                                                <td><?= htmlspecialchars($booking['patient_id']) ?></td>
                                                <td><?= htmlspecialchars($booking['created_at']) ?></td>
                                                <td><?= htmlspecialchars($booking['booking_date']) ?></td>
                                                <td><?= htmlspecialchars($booking['visit_type']) ?></td>
                                                <td><?= htmlspecialchars($booking['phone_number']) ?></td>
                                                <td><?= $booking['seen_status'] ?? 'Not Marked' ?></td>
                                                <td>
                                                    <form method="post" class="mark-form">
                                                        <div class="input-group input-group-sm">
                                                            <select name="seen_status" class="form-select status-select">
                                                                <option value="">-- Select --</option>
                                                                <option value="Seen">Seen</option>
                                                                <option value="Not Seen">Not Seen</option>
                                                            </select>
                                                            <button type="submit" class="btn btn-outline-primary">✔</button>
                                                        </div>
                                                        <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                                                        <input type="hidden" name="action" value="mark_seen">
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'components/script.php'; ?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function () {
    const table = $('#bookingTable').DataTable({
        pageLength: 25,
        lengthMenu: [10, 25, 50, 100]
    });

    $('.mark-form').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);
        const row = form.closest('tr');
        const status = form.find('.status-select').val();

        if (status === 'Not Seen') {
            Swal.fire({
                title: 'Reason Required',
                input: 'textarea',
                inputLabel: 'Please provide a reason for "Not Seen"',
                inputPlaceholder: 'Enter reason here...',
                inputAttributes: {
                    'aria-label': 'Reason'
                },
                inputValidator: (value) => {
                    if (!value) {
                        return 'You must enter a reason!';
                    }
                },
                showCancelButton: true,
                confirmButtonText: 'Submit',
                cancelButtonText: 'Cancel',
                preConfirm: (reason) => {
                    const formData = form.serializeArray();
                    formData.push({ name: 'not_seen_reason', value: reason });

                    return $.ajax({
                        type: 'POST',
                        url: '',
                        data: $.param(formData),
                        dataType: 'json'
                    }).then(response => {
                        if (!response.success) {
                            throw new Error('Failed to update.');
                        }
                        return response;
                    }).catch(error => {
                        Swal.showValidationMessage(`Request failed: ${error}`);
                    });
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated',
                        text: 'Status updated successfully!',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    setTimeout(() => {
                        table.row(row).remove().draw();
                    }, 1000);
                }
            });

        } else if (status === 'Seen') {
            $.ajax({
                type: 'POST',
                url: '',
                data: form.serialize(),
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated',
                            text: 'Status updated successfully!',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        setTimeout(() => {
                            table.row(row).remove().draw();
                        }, 1000);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to update.'
                        });
                    }
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Server error occurred.'
                    });
                }
            });
        }
    });
});
</script>
</body>
</html>
