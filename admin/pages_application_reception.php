<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$admin_id = $_SESSION['admin_id'];

/* ============================
   FETCH DEPARTMENTS WITH CAPACITY INFO
   ============================ */
$departments = [];
$dept_stmt = $mysqli->prepare("
    SELECT 
        dc.id AS capacity_id,
        d.id AS department_id,
        d.name,
        dc.capacity,
        dc.allow_over_admission,
        dc.over_admission_capacity,
        IFNULL(a.assigned_count, 0) AS assigned_count,
        (
            dc.capacity 
            + CASE WHEN dc.allow_over_admission = 1 THEN dc.over_admission_capacity ELSE 0 END
            - IFNULL(a.assigned_count, 0)
        ) AS remaining_capacity
    FROM department_capacity dc
    INNER JOIN departments d ON dc.department_id = d.id
    LEFT JOIN (
        SELECT department, COUNT(*) AS assigned_count
        FROM attachment_applications
        WHERE status = 'Accepted'
        GROUP BY department
    ) a ON a.department = d.id
    ORDER BY d.name ASC
");
$dept_stmt->execute();
$dept_result = $dept_stmt->get_result();
while ($dept = $dept_result->fetch_assoc()) {
    $departments[] = $dept;
}
$dept_stmt->close();

/* ============================
   HANDLE MANAGE APPLICATION ACTIONS
   ============================ */
if (isset($_POST['manage_application'])) {
    $application_id = intval($_POST['application_id']);
    $action = trim($_POST['action']);

    if ($action === 'accept') {
        $department_id = intval($_POST['department']);
        if (empty($department_id)) {
            $err = "Please assign a department when accepting an application.";
        } else {
            // Fetch department capacity & assigned count
            $stmt_check = $mysqli->prepare("
                SELECT 
                    d.name,
                    dc.capacity, 
                    dc.allow_over_admission, 
                    dc.over_admission_capacity,
                    IFNULL(a.assigned_count, 0) AS assigned_count
                FROM department_capacity dc
                INNER JOIN departments d ON dc.department_id = d.id
                LEFT JOIN (
                    SELECT department, COUNT(*) AS assigned_count
                    FROM attachment_applications
                    WHERE status = 'Accepted'
                    GROUP BY department
                ) a ON a.department = d.id
                WHERE dc.department_id = ?
            ");
            $stmt_check->bind_param('i', $department_id);
            $stmt_check->execute();
            $res = $stmt_check->get_result();

            if ($res->num_rows === 0) {
                $err = "Selected department does not exist.";
            } else {
                $dept = $res->fetch_assoc();
                $stmt_check->close();

                // Max allowed = normal + over-admission (if allowed)
                $max_capacity = $dept['capacity'];
                if ($dept['allow_over_admission']) {
                    $max_capacity += $dept['over_admission_capacity'];
                }

                // If assigned count already at or above limit, block
                if ($dept['assigned_count'] >= $max_capacity) {
                    $err = "Cannot assign: {$dept['name']} department has reached its maximum allowed capacity (including over-admission).";
                } else {
                    // Accept and assign
                    $stmt = $mysqli->prepare("
                        UPDATE attachment_applications 
                        SET status = 'Accepted', department = ? 
                        WHERE id = ?
                    ");
                    $stmt->bind_param('ii', $department_id, $application_id);
                    $stmt->execute();

                    if ($stmt->affected_rows > 0) {
                        $success = "Application accepted and assigned to {$dept['name']}.";
                    } else {
                        $err = "Failed to accept application or assign department.";
                    }
                    $stmt->close();
                }
            }
        }
    } elseif ($action === 'reject') {
        $rejection_reason = trim($_POST['rejection_reason']);
        if (empty($rejection_reason)) {
            $err = "Please provide a reason for rejection.";
        } else {
            $stmt = $mysqli->prepare("
                UPDATE attachment_applications 
                SET status = 'Rejected', rejection_reason = ? 
                WHERE id = ?
            ");
            $stmt->bind_param('si', $rejection_reason, $application_id);
            $stmt->execute();
            if ($stmt->affected_rows > 0) {
                $success = "Application rejected.";
            } else {
                $err = "Failed to reject application.";
            }
            $stmt->close();
        }
    } else {
        $err = "Invalid action selected.";
    }
}

/* ============================
   SEARCH & PAGINATION
   ============================ */
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$limit = 10;
$offset = ($page - 1) * $limit;

$search_sql = "";
$params = [];
$param_types = "";

if (!empty($search)) {
    $search_sql = " WHERE first_name LIKE ? OR surname LIKE ? OR program_name LIKE ? OR training_institution LIKE ?";
    $like_search = '%' . $search . '%';
    $params = [$like_search, $like_search, $like_search, $like_search];
    $param_types = "ssss";
}

// Get total results count
$count_sql = "SELECT COUNT(*) FROM attachment_applications" . $search_sql;
$stmt_count = $mysqli->prepare($count_sql);
if (!empty($search)) {
    $stmt_count->bind_param($param_types, ...$params);
}
$stmt_count->execute();
$stmt_count->bind_result($total_results);
$stmt_count->fetch();
$stmt_count->close();

$total_pages = ceil($total_results / $limit);

// Fetch applications with pagination
$sql = "SELECT id, first_name, surname, program_name, level_of_study, training_institution, gender, status, department 
        FROM attachment_applications" . $search_sql . " 
        ORDER BY created_at DESC 
        LIMIT " . intval($limit) . " OFFSET " . intval($offset);

$stmt = $mysqli->prepare($sql);
if (!empty($search)) {
    $stmt->bind_param($param_types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$applications = [];
while ($row = $result->fetch_assoc()) {
    $applications[] = $row;
}
$stmt->close();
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
            <div class="card-header">
              <h5 class="mb-0">Manage Attachment Applications (Reception)</h5>
            </div>
            <div class="card-body">

              <!-- SEARCH FORM -->
              <form method="GET" class="mb-3">
                <div class="input-group" style="max-width: 300px;">
                  <input type="text" name="search" value="<?= htmlspecialchars($search); ?>" class="form-control form-control-sm" placeholder="Search applications...">
                  <button class="btn btn-outline-primary btn-sm" type="submit">Search</button>
                </div>
              </form>

              <!-- PAGINATION -->
              <?php if ($total_pages > 1): ?>
                <nav>
                  <ul class="pagination">
                    <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                      <li class="page-item <?= ($p === $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $p ?>"><?= $p ?></a>
                      </li>
                    <?php endfor; ?>
                  </ul>
                </nav>
              <?php endif; ?>

              <?php if (empty($applications)) : ?>
                <div class="alert alert-info">No application records found.</div>
              <?php else: ?>
              <div class="table-responsive">
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>First Name</th>
                      <th>Surname</th>
                      <th>Program Name</th>
                      <th>Level of Study</th>
                      <th>Training Institution</th>
                      <th>Gender</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $i = $offset + 1; foreach ($applications as $app): ?>
                      <tr>
                        <td><?= $i++; ?></td>

                        <td>
                          <a href="#" class="text-primary" data-bs-toggle="modal" data-bs-target="#viewAppModal<?= $app['id']; ?>">
                            <?= htmlspecialchars($app['first_name']); ?>
                          </a>

                          <!-- View Application Details Modal -->
                          <div class="modal fade" id="viewAppModal<?= $app['id']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title">Application Details - <?= htmlspecialchars($app['first_name'] . ' ' . $app['surname']); ?></h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                  <?php
                                  // Fetch full details for this application
                                  $stmt = $mysqli->prepare("SELECT * FROM attachment_applications WHERE id = ?");
                                  $stmt->bind_param('i', $app['id']);
                                  $stmt->execute();
                                  $result = $stmt->get_result();
                                  $details = $result->fetch_assoc();
                                  $stmt->close();

                                  if ($details):
                                  ?>
                                  <table class="table table-bordered table-striped">
                                    <tbody>
                                      <?php foreach ($details as $key => $value): ?>
                                        <?php if (in_array($key, ['id', 'department', 'rejection_reason'])) continue; ?>
                                        <tr>
                                          <th><?= ucwords(str_replace('_', ' ', $key)); ?></th>
                                          <td>
                                            <?php 
                                              if (in_array($key, ['id_card_path','passport_photo_path','institution_letter_path','hep_b_card_path']) && !empty($value)) {
                                                $fileUrl = '/client/uploads/attachments/' . basename($value);
                                                echo "<a href='" . htmlspecialchars($fileUrl) . "' target='_blank'>View Document</a>";
                                              } else {
                                                echo nl2br(htmlspecialchars($value));
                                              }
                                            ?>
                                          </td>
                                        </tr>
                                      <?php endforeach; ?>
                                    </tbody>
                                  </table>
                                  <?php else: ?>
                                    <p class="text-danger">Details not found.</p>
                                  <?php endif; ?>
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>

                        <td><?= htmlspecialchars($app['surname']); ?></td>
                        <td><?= htmlspecialchars($app['program_name']); ?></td>
                        <td><?= htmlspecialchars($app['level_of_study']); ?></td>
                        <td><?= htmlspecialchars($app['training_institution']); ?></td>
                        <td><?= htmlspecialchars($app['gender']); ?></td>
                        <td><?= htmlspecialchars($app['status']); ?></td>
                        <td>
                          <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#manageAppModal<?= $app['id']; ?>">
                            Manage Application
                          </button>

                          <!-- Manage Application Modal -->
<div class="modal fade" id="manageAppModal<?= $app['id']; ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content" id="manageAppForm<?= $app['id']; ?>">
      <input type="hidden" name="application_id" value="<?= $app['id']; ?>">
      <div class="modal-header">
        <h5 class="modal-title">Manage Application for <?= htmlspecialchars($app['first_name'] . ' ' . $app['surname']); ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <!-- ACTION SELECT -->
        <div class="mb-3">
          <label class="form-label">Action</label>
          <select name="action" class="form-select" onchange="toggleFields<?= $app['id']; ?>(this.value)">
            <option value="">Select Action</option>
            <option value="accept">Accept</option>
            <option value="reject">Reject</option>
          </select>
        </div>

        <!-- DEPARTMENT SELECT (Hidden until "Accept") -->
        <div class="mb-3" id="departmentField<?= $app['id']; ?>" style="display:none;">
          <label class="form-label">Select Department</label>
          <select name="department" class="form-select">
            <option value="">Select Department</option>
            <?php foreach ($departments as $dept): 
              $max_capacity = $dept['capacity'];
              if ($dept['allow_over_admission']) {
                  $max_capacity += $dept['over_admission_capacity'];
              }
              $is_full = $dept['remaining_capacity'] <= 0 ? 'disabled' : '';
            ?>
              <option value="<?= $dept['department_id']; ?>" <?= $is_full; ?>>
                <?= htmlspecialchars($dept['name']); ?> 
                (Remaining: <?= max($dept['remaining_capacity'],0); ?>)
                <?php if ($dept['allow_over_admission']): ?>
                  - Over Admission Allowed
                <?php endif; ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- REJECTION REASON (Hidden until "Reject") -->
        <div class="mb-3" id="rejectionField<?= $app['id']; ?>" style="display:none;">
          <label class="form-label">Rejection Reason</label>
          <textarea name="rejection_reason" class="form-control"></textarea>
        </div>

      </div>
      <div class="modal-footer">
        <button type="submit" name="manage_application" class="btn btn-success">Save</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </form>
  </div>
</div>

<script>
function toggleFields<?= $app['id']; ?>(value) {
  document.getElementById('departmentField<?= $app['id']; ?>').style.display = (value === 'accept') ? 'block' : 'none';
  document.getElementById('rejectionField<?= $app['id']; ?>').style.display = (value === 'reject') ? 'block' : 'none';
}
</script>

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
<div class="layout-overlay layout-menu-toggle"></div>
<?php include 'components/script.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  // Toggle department / rejection reason inputs based on action select
  function toggleActionFields(id) {
    const form = document.getElementById('manageAppForm' + id);
    const action = form.querySelector('select[name="action"]').value;
    const deptField = document.getElementById('departmentField' + id);
    const rejField = document.getElementById('rejectionReasonField' + id);
    const deptInput = deptField.querySelector('input');
    const rejInput = rejField.querySelector('textarea');

    if (action === 'accept') {
      deptField.style.display = 'block';
      rejField.style.display = 'none';
      deptInput.required = true;
      rejInput.required = false;
    } else if (action === 'reject') {
      deptField.style.display = 'none';
      rejField.style.display = 'block';
      deptInput.required = false;
      rejInput.required = true;
    } else {
      deptField.style.display = 'none';
      rejField.style.display = 'none';
      deptInput.required = false;
      rejInput.required = false;
    }
  }

  // Initialize Bootstrap tooltips if any
  document.addEventListener('DOMContentLoaded', function () {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl)
    });
  });
</script>




<?php if(isset($err)): ?>
<script>
  Swal.fire({
    icon: 'error',
    title: 'Error',
    text: <?= json_encode($err); ?>,
  });
</script>
<?php endif; ?>

<?php if(isset($success)): ?>
<script>
  Swal.fire({
    icon: 'success',
    title: 'Success',
    text: <?= json_encode($success); ?>,
  });
</script>
<?php endif; ?>

</body>
</html>
