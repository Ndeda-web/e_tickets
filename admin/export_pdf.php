<?php
require 'vendor/autoload.php';
use Dompdf\Dompdf;

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

$start_date = $_POST['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? '';

$report_records = [];

if ($start_date && $end_date) {
    $query = "
        SELECT *
        FROM patient_reports
        WHERE report_date BETWEEN ? AND ?
        ORDER BY report_date DESC
    ";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('ss', $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $report_records[] = $row;
    }
    $stmt->close();
}

// Generate HTML for the PDF
ob_start();
?>

<h2 style="text-align: center;">Patient Report: <?= htmlspecialchars($start_date) ?> to <?= htmlspecialchars($end_date) ?></h2>
<table border="1" cellpadding="5" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>#</th>
            <th>Report Date</th>
            <th>Nurse Name</th>
            <th>Account Type</th>
            <th>Adults</th>
            <th>Children</th>
            <th>Mothers</th>
            <th>Babies</th>
            <th>Total</th>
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
                <td>{$row['adults']}</td>
                <td>{$row['children']}</td>
                <td>{$row['mothers']}</td>
                <td>{$row['babies']}</td>
                <td>{$row['total']}</td>
                <td>{$row['created_at']}</td>
            </tr>";
            $i++;
        }
        ?>
    </tbody>
</table>

<?php
$html = ob_get_clean();

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("patient_report_{$start_date}_to_{$end_date}.pdf", ["Attachment" => true]);
exit;
