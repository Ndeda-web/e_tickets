<?php
session_start();
require_once 'conf/config.php';
require_once 'conf/checklogin.php';
require_once 'vendor/autoload.php';

use Dompdf\Dompdf;

check_login();

$patient_id = intval($_GET['id'] ?? 0);

// Fetch patient record
$stmt = $mysqli->prepare("SELECT * FROM register_patient WHERE id = ?");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
$patient = $result->fetch_assoc();
$stmt->close();

if (!$patient) {
    die("Patient record not found.");
}

$fields = [
    'case_referred_by' => 'Case Referred By',
    'brought_by' => 'Brought By',
    'brought_by_contact' => 'Brought By Contact',
    'reason_for_admission' => 'Reason for Admission',
    'ward' => 'Ward',
    'client_name' => 'Client Name',
    'client_contact' => 'Client Contact',
    'op_ip_no' => 'OP/IP Number',
    'age' => 'Age',
    'sex' => 'Sex',
    'marital_status' => 'Marital Status',
    'date_admitted' => 'Date Admitted',
    'date_removed_from_ward' => 'Date Removed from Ward',
    'date_discharged' => 'Date Discharged',
    'education' => 'Education',
    'occupation' => 'Occupation',
    'occupation_other' => 'Other Occupation',
    'no_of_children' => 'No. of Children',
    'next_of_kin' => 'Next of Kin',
    'relationship_kin' => 'Relationship to Kin',
    'kin_contact' => 'Kin Contact',
    'registered_to_sha' => 'Registered to SHA',
    'sha_reason' => 'SHA Reason',
    'nationality' => 'Nationality',
    'county' => 'County',
    'subcounty' => 'Subcounty',
    'location' => 'Location',
    'sublocation' => 'Sublocation',
    'area_ass_chief' => 'Assistant Chief Area',
    'house' => 'House',
    'area_chief' => 'Area Chief',
    'village_elder' => 'Village Elder',
    'village' => 'Village',
    'homestead' => 'Homestead',
    'nearest_school' => 'Nearest School',
    'nearest_market' => 'Nearest Market',
    'nearest_church' => 'Nearest Church',
    'next_police_station' => 'Next Police Station',
    'case_history' => 'Case History',
    'reason_closed' => 'Reason Closed',
    'reason_opened' => 'Reason Opened',
    'created_at' => 'Date Created'
];

// Compute PDS Days from date_removed_from_ward to today
$date_removed = $patient['date_removed_from_ward'] ?? '';
if (!empty($date_removed) && $date_removed !== '0000-00-00') {
    $pds_start = new DateTime($date_removed);
    $pds_now = new DateTime();
    $interval = $pds_start->diff($pds_now);
    $pdsDays = $interval->days;
} else {
    $pdsDays = 'N/A';
}

// Export PDF
if (isset($_GET['export']) && $_GET['export'] === 'pdf') {
    ob_start();
    ?>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        h2, h3, h4, p { text-align: center; margin: 2px; }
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
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
            vertical-align: top;
        }
    </style>

    <div class="watermark">Patient File</div>
    <h2>JOOTRH HOSPITAL</h2>
    <h3>Medical Social Work</h3>
    <h4>PATIENT FILE REPORT</h4>
    <p><strong><?= htmlspecialchars($patient['client_name']) ?> (PDS <?= $pdsDays ?> days)</strong></p>
    <p><strong>Date Generated:</strong> <?= date('Y-m-d') ?></p>

    <table>
        <?php foreach ($fields as $key => $label): ?>
            <tr>
                <th><?= $label ?></th>
                <td><?= nl2br(htmlspecialchars($patient[$key] ?? '—')) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <?php
    $html = ob_get_clean();
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream("Patient_File_Report.pdf", ["Attachment" => true]);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed layout-compact">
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

          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h5 class="mb-0">Patient File: <?= htmlspecialchars($patient['client_name']) ?></h5>
              <div>
                <a href="?id=<?= $patient_id ?>&export=pdf" class="btn btn-sm btn-danger me-1">Export PDF</a>
                <a href="pages_manage_register.php" class="btn btn-sm btn-secondary">← Back to List</a>
              </div>
            </div>

            <div class="card-body">
              <div class="row g-4">
                <?php
                foreach ($fields as $key => $label):
                    $value = nl2br(htmlspecialchars($patient[$key] ?? '—'));
                ?>
                <div class="col-md-6">
                  <div class="border rounded p-3 h-100">
                    <strong><?= $label ?>:</strong><br>
                    <span><?= $value ?: '—' ?></span>
                  </div>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>

<div class="layout-overlay layout-menu-toggle"></div>
<?php include 'components/script.php'; ?>
</body>
</html>
