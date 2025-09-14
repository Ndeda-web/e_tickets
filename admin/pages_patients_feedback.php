<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

use Dompdf\Dompdf;
require_once 'vendor/autoload.php';

// Helper: Categorize rating
function categorize_rating($rating) {
    if ($rating >= 4.5) return "Excellent";
    if ($rating >= 3.5) return "Good";
    if ($rating >= 2.5) return "Average";
    if ($rating >= 1.5) return "Poor";
    return "Very Poor";
}

// ✅ Step 1: Unread feedback WITH comments only
$unreadResult = $mysqli->query("
    SELECT COUNT(*) AS count 
    FROM patient_feedback 
    WHERE is_read = 0 
      AND comment IS NOT NULL 
      AND comment != ''
");
$unreadCount = $unreadResult->fetch_assoc()['count'];

// ✅ Step 2: Get last reminder count
$lastReminderCheck = $mysqli->query("SELECT last_reminder_count FROM feedback_reminders WHERE id = 1");
$lastReminderSent = $lastReminderCheck->fetch_assoc()['last_reminder_count'] ?? 0;

// ✅ Step 3: Send SMS if new feedbacks have increased by 2 or more
$newCount = $unreadCount - $lastReminderSent;

if ($newCount >= 2) {
    // Get the newest unread patient names
    $newFeedbacksResult = $mysqli->query("
        SELECT patient_name 
        FROM patient_feedback 
        WHERE is_read = 0 
          AND comment IS NOT NULL 
          AND comment != '' 
        ORDER BY submitted_at DESC 
        LIMIT $newCount
    ");
    $newFeedbacks = $newFeedbacksResult->fetch_all(MYSQLI_ASSOC);
    $names = array_column($newFeedbacks, 'patient_name');
    $namesList = implode(", ", $names);

    $phone_number = "254798045521"; // Replace with actual admin number
    $message = "You have $newCount new patient feedback(s) from: $namesList. Please log in to the portal.";

    $url = "https://quicksms.advantasms.com/api/services/sendsms/";
    $data = [
        "apikey"     => "90079b9c5a8abfaea85864d5ca8bd9cb",
        "partnerID"  => "9876",
        "mobile"     => $phone_number,
        "message"    => $message,
        "shortcode"  => "JOOTRH"
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $response = curl_exec($ch);
    curl_close($ch);

    // ✅ Update the last_reminder_count
    $mysqli->query("UPDATE feedback_reminders SET last_reminder_count = $unreadCount WHERE id = 1");
}

// ✅ Step 4: Date filter
$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';
$dateFilterSql = '';
$params = [];
$types = '';

if ($startDate && $endDate) {
    $dateFilterSql = " AND DATE(submitted_at) BETWEEN ? AND ? ";
    $params[] = $startDate;
    $params[] = $endDate;
    $types .= 'ss';
}

// ✅ Step 5: Pagination setup
$limit = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

// ✅ Step 6: Count total feedbacks
$countSql = "SELECT COUNT(*) AS total FROM patient_feedback WHERE comment IS NOT NULL AND rating IS NOT NULL $dateFilterSql";
$countStmt = $mysqli->prepare($countSql);
if ($params) $countStmt->bind_param($types, ...$params);
$countStmt->execute();
$totalFeedbacks = $countStmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalFeedbacks / $limit);
$countStmt->close();

// ✅ Step 7: Fetch feedback data
$dataSql = "SELECT id, clinic_name, patient_name, rating, comment, submitted_at 
            FROM patient_feedback 
            WHERE comment IS NOT NULL AND rating IS NOT NULL 
            $dateFilterSql 
            ORDER BY submitted_at DESC 
            LIMIT ?, ?";
$dataStmt = $mysqli->prepare($dataSql);
if ($params) {
    $types .= 'ii';
    $params[] = $offset;
    $params[] = $limit;
    $dataStmt->bind_param($types, ...$params);
} else {
    $dataStmt->bind_param("ii", $offset, $limit);
}
$dataStmt->execute();
$feedbacks = $dataStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$dataStmt->close();

// ✅ Step 8: Export logic (CSV / PDF)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['export_csv']) || isset($_POST['export_pdf']))) {
    $exportSql = "SELECT clinic_name, patient_name, rating, comment, submitted_at 
                  FROM patient_feedback 
                  WHERE comment IS NOT NULL AND rating IS NOT NULL 
                  $dateFilterSql 
                  ORDER BY submitted_at DESC";
    $exportStmt = $mysqli->prepare($exportSql);
    if ($params) {
        $bindParams = array_slice($params, 0, count($params) - 2); // remove LIMIT/OFFSET
        $exportStmt->bind_param(substr($types, 0, -2), ...$bindParams);
    }
    $exportStmt->execute();
    $exportData = $exportStmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $exportStmt->close();

    if (isset($_POST['export_csv'])) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename=feedbacks.csv');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Clinic', 'Patient Name', 'Rating', 'Category', 'Comment', 'Submitted At']);
        foreach ($exportData as $row) {
            fputcsv($out, [
                $row['clinic_name'],
                $row['patient_name'],
                $row['rating'],
                categorize_rating($row['rating']),
                $row['comment'],
                $row['submitted_at']
            ]);
        }
        fclose($out);
        exit;
    }

    if (isset($_POST['export_pdf'])) {
        $html = '<h3 style="text-align:center;">Patient Feedback</h3>';
        $html .= '<table border="1" width="100%" cellspacing="0" cellpadding="5"><thead>
                    <tr>
                        <th>Clinic</th>
                        <th>Patient Name</th>
                        <th>Rating</th>
                        <th>Category</th>
                        <th>Comment</th>
                        <th>Submitted At</th>
                    </tr></thead><tbody>';
        foreach ($exportData as $row) {
            $html .= "<tr>
                        <td>" . htmlspecialchars($row['clinic_name']) . "</td>
                        <td>" . htmlspecialchars($row['patient_name']) . "</td>
                        <td>" . htmlspecialchars($row['rating']) . "</td>
                        <td>" . htmlspecialchars(categorize_rating($row['rating'])) . "</td>
                        <td>" . htmlspecialchars($row['comment']) . "</td>
                        <td>" . htmlspecialchars($row['submitted_at']) . "</td>
                      </tr>";
        }
        $html .= '</tbody></table>';

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream("feedbacks.pdf");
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
                    <h3>Patient Feedback</h3>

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
                            <a href="pages_patients_feedback.php" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    </form>

                    <!-- Feedback Table -->
                    <div class="card p-3 shadow-sm">
                        <?php if ($feedbacks): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>Clinic</th>
                                            <th>Patient</th>
                                            <th>Rating</th>
                                            <th>Comment</th>
                                            <th>Submitted</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = $offset + 1; foreach ($feedbacks as $row): ?>
                                            <tr>
                                                <td><?= $i++ ?></td>
                                                <td><?= htmlspecialchars($row['clinic_name']) ?></td>
                                                <td><?= htmlspecialchars($row['patient_name']) ?></td>
                                                <td>
                                                    <?php
                                                    $rating = $row['rating'];
                                                    $category = categorize_rating($rating);
                                                    $badgeClass = match ($category) {
                                                        'Excellent' => 'bg-success',
                                                        'Good' => 'bg-primary',
                                                        'Average' => 'bg-warning text-dark',
                                                        'Poor' => 'bg-orange text-dark',
                                                        'Very Poor' => 'bg-danger',
                                                        default => 'bg-secondary'
                                                    };
                                                    ?>
                                                    <?= htmlspecialchars($rating) ?> / 5
                                                    <span class="badge <?= $badgeClass ?> ms-1">
                                                        <?= $category ?>
                                                    </span>
                                                </td>
                                                <td><?= htmlspecialchars($row['comment']) ?></td>
                                                <td><?= htmlspecialchars($row['submitted_at']) ?></td>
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
                            <div class="alert alert-info">No feedback available.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Optional: Custom style for orange badge -->
<style>
.bg-orange {
    background-color: #fd7e14 !important;
}
</style>

<?php include 'components/script.php'; ?>
</body>
</html>
