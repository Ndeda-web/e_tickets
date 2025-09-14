<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Nairobi');
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

// Fetch wards
$wards_result = $mysqli->query("SELECT id, name FROM departments ORDER BY name ASC");
$wards = [];
while ($row = $wards_result->fetch_assoc()) {
    $wards[] = $row;
}

if (isset($_POST['submit_form'])) {
    $patient_name = $_POST['patient_name'] ?? '';
    $ip_no = $_POST['ip_no'] ?? '';
    $doa = $_POST['doa'] ?? '';
    $sha_notified_date = $_POST['sha_notified_date'] ?? '';
    $amount_sha = floatval($_POST['amount_sha'] ?? 0);
    $amount_cash = floatval($_POST['amount_cash'] ?? 0);
    $sha_member_no = $_POST['sha_member_no'] ?? '';
    $cash_payment_method = $_POST['cash_payment_method'] ?? '';
    $mpesa_ref_code = $_POST['mpesa_ref_code'] ?? '';
    $cheque_number = $_POST['cheque_number'] ?? '';
    $bank_name = $_POST['bank_name'] ?? '';
    $ward_id = intval($_POST['ward_id'] ?? 0);
    $date_of_discharge = $_POST['date_of_discharge'] ?? null;

    $cheque_file_path = null;
    $total_bill = $amount_sha + $amount_cash;
    $days_without_sha = 0;

    if ($doa && $sha_notified_date) {
        $start = new DateTime($doa);
        $end = new DateTime($sha_notified_date);
        $days_without_sha = $start->diff($end)->days;
    }

    $reported_by = $_SESSION['name'] ?? '';
    $created_by = $_SESSION['name'] ?? 'Unknown';

    if ($cash_payment_method === 'Cheque' && isset($_FILES['cheque_file']) && $_FILES['cheque_file']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/cheques/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $ext = pathinfo($_FILES['cheque_file']['name'], PATHINFO_EXTENSION);
        $filename = uniqid('cheque_', true) . '.' . $ext;
        $target_path = $upload_dir . $filename;
        if (move_uploaded_file($_FILES['cheque_file']['tmp_name'], $target_path)) {
            $cheque_file_path = $target_path;
        } else {
            $err = "Cheque upload failed.";
        }
    }

    $check_stmt = $mysqli->prepare("SELECT id FROM sha_late_notifications WHERE ip_no = ?");
    $check_stmt->bind_param("s", $ip_no);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        $err = "Submission failed: Duplicate IP/OP Number.";
        $check_stmt->close();
    } else {
        $check_stmt->close();

        $stmt = $mysqli->prepare("INSERT INTO sha_late_notifications (
            patient_name, ip_no, doa, sha_notified_date, amount_sha, amount_cash, total_bill,
            days_without_sha, sha_member_no, cash_payment_method, mpesa_ref_code,
            cheque_number, bank_name, cheque_file, reported_by, created_by,
            ward_id, date_of_discharge
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param('ssssdddissssssssis',
            $patient_name,
            $ip_no,
            $doa,
            $sha_notified_date,
            $amount_sha,
            $amount_cash,
            $total_bill,
            $days_without_sha,
            $sha_member_no,
            $cash_payment_method,
            $mpesa_ref_code,
            $cheque_number,
            $bank_name,
            $cheque_file_path,
            $reported_by,
            $created_by,
            $ward_id,
            $date_of_discharge
        );

        if ($stmt->execute()) {
            $success = "SHA Late Notification submitted successfully.";
        } else {
            $err = "Submission failed: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!doctype html>
<html lang="en">
<?php include 'components/head.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
          <div class="card mb-4">
            <div class="card-header"><h5>SHA Late Notification</h5></div>
            <div class="card-body">

              <?php if (isset($success) || isset($err)): ?>
                <script>
                  Swal.fire({
                    icon: "<?php echo isset($success) ? 'success' : 'error'; ?>",
                    title: "<?php echo isset($success) ? 'Success' : 'Error'; ?>",
                    text: "<?php echo isset($success) ? $success : $err; ?>",
                  });
                </script>
              <?php endif; ?>

              <form method="post" id="shaForm" enctype="multipart/form-data">
                <div class="row g-3">
                  <div class="col-md-4">
                    <label>Patient Name</label>
                    <input type="text" name="patient_name" class="form-control" required>
                  </div>

                  <div class="col-md-4">
                    <label>Patient IP/OP Number</label>
                    <input type="text" name="ip_no" class="form-control" required>
                  </div>

                  <div class="col-md-4">
                    <label>Ward</label>
                    <select name="ward_id" class="form-select" required>
                      <option value="">-- Select Ward --</option>
                      <?php foreach ($wards as $ward): ?>
                        <option value="<?= htmlspecialchars($ward['id']) ?>">
                          <?= htmlspecialchars($ward['name']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <div class="col-md-4">
                    <label>SHA Member Number</label>
                    <input type="text" name="sha_member_no" class="form-control" required>
                  </div>

                  <div class="col-md-4">
                    <label>Date of Admission</label>
                    <input type="date" name="doa" class="form-control" required>
                  </div>

                  <div class="col-md-4">
                    <label>Date SHA Notified</label>
                    <input type="date" name="sha_notified_date" class="form-control" required>
                  </div>

                  <div class="col-md-4">
                    <label>Days Before SHA Notification</label>
                    <input type="number" name="days_without_sha" class="form-control" readonly>
                  </div>

                  <div class="col-md-4">
                    <label>Date of Discharge</label>
                    <input type="date" name="date_of_discharge" class="form-control">
                  </div>

                  <div class="col-md-4">
                    <label>Amount Paid by SHA (KES)</label>
                    <input type="number" name="amount_sha" class="form-control" step="0.01" required>
                  </div>

                  <div class="col-md-4">
                    <label>Amount Paid by Cash (KES)</label>
                    <input type="number" name="amount_cash" class="form-control" step="0.01" required>
                  </div>

                  <div class="col-md-4">
                    <label>Means of Cash Payment</label>
                    <select name="cash_payment_method" id="cash_payment_method" class="form-select" required>
                      <option value="">-- Select Payment Method --</option>
                      <option value="Mpesa">Mpesa</option>
                      <option value="Cheque">Cheque</option>
                    </select>
                  </div>

                  <div class="col-md-4 d-none" id="mpesa_ref_div">
                    <label>Mpesa Reference Code</label>
                    <input type="text" name="mpesa_ref_code" id="mpesa_ref_code" class="form-control text-uppercase" maxlength="10">
                  </div>

                  <div class="col-md-4 d-none" id="cheque_number_div">
                    <label>Cheque Number</label>
                    <input type="text" name="cheque_number" id="cheque_number" class="form-control">
                  </div>

                  <div class="col-md-4 d-none" id="bank_field">
                    <label>Bank Name</label>
                    <select name="bank_name" id="bank_name" class="form-select">
                      <option value="">-- Select Bank --</option>
                      <!-- Add your banks here -->
                    </select>
                  </div>

                  <div class="col-md-4 d-none" id="cheque_upload_div">
                    <label>Upload Cheque (PDF/JPG/PNG)</label>
                    <input type="file" name="cheque_file" id="cheque_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                  </div>

                  <div class="col-md-4">
                    <label>Total Bill (KES)</label>
                    <input type="number" name="total_bill" class="form-control" readonly>
                  </div>

                  <div class="col-md-4">
                    <label>Reported By</label>
                    <input type="text" name="reported_by" class="form-control" value="<?= $_SESSION['name'] ?? ''; ?>" readonly>
                  </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                  <button type="submit" name="submit_form" class="btn btn-success btn-lg px-4 shadow-sm">
                    <i class="bx bx-check-circle me-2"></i> Submit Notification
                  </button>
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  function updateCalculations() {
    const amountSha = parseFloat(document.querySelector('input[name="amount_sha"]').value) || 0;
    const amountCash = parseFloat(document.querySelector('input[name="amount_cash"]').value) || 0;
    document.querySelector('input[name="total_bill"]').value = (amountSha + amountCash).toFixed(2);

    const doa = new Date(document.querySelector('input[name="doa"]').value);
    const shaDate = new Date(document.querySelector('input[name="sha_notified_date"]').value);
    if (!isNaN(doa) && !isNaN(shaDate)) {
      const diff = Math.floor((shaDate - doa) / (1000 * 60 * 60 * 24));
      document.querySelector('input[name="days_without_sha"]').value = diff >= 0 ? diff : 0;
    }
  }

  document.querySelector('input[name="amount_sha"]').addEventListener('input', updateCalculations);
  document.querySelector('input[name="amount_cash"]').addEventListener('input', updateCalculations);
  document.querySelector('input[name="doa"]').addEventListener('change', updateCalculations);
  document.querySelector('input[name="sha_notified_date"]').addEventListener('change', function () {
    updateCalculations();
    const doa = document.querySelector('input[name="doa"]').value;
    if (doa && new Date(this.value) < new Date(doa)) {
      Swal.fire({
        icon: 'error',
        title: 'Invalid Notification Date',
        text: 'SHA notification date cannot be before admission date.',
      });
      this.value = '';
      document.querySelector('input[name="days_without_sha"]').value = '';
    }
  });

  document.querySelector('input[name="date_of_discharge"]').addEventListener('change', function () {
    const dischargeDate = new Date(this.value);
    const doa = new Date(document.querySelector('input[name="doa"]').value);
    const shaDate = new Date(document.querySelector('input[name="sha_notified_date"]').value);

    if ((doa && dischargeDate < doa) || (shaDate && dischargeDate < shaDate)) {
      Swal.fire({
        icon: 'error',
        title: 'Invalid Discharge Date',
        text: 'Date of Discharge cannot be earlier than Date of Admission or SHA Notified Date.',
      });
      this.value = '';
    }
  });

  document.getElementById('cash_payment_method').addEventListener('change', function () {
    const method = this.value;
    document.getElementById('mpesa_ref_div').classList.toggle('d-none', method !== 'Mpesa');
    document.getElementById('cheque_number_div').classList.toggle('d-none', method !== 'Cheque');
    document.getElementById('bank_field').classList.toggle('d-none', method !== 'Cheque');
    document.getElementById('cheque_upload_div').classList.toggle('d-none', method !== 'Cheque');

    document.getElementById('mpesa_ref_code').required = method === 'Mpesa';
    document.getElementById('cheque_number').required = method === 'Cheque';
    document.getElementById('bank_name').required = method === 'Cheque';
    document.getElementById('cheque_file').required = method === 'Cheque';
  });

  document.getElementById('mpesa_ref_code').addEventListener('input', function () {
    this.value = this.value.toUpperCase();
  });

  document.getElementById('shaForm').addEventListener('submit', function (e) {
    const paymentMethod = document.getElementById('cash_payment_method').value;
    const mpesaRef = document.getElementById('mpesa_ref_code').value.trim();
    if (paymentMethod === 'Mpesa') {
      const refRegex = /^[A-Z0-9]{10}$/;
      if (!refRegex.test(mpesaRef)) {
        e.preventDefault();
        Swal.fire({
          icon: 'error',
          title: 'Invalid Mpesa Reference Code',
          text: 'Mpesa code must be exactly 10 characters, letters and numbers only.',
        });
      }
    }
  });
</script>

<?php include 'components/script.php'; ?>
</body>
</html>
