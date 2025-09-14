<?php
session_start();
date_default_timezone_set('Africa/Nairobi');

include('conf/config.php');
include('conf/checklogin.php');
check_login();

use Dompdf\Dompdf;
require_once 'vendor/autoload.php';

$selected_event = $_POST['event_id'] ?? '';
$sales_records = [];

// session role
$admin_id = $_SESSION['admin_id'];
$user_role = $_SESSION['role'] ?? 'User';
$isSuperAdmin = ($user_role === 'Super Admin');

// Totals
$total_tickets_sold = 0;
$total_running_amount = 0;
$total_expected_sales = 0;
$total_remaining_unsold = 0;

/* --- Build query with filters --- */
$query = "
    SELECT 
        t.id,
        t.reference,
        t.amount,
        t.status,
        t.assigned_phone,
        t.email,
        t.created_at,
        e.id as event_id,
        e.title AS event_title,
        e.location,
        e.event_date,
        e.organized_by,
        e.client_id,
        t.ticket_details
    FROM eticket_transactions t
    JOIN events e ON t.event_id = e.id
    WHERE t.status = 'completed' 
      AND t.ticket_details IS NOT NULL
";

// restrict if not super admin
if (!$isSuperAdmin) {
    $query .= " AND e.client_id = " . intval($admin_id);
}

if (!empty($selected_event)) {
    $query .= " AND e.id = " . intval($selected_event);
}

$query .= " ORDER BY t.created_at DESC";

$result = $mysqli->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $row['tickets_breakdown'] = [];
        $row['tickets_count'] = 0;
        if (!empty($row['ticket_details'])) {
            $ticket_data = json_decode($row['ticket_details'], true);
            if (is_array($ticket_data)) {
                foreach ($ticket_data as $ticket_id => $qty) {
                    $tq = $mysqli->prepare("SELECT type, price, quantity, sold FROM event_tickets WHERE id=?");
                    $tq->bind_param("i", $ticket_id);
                    $tq->execute();
                    $tres = $tq->get_result()->fetch_assoc();
                    $tq->close();
                    if ($tres) {
                        $row['tickets_breakdown'][] = $qty . " x " . $tres['type'] . " (KES " . number_format($tres['price'], 2) . ")";
                        $row['tickets_count'] += $qty;

                        // running totals
                        $total_tickets_sold += $qty;
                        $total_running_amount += $qty * $tres['price'];
                    }
                }
            }
        }
        $sales_records[] = $row;
    }
}

/* --- Calculate expected sales and remaining tickets --- */
$ticket_query = "SELECT price, quantity, sold FROM event_tickets WHERE 1=1";
if (!$isSuperAdmin) {
    $ticket_query .= " AND event_id IN (SELECT id FROM events WHERE client_id=" . intval($admin_id) . ")";
}
if (!empty($selected_event)) {
    $ticket_query .= " AND event_id=" . intval($selected_event);
}
$tickets_res = $mysqli->query($ticket_query);
if ($tickets_res) {
    while ($tr = $tickets_res->fetch_assoc()) {
        $total_expected_sales += $tr['quantity'] * $tr['price'];
        $total_remaining_unsold += ($tr['quantity'] - $tr['sold']);
    }
}

/* --- Event name for header --- */
$event_name = "All Events";
if (!empty($selected_event)) {
    $ename_q = $mysqli->query("SELECT title FROM events WHERE id=" . intval($selected_event));
    if ($ename_q && $ename = $ename_q->fetch_assoc()) {
        $event_name = $ename['title'];
    }
}

/* --- Export CSV --- */
if (isset($_POST['export_csv']) && $sales_records) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="ticket_sales_report.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['#', 'Event', 'Reference', 'Tickets', 'Amount (KES)', 'Phone', 'Email', 'Created At']);
    $i = 1;
    foreach ($sales_records as $row) {
        fputcsv($output, [
            $i++,
            $row['event_title'],
            $row['reference'],
            implode("; ", $row['tickets_breakdown']),
            $row['amount'],
            $row['assigned_phone'],
            $row['email'],
            $row['created_at']
        ]);
    }
    // add totals row
    fputcsv($output, []);
    fputcsv($output, [
        "Totals", "", "", 
        "Tickets Sold: $total_tickets_sold", 
        "Running: $total_running_amount", 
        "Expected: $total_expected_sales",
        "Remaining: $total_remaining_unsold"
    ]);
    fclose($output);
    exit;
}

