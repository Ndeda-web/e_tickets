<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Set the correct timezone before using date()
date_default_timezone_set('Africa/Nairobi');

include('conf/config.php');
include('conf/checklogin.php');
check_login();
$client_id = $_SESSION['client_id'];

if (isset($_POST['submit_report'])) {
    $client_name = $_POST['client_name'];
    $acc_type = $_POST['acc_type'];
    $report_date = $_POST['report_date'];
    $adults = $_POST['adults'];
    $children = $_POST['children'];
    $mothers = $_POST['mothers'];
    $babies = $_POST['babies'];
    $total = $_POST['total'];

    // Fetch nurse ward from ib_clients
    $ward = '';
    $ward_stmt = $mysqli->prepare("SELECT ward FROM ib_clients WHERE client_id = ?");
    $ward_stmt->bind_param('i', $client_id);
    $ward_stmt->execute();
    $ward_stmt->bind_result($ward);
    $ward_stmt->fetch();
    $ward_stmt->close();

    $query = "INSERT INTO patient_reports (client_name, acc_type, report_date, adults, children, mothers, babies, total)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("sssiiiii", $client_name, $acc_type, $report_date, $adults, $children, $mothers, $babies, $total);

    if ($stmt->execute()) {
        $success = "Report submitted successfully.";
        $last_insert_id = $mysqli->insert_id; // Save ID for edit

        // Determine time of day greeting
        $hour = (int)date('H');
        if ($hour >= 5 && $hour < 12) {
            $greeting = "Good morning";
        } elseif ($hour >= 12 && $hour < 17) {
            $greeting = "Good afternoon";
        } else {
            $greeting = "Good evening";
        }

        // Default mobile number
        $nurse_mobile = '254798045521'; // default mobile number with country code

        // Compose SMS message
        $message = "$greeting Director Nursing,\nThese are the data for the daily patient report submitted on $report_date.\nAdults: $adults, Children: $children, Mothers: $mothers, Babies: $babies, Total Patients: $total.\nReport submitted by Nurse $client_name (Ward: $ward).\nYou can now login in your panel and see other reports.";

        $url = "https://quicksms.advantasms.com/api/services/sendsms/";
        $data = [
            "apikey"    => "90079b9c5a8abfaea85864d5ca8bd9cb",
            "partnerID" => "9876",
            "mobile"    => $nurse_mobile,
            "message"   => $message,
            "shortcode" => "JOOTRH"
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        $response = curl_exec($ch);
        curl_close($ch);

    } else {
        $err = "Failed to submit report.";
    }
}
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr"
      data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template-free">

<?php include 'components/head.php'; ?>

<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">

        <!-- Sidebar -->
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
            <?php include 'components/app_brand.php'; ?>
            <div class="menu-inner-shadow"></div>
            <?php include 'components/side_bar.php'; ?>
        </aside>

        <!-- Main page -->
        <div class="layout-page">
            <?php include 'components/nav_bar.php'; ?>

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="row">
                        <div class="col-xl">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Daily Patient Report</h5>
                                </div>
                                <div class="card-body">

                                    <?php if (isset($success) || isset($err)): ?>
                                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                        <script>
                                            document.addEventListener("DOMContentLoaded", function () {
                                                Swal.fire({
                                                    icon: "<?php echo isset($success) ? 'success' : 'error'; ?>",
                                                    title: "<?php echo isset($success) ? 'Success' : 'Error'; ?>",
                                                    text: "<?php echo isset($success) ? $success : $err; ?>",
                                                    confirmButtonColor: '#3085d6',
                                                    confirmButtonText: 'OK'
                                                });

                                                <?php if (isset($success)): ?>
                                                setTimeout(() => {
                                                    const el = document.getElementById('submittedData');
                                                    if (el) el.style.display = 'none';
                                                }, 60000);
                                                <?php endif; ?>
                                            });
                                        </script>
                                    <?php endif; ?>

                                    <?php if (isset($success)): ?>
                                        <div id="submittedData" class="alert alert-success mt-3">
                                            <h6 class="text-success">📋 Submitted Report Summary</h6>
                                            <ul class="mb-2">
                                                <li><strong>Date:</strong> <?= htmlspecialchars($report_date); ?></li>
                                                <li><strong>Adults:</strong> <?= (int)$adults; ?></li>
                                                <li><strong>Children:</strong> <?= (int)$children; ?></li>
                                                <li><strong>Mothers:</strong> <?= (int)$mothers; ?></li>
                                                <li><strong>Babies:</strong> <?= (int)$babies; ?></li>
                                                <li><strong>Total:</strong> <?= (int)$total; ?></li>
                                            </ul>
                                            <a href="edit_report.php?report_id=<?= $last_insert_id ?>" class="btn btn-warning btn-sm">
                                                ✏️ Edit Report
                                            </a>
                                            <p class="text-muted mt-2 mb-0"><small>This section will disappear in 1 minute.</small></p>
                                        </div>
                                    <?php endif; ?>

                                    <?php
                                    $account_id = $_GET['account_id'];
                                    $ret = "SELECT * FROM ib_bankaccounts WHERE account_id = ?";
                                    $stmt = $mysqli->prepare($ret);
                                    $stmt->bind_param('i', $account_id);
                                    $stmt->execute();
                                    $res = $stmt->get_result();
                                    while ($row = $res->fetch_object()) {
                                    ?>

                                    <form method="post" id="reportForm">
                                        <div class="row g-4">
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" readonly name="client_name"
                                                           value="<?= $row->client_name ?>" class="form-control" required>
                                                    <label>Nurse Name</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" readonly name="acc_type"
                                                           value="<?= $row->acc_type ?>" class="form-control" required>
                                                    <label>Account Type</label>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <label class="form-label">Date</label>
                                                <input type="date" name="report_date" class="form-control"
                                                       value="<?php echo date('Y-m-d'); ?>" required>
                                            </div>
                                        </div>

                                        <div class="table-responsive mt-4">
                                            <table class="table table-bordered">
                                                <thead>
                                                <tr class="bg-light">
                                                    <th colspan="2" class="text-center">TYPE OF PATIENT NO</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr>
                                                    <th>Adults</th>
                                                    <td><input type="number" name="adults" min="0" class="form-control" required></td>
                                                </tr>
                                                <tr>
                                                    <th>Children</th>
                                                    <td><input type="number" name="children" min="0" class="form-control" required></td>
                                                </tr>
                                                <tr>
                                                    <th>Mothers</th>
                                                    <td><input type="number" name="mothers" min="0" class="form-control" required></td>
                                                </tr>
                                                <tr>
                                                    <th>Babies</th>
                                                    <td><input type="number" name="babies" min="0" class="form-control" required></td>
                                                </tr>
                                                <tr>
                                                    <th>Total</th>
                                                    <td><input type="number" name="total" readonly
                                                               class="form-control bg-light text-dark fw-bold"></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <button type="button" class="btn btn-primary mt-2" id="confirmBtn">Submit Report</button>
                                        <input type="submit" name="submit_report" id="realSubmit" style="display: none;">
                                    </form>

                                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                    <script>
                                        const calcTotal = () => {
                                            const getVal = name => parseInt(document.querySelector(`[name="${name}"]`).value) || 0;
                                            const total = getVal('adults') + getVal('children') + getVal('mothers') + getVal('babies');
                                            document.querySelector('[name="total"]').value = total;
                                        };

                                        ['adults', 'children', 'mothers', 'babies'].forEach(name => {
                                            document.querySelector(`[name="${name}"]`).addEventListener('input', calcTotal);
                                        });

                                        document.getElementById('confirmBtn').addEventListener('click', function () {
                                            const total = document.querySelector('[name="total"]').value || 0;
                                            Swal.fire({
                                                title: 'Submit Report?',
                                                text: `Total Patients: ${total}`,
                                                icon: 'question',
                                                showCancelButton: true,
                                                confirmButtonText: 'Yes, submit',
                                                cancelButtonText: 'Cancel'
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    document.getElementById('realSubmit').click();
                                                }
                                            });
                                        });
                                    </script>

                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content-backdrop fade"></div>
            </div>
        </div>

        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
</div>

<?php include 'components/script.php'; ?>
</body>
</html>
