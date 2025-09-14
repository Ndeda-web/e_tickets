<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$admin_id = $_SESSION['admin_id'];

// Close file
if (isset($_POST['close_file'])) {
    $patient_id = $_POST['patient_id'];
    $reason_closed = trim($_POST['reason_closed']);
    $today = date('Y-m-d');

    // Check if patient has been removed from ward before closing
    $check = $mysqli->prepare("SELECT date_removed_from_ward FROM register_patient WHERE id = ?");
    $check->bind_param('i', $patient_id);
    $check->execute();
    $check->bind_result($date_removed_from_ward);
    $check->fetch();
    $check->close();

    if (!$date_removed_from_ward) {
        $err = "Cannot close file — patient is still in ward.";
    } else {
        $stmt = $mysqli->prepare("UPDATE register_patient 
            SET date_discharged = ?, reason_closed = ?, reason_opened = NULL 
            WHERE id = ? AND date_discharged IS NULL");
        $stmt->bind_param('ssi', $today, $reason_closed, $patient_id);
        $stmt->execute();
        $stmt->affected_rows > 0 ? $success = "Patient file closed successfully." : $err = "Failed to close file or file already closed.";
        $stmt->close();
    }
}

// Open file
if (isset($_POST['open_file'])) {
    $patient_id = $_POST['patient_id'];
    $reason_opened = trim($_POST['reason_opened']);

    $stmt = $mysqli->prepare("UPDATE register_patient 
        SET date_discharged = NULL, reason_opened = ?, reason_closed = NULL 
        WHERE id = ? AND date_discharged IS NOT NULL");
    $stmt->bind_param('si', $reason_opened, $patient_id);
    $stmt->execute();
    $stmt->affected_rows > 0 ? $success = "Patient file reopened successfully." : $err = "Failed to reopen file or already open.";
    $stmt->close();
}

// Filter by status
$status = $_GET['status'] ?? 'admitted';
$sql = "SELECT id, client_name, op_ip_no, ward, date_admitted, date_discharged, date_removed_from_ward 
        FROM register_patient";

if ($status === 'admitted') {
    $sql .= " WHERE date_discharged IS NULL";
} elseif ($status === 'discharged') {
    $sql .= " WHERE date_discharged IS NOT NULL";
}

$sql .= " ORDER BY created_at DESC";

$patients = [];
$result = $mysqli->query($sql);
while ($row = $result->fetch_assoc()) {
    $patients[] = $row;
}
?>

<!doctype html>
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
              <h5 class="mb-0">Manage Patient Files (PDS — Post Discharge Stay)</h5>
              <form method="GET" class="d-flex align-items-center">
                <label class="me-2 mb-0">Status:</label>
                <select name="status" onchange="this.form.submit()" class="form-select form-select-sm w-auto">
                  <option value="admitted" <?= $status == 'admitted' ? 'selected' : '' ?>>Admitted</option>
                  <option value="discharged" <?= $status == 'discharged' ? 'selected' : '' ?>>Discharged</option>
                  <option value="all" <?= $status == 'all' ? 'selected' : '' ?>>All</option>
                </select>
              </form>
            </div>
            <div class="card-body">
              <?php if (empty($patients)) : ?>
                <div class="alert alert-info">No patient records found for selected status.</div>
              <?php else: ?>
              <div class="table-responsive">
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Client Name</th>
                      <th>OP/IP No</th>
                      <th>Ward</th>
                      <th>Date Admitted</th>
                      <th>Date Discharged</th>
                      <th>PDS</th>
                      <th>Date File Closed</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $i = 1; foreach ($patients as $patient): ?>
                      <tr>
                        <td><?= $i++; ?></td>
                        <td>
                          <a href="patient_view.php?id=<?= $patient['id']; ?>"
                             data-bs-toggle="tooltip"
                             data-bs-placement="top"
                             title="View File">
                            <?= htmlspecialchars($patient['client_name']); ?>
                          </a>
                        </td>
                        <td><?= htmlspecialchars($patient['op_ip_no']); ?></td>
                        <td><?= htmlspecialchars($patient['ward']); ?></td>
                        <td><?= htmlspecialchars($patient['date_admitted']); ?></td>
                        <td><?= $patient['date_removed_from_ward'] ?? '—'; ?></td>
                        <td>
                          <?php
                          if ($patient['date_removed_from_ward']) {
                              if ($patient['date_discharged']) {
                                  echo "<span class='text-muted'>Closed</span>";
                              } else {
                                  $removed = new DateTime($patient['date_removed_from_ward']);
                                  $today = new DateTime();
                                  $interval = $removed->diff($today);
                                  $days = $interval->days;

                                  if ($days >= 365) {
                                      $pds = floor($days / 365) . ' year(s)';
                                      $color = 'danger';
                                  } elseif ($days >= 90) {
                                      $pds = floor($days / 30) . ' month(s)';
                                      $color = 'warning';
                                  } elseif ($days >= 30) {
                                      $pds = floor($days / 7) . ' week(s)';
                                      $color = 'warning';
                                  } elseif ($days >= 7) {
                                      $pds = $days . ' day(s)';
                                      $color = 'info';
                                  } else {
                                      $pds = $days . ' day(s)';
                                      $color = 'success';
                                  }

                                  echo "<span class='badge bg-$color fw-bold' data-bs-toggle='tooltip' title='Post Discharge Stay'>$pds</span>";
                              }
                          } else {
                              echo "<span class='badge bg-secondary text-dark fw-bold' data-bs-toggle='tooltip' title='Patient has not been removed from the ward. File cannot be closed until removal.'>still in ward</span>";
                          }
                          ?>
                        </td>
                        <td><?= $patient['date_discharged'] ?? '—'; ?></td>
                        <td>
                          <?php if (!$patient['date_discharged']): ?>
                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#closeModal<?= $patient['id']; ?>">Close File</button>
                            <div class="modal fade" id="closeModal<?= $patient['id']; ?>" tabindex="-1" aria-hidden="true">
                              <div class="modal-dialog">
                                <form method="POST" class="modal-content">
                                  <input type="hidden" name="patient_id" value="<?= $patient['id']; ?>">
                                  <div class="modal-header">
                                    <h5 class="modal-title">Close File for <?= htmlspecialchars($patient['client_name']); ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <div class="modal-body">
                                    <label>Reason for closing:</label>
                                    <textarea name="reason_closed" class="form-control" required></textarea>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="submit" name="close_file" class="btn btn-danger">Confirm Close</button>
                                  </div>
                                </form>
                              </div>
                            </div>
                          <?php else: ?>
                            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#openModal<?= $patient['id']; ?>">Open File</button>
                            <div class="modal fade" id="openModal<?= $patient['id']; ?>" tabindex="-1" aria-hidden="true">
                              <div class="modal-dialog">
                                <form method="POST" class="modal-content">
                                  <input type="hidden" name="patient_id" value="<?= $patient['id']; ?>">
                                  <div class="modal-header">
                                    <h5 class="modal-title">Reopen File for <?= htmlspecialchars($patient['client_name']); ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <div class="modal-body">
                                    <label>Reason for reopening:</label>
                                    <textarea name="reason_opened" class="form-control" required></textarea>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="submit" name="open_file" class="btn btn-warning">Confirm Reopen</button>
                                  </div>
                                </form>
                              </div>
                            </div>
                          <?php endif; ?>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>

                <!-- PDS Color Legend -->
                <div class="mt-3">
                  <h6>PDS Color Legend:</h6>
                  <ul class="list-inline">
                    <li class="list-inline-item">
                      <span class="badge bg-success">0–6 days</span> Short Stay
                    </li>
                    <li class="list-inline-item">
                      <span class="badge bg-info">7–29 days</span> Moderate Stay
                    </li>
                    <li class="list-inline-item">
                      <span class="badge bg-warning">1–2+ months</span> Extended Stay
                    </li>
                    <li class="list-inline-item">
                      <span class="badge bg-danger">1+ year</span> Very Long Stay
                    </li>
                  </ul>
                </div>

              </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="layout-overlay layout-menu-toggle"></div>
<?php include 'components/script.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
      new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });
</script>

<?php if (isset($success)): ?>
  <script>
    Swal.fire({ icon: 'success', title: 'Success', text: '<?= $success; ?>' });
  </script>
<?php elseif (isset($err)): ?>
  <script>
    Swal.fire({ icon: 'error', title: 'Error', text: '<?= $err; ?>' });
  </script>
<?php endif; ?>
</body>
</html>
