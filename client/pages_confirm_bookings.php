<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Nairobi');

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

$message = "";

// Handle confirmation or rejection
if (isset($_POST['action'])) {
    // Bulk confirm
    if ($_POST['action'] === 'bulk_confirm' && !empty($_POST['selected_bookings']) && is_array($_POST['selected_bookings'])) {
        $ids = $_POST['selected_bookings'];
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $types = str_repeat('i', count($ids));

        // Confirm bookings
        $stmt = $mysqli->prepare("UPDATE clinic_bookings SET is_confirmed = 1 WHERE id IN ($placeholders)");
        $stmt->bind_param($types, ...$ids);
        $stmt->execute();
        $stmt->close();

        // Get patient details
        $stmt = $mysqli->prepare("SELECT patient_name, phone_number, clinic, booking_date FROM clinic_bookings WHERE id IN ($placeholders)");
        $stmt->bind_param($types, ...$ids);
        $stmt->execute();
        $result = $stmt->get_result();

        $successCount = 0;
        while ($row = $result->fetch_assoc()) {
            $formattedDate = date('l, j/n/y', strtotime($row['booking_date']));
            $smsText = "Polite Reminder: Hello {$row['patient_name']}, your appointment at the {$row['clinic']} clinic on {$formattedDate} is confirmed. Please arrive by 8:00 AM for check-in. Thank you for choosing JOOTRH. Motto: Excellent Clinical Outcomes.";

            $data = [
                "apikey"    => "90079b9c5a8abfaea85864d5ca8bd9cb",
                "partnerID" => "9876",
                "mobile"    => $row['phone_number'],
                "message"   => $smsText,
                "shortcode" => "JOOTRH"
            ];

            $ch = curl_init("https://quicksms.advantasms.com/api/services/sendsms/");
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_exec($ch);
            curl_close($ch);

            $successCount++;
        }
        $stmt->close();
        $message = "Successfully confirmed $successCount booking(s) and sent SMS reminders.";
    }

    // Single confirm
    elseif ($_POST['action'] === 'confirm' && isset($_POST['booking_id'])) {
        $id = (int) $_POST['booking_id'];

        $stmt = $mysqli->prepare("UPDATE clinic_bookings SET is_confirmed = 1 WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        $stmt = $mysqli->prepare("SELECT patient_name, phone_number, clinic, booking_date FROM clinic_bookings WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->bind_result($patient_name, $phone_number, $clinic, $booking_date);
        $stmt->fetch();
        $stmt->close();

        $formattedDate = date('l, j/n/y', strtotime($booking_date));
        $smsText = "Polite Reminder: Hello $patient_name, your appointment at the $clinic clinic on $formattedDate is confirmed. Please arrive by 8:00 AM for check-in. Thank you for choosing JOOTRH. Motto: Excellent Clinical Outcomes.";

        $data = [
            "apikey"    => "90079b9c5a8abfaea85864d5ca8bd9cb",
            "partnerID" => "9876",
            "mobile"    => $phone_number,
            "message"   => $smsText,
            "shortcode" => "JOOTRH"
        ];

        $ch = curl_init("https://quicksms.advantasms.com/api/services/sendsms/");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_exec($ch);
        curl_close($ch);

        $message = "Booking confirmed and SMS reminder sent to $patient_name.";
    }

    // Reject booking with regret SMS
    elseif ($_POST['action'] === 'reject' && isset($_POST['booking_id'])) {
        $id = (int) $_POST['booking_id'];
        $reason = trim($_POST['rejection_reason'] ?? '');

        if (empty($reason)) {
            $_SESSION['flash_message'] = "Rejection reason is required.";
            header("Location: " . basename($_SERVER['PHP_SELF']));
            exit();
        }

        $stmt = $mysqli->prepare("UPDATE clinic_bookings SET is_confirmed = 2, rejection_reason = ? WHERE id = ?");
        $stmt->bind_param("si", $reason, $id);
        $stmt->execute();
        $stmt->close();

        $stmt = $mysqli->prepare("SELECT patient_name, phone_number, clinic, booking_date FROM clinic_bookings WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->bind_result($patient_name, $phone_number, $clinic, $booking_date);
        $stmt->fetch();
        $stmt->close();

        $formattedDate = date('l, j/n/y', strtotime($booking_date));
        $smsText = "Dear $patient_name, we regret to inform you that your appointment at the $clinic clinic scheduled for $formattedDate has been cancelled due to: \"$reason\". We sincerely apologize for the inconvenience caused. Our team will reschedule your appointment to a later date and notify you accordingly. Thank you for your understanding. - JOOTRH";

        $data = [
            "apikey"    => "90079b9c5a8abfaea85864d5ca8bd9cb",
            "partnerID" => "9876",
            "mobile"    => $phone_number,
            "message"   => $smsText,
            "shortcode" => "JOOTRH"
        ];

        $ch = curl_init("https://quicksms.advantasms.com/api/services/sendsms/");
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_exec($ch);
        curl_close($ch);

        $message = "Booking cancelled and regret SMS sent to $patient_name.";
    }

    // Redirect with preserved filters
    $queryParams = [];
    if (!empty($_GET['clinic']))     $queryParams['clinic'] = $_GET['clinic'];
    if (!empty($_GET['start_date'])) $queryParams['start_date'] = $_GET['start_date'];
    if (!empty($_GET['end_date']))   $queryParams['end_date'] = $_GET['end_date'];

    $_SESSION['flash_message'] = $message;

    $redirectUrl = basename($_SERVER['PHP_SELF']) . (count($queryParams) ? '?' . http_build_query($queryParams) : '');
    header("Location: $redirectUrl");
    exit();
}

// Filters
$selectedClinic = $_GET['clinic'] ?? '';
$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';

$bookings = [];
$showResults = false;

if ($selectedClinic || $startDate || $endDate) {
    $showResults = true;

    $queryStr = "SELECT * FROM clinic_bookings WHERE is_confirmed = 0";
    $params = [];
    $types = "";

    if ($selectedClinic) {
        $queryStr .= " AND clinic = ?";
        $params[] = $selectedClinic;
        $types .= "s";
    }

    if ($startDate && $endDate) {
        $queryStr .= " AND DATE(booking_date) BETWEEN ? AND ?";
        $params[] = $startDate;
        $params[] = $endDate;
        $types .= "ss";
    } elseif ($startDate) {
        $queryStr .= " AND DATE(booking_date) >= ?";
        $params[] = $startDate;
        $types .= "s";
    } elseif ($endDate) {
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
}

// Get distinct clinics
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
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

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
                            <h5 class="mb-0">Confirm or Cancel Clinic Bookings</h5>
                        </div>
                        <div class="card-body">

                            <?php if (!empty($_SESSION['flash_message'])): ?>
                                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                <script>
                                    document.addEventListener("DOMContentLoaded", function () {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Success',
                                            text: <?= json_encode($_SESSION['flash_message']) ?>,
                                            confirmButtonColor: '#3085d6',
                                            confirmButtonText: 'OK'
                                        });
                                    });
                                </script>
                                <?php unset($_SESSION['flash_message']); ?>
                            <?php endif; ?>

                            <!-- Filter Form -->
                            <form class="row g-3 mb-3" method="get">
                                <div class="col-md-3">
                                    <label for="clinic" class="form-label">Filter by Clinic</label>
                                    <select id="clinic" name="clinic" class="form-select form-select-sm">
                                        <option value="">-- All Clinics --</option>
                                        <?php foreach ($clinics as $clinic): ?>
                                            <option value="<?= htmlspecialchars($clinic) ?>" <?= ($selectedClinic == $clinic) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($clinic) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="start_date" class="form-label">Start Date</label>
                                    <input type="date" id="start_date" name="start_date" class="form-control form-control-sm"
                                           value="<?= htmlspecialchars($startDate) ?>">
                                </div>
                                <div class="col-md-3">
                                    <label for="end_date" class="form-label">End Date</label>
                                    <input type="date" id="end_date" name="end_date" class="form-control form-control-sm"
                                           value="<?= htmlspecialchars($endDate) ?>">
                                </div>
                                <div class="col-md-3 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-sm me-2">Filter</button>
                                    <a href="<?= basename($_SERVER['PHP_SELF']) ?>" class="btn btn-secondary btn-sm">Reset</a>
                                </div>
                            </form>

                            <?php if (!$showResults): ?>
                                <p class="text-muted">Please filter by clinic or date range to view pending bookings.</p>
                            <?php elseif (count($bookings) === 0): ?>
                                <p class="text-muted">No pending bookings found for the selected filter(s).</p>
                            <?php else: ?>

                                <!-- Bulk Action Form -->
                                <form method="post" id="bulkActionForm" class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <button type="button" id="bulkConfirmBtn" class="btn btn-success btn-sm me-2">
                                            <i class="bx bx-check-circle me-1"></i> Confirm Selected
                                        </button>
                                        <span id="selectedCount" class="badge bg-primary me-2">0 selected</span>
                                    </div>
                                    <input type="hidden" name="action" value="bulk_confirm">

                                    <div class="table-responsive">
                                        <table id="bookingTable" class="table table-bordered">
                                            <thead class="table-light">
                                            <tr>
                                                <th><input type="checkbox" id="selectAll"></th>
                                                <th>Clinic</th>
                                                <th>Name</th>
                                                <th>Patient No</th>
                                                <th>Date Booked</th>
                                                <th>Visiting Date</th>
                                                <th>Visit</th>
                                                <th>Phone</th>
                                                <th>Overbooked</th>
                                                <th>Booked By</th>
                                                <th>Diagnosis</th>
                                                <th>Actions</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php foreach ($bookings as $booking): ?>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" class="row-checkbox" value="<?= $booking['id'] ?>">
                                                    </td>
                                                    <td><?= htmlspecialchars($booking['clinic']) ?></td>
                                                    <td><?= htmlspecialchars($booking['patient_name']) ?></td>
                                                    <td><?= htmlspecialchars($booking['patient_id']) ?></td>
                                                    <td><?= htmlspecialchars($booking['created_at']) ?></td>
                                                    <td><?= htmlspecialchars($booking['booking_date']) ?></td>
                                                    <td><?= htmlspecialchars($booking['visit_type']) ?></td>
                                                    <td><?= htmlspecialchars($booking['phone_number']) ?></td>
                                                    <td>
                                                        <span class="badge <?= $booking['is_overbooked'] ? 'bg-danger' : 'bg-success' ?>">
                                                            <?= $booking['is_overbooked'] ? 'Yes' : 'No' ?>
                                                        </span>
                                                    </td>
                                                    <td><?= htmlspecialchars($booking['reported_by']) ?></td>
                                                    <td><?= nl2br(htmlspecialchars($booking['comments'])) ?></td>
                                                    <td>
                                                        <form method="post" class="booking-form">
                                                            <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                                                            <button type="submit" name="action" value="confirm" class="btn btn-success btn-sm mb-1">Confirm</button>
                                                            <button type="button" class="btn btn-danger btn-sm openRejectModal" data-booking-id="<?= $booking['id'] ?>">Cancel</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" id="rejectForm">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="rejectModalLabel">Cancel Booking</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="booking_id" id="rejectBookingId">
                    <input type="hidden" name="action" value="reject">
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">Reason for Cancellation</label>
                        <textarea name="rejection_reason" id="rejection_reason" rows="3" class="form-control" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">Submit Cancellation</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- JS -->
<?php include 'components/script.php'; ?>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function () {
        let selectedCheckboxes = [];

        const table = $('#bookingTable').DataTable({
            pageLength: 10,
            order: [[3, 'asc']],
            columnDefs: [{ targets: 0, orderable: false }],
            drawCallback: function () {
                $('.row-checkbox').each(function () {
                    const id = $(this).val();
                    $(this).prop('checked', selectedCheckboxes.includes(id));
                });
                updateSelectedCount();
            }
        });

        function updateSelectedCount() {
            $('#selectedCount').text(selectedCheckboxes.length + ' selected');
        }

        $(document).on('change', '.row-checkbox', function () {
            const id = $(this).val();
            if (this.checked) {
                if (!selectedCheckboxes.includes(id)) {
                    selectedCheckboxes.push(id);
                }
            } else {
                selectedCheckboxes = selectedCheckboxes.filter(item => item !== id);
            }
            updateSelectedCount();
        });

        $('#selectAll').on('change', function () {
            const checked = this.checked;
            $('.row-checkbox').each(function () {
                $(this).prop('checked', checked).trigger('change');
            });
        });

        $('#bulkConfirmBtn').on('click', function () {
            if (selectedCheckboxes.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Selection',
                    text: 'Please select at least one booking to confirm',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
                return;
            }

            Swal.fire({
                title: 'Confirm Multiple Bookings?',
                text: `You are about to confirm ${selectedCheckboxes.length} booking(s). SMS reminders will be sent to all selected patients.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, confirm all'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#bulkActionForm input[name="selected_bookings[]"]').remove();
                    selectedCheckboxes.forEach(function (id) {
                        $('#bulkActionForm').append(
                            $('<input>').attr({
                                type: 'hidden',
                                name: 'selected_bookings[]',
                                value: id
                            })
                        );
                    });
                    $('#bulkActionForm').submit();
                }
            });
        });

        // Open Reject Modal
        $(document).on('click', '.openRejectModal', function () {
            const bookingId = $(this).data('booking-id');
            $('#rejectBookingId').val(bookingId);
            $('#rejection_reason').val('');
            const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
            modal.show();
        });
    });
</script>
</body>
</html>