/* --- Export PDF --- */
if (isset($_POST['export_pdf']) && $sales_records) {
    $html = '
    <style>
        h1, h3, p { text-align: center; margin: 0; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; margin-top:15px;}
        th, td { border: 1px solid #000; padding: 4px; }
        tfoot td { font-weight:bold; }
        @page { margin: 100px 50px 60px 50px; }
        body::before {
            content: "' . addslashes($event_name) . '";
            position: fixed;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 48px;
            color: rgba(0, 0, 0, 0.08);
            z-index: -1;
        }
    </style>
    <html><body>
    <h1>3Dollarweb Ticketing</h1>
    <h3>' . htmlspecialchars($event_name) . '</h3>
    <p><strong>Date Generated:</strong> ' . date('Y-m-d H:i:s') . '</p>
    <p><strong>Ticket Sales</strong></p>
    <table>
        <thead>
            <tr>
                <th>#</th><th>Event</th><th>Reference</th><th>Tickets</th><th>Amount (KES)</th><th>Phone</th><th>Email</th><th>Created At</th>
            </tr>
        </thead>
        <tbody>';
    $i = 1;
    foreach ($sales_records as $row) {
        $html .= '<tr>
            <td>' . $i++ . '</td>
            <td>' . htmlspecialchars($row['event_title']) . '</td>
            <td>' . $row['reference'] . '</td>
            <td>' . htmlspecialchars(implode("; ", $row['tickets_breakdown'])) . '</td>
            <td>' . number_format($row['amount'], 2) . '</td>
            <td>' . htmlspecialchars($row['assigned_phone']) . '</td>
            <td>' . htmlspecialchars($row['email']) . '</td>
            <td>' . $row['created_at'] . '</td>
        </tr>';
    }

    // summary row
    $html .= '</tbody>
        <tfoot>
            <tr>
                <td colspan="8"><b>
                    Total Tickets Sold: ' . $total_tickets_sold . ' | 
                    Running Amount: KES ' . number_format($total_running_amount, 2) . ' | 
                    Expected Sales: KES ' . number_format($total_expected_sales, 2) . ' | 
                    Remaining Unsold Tickets: ' . $total_remaining_unsold . '
                </b></td>
            </tr>
        </tfoot>
    </table>
    </body></html>';

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("ticket_sales_report.pdf");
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
                    <h3>Comprehensive Ticket Sales Report</h3>

                    <!-- Filter Form -->
                    <form method="POST" class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="event_id">Filter by Event:</label>
                            <select name="event_id" id="event_id" class="form-control">
                                <option value="">-- All Events --</option>
                                <?php
                                if ($isSuperAdmin) {
                                    $events = $mysqli->query("SELECT id, title FROM events ORDER BY title ASC");
                                } else {
                                    $events = $mysqli->query("SELECT id, title FROM events WHERE client_id=" . intval($admin_id) . " ORDER BY title ASC");
                                }
                                while ($ev = $events->fetch_assoc()) {
                                    $sel = ($selected_event == $ev['id']) ? 'selected' : '';
                                    echo "<option value='{$ev['id']}' $sel>" . htmlspecialchars($ev['title']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-8 d-flex align-items-end">
                            <button type="submit" name="filter" class="btn btn-primary me-2">Apply Filter</button>
                            <?php if ($sales_records) { ?>
                                <button type="submit" name="export_csv" class="btn btn-success btn-sm me-2">Export CSV</button>
                                <button type="submit" name="export_pdf" class="btn btn-danger btn-sm">Export PDF</button>
                            <?php } ?>
                        </div>
                    </form>

                    <?php if ($sales_records) { ?>
                        <div class="table-responsive print-area">
                            <table id="salesTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Event</th>
                                        <th>Reference</th>
                                        <th>Tickets</th>
                                        <th>Amount (KES)</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1;
                                    foreach ($sales_records as $row) { ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><?= htmlspecialchars($row['event_title']) ?></td>
                                            <td><?= $row['reference'] ?></td>
                                            <td><?= htmlspecialchars(implode("; ", $row['tickets_breakdown'])) ?></td>
                                            <td><?= number_format($row['amount'], 2) ?></td>
                                            <td><?= htmlspecialchars($row['assigned_phone']) ?></td>
                                            <td><?= htmlspecialchars($row['email']) ?></td>
                                            <td><?= $row['created_at'] ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="8"><b>
                                            Total Tickets Sold: <?= $total_tickets_sold ?> | 
                                            Running Amount: KES <?= number_format($total_running_amount, 2) ?> | 
                                            Expected Sales: KES <?= number_format($total_expected_sales, 2) ?> | 
                                            Remaining Unsold Tickets: <?= $total_remaining_unsold ?>
                                        </b></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php } else { ?>
                        <div class="alert alert-info mt-3">No completed ticket sales records found.</div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('#salesTable').DataTable({
        "pageLength": 10
    });
});
</script>

<?php include 'components/script.php'; ?>
</body>
</html>
