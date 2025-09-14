<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$client_id = $_SESSION['client_id'];

$report_data = [];

if (isset($_POST['submit_report'])) {
    $client_name = $_POST['client_name'];
    $acc_type = $_POST['acc_type'];
    $report_date = $_POST['report_date'];

    $categories = ['casualty', 'maternity', 'obama', 'rta', 'prime_care', 'physical_assault', 'sexual_assault'];
    $admissions = [];
    $referrals = [];

    foreach ($categories as $cat) {
        $admissions[$cat] = $_POST[$cat . '_admission'] ?? 0;
        $referrals[$cat] = $_POST[$cat . '_referral'] ?? 0;
    }

    $query = "INSERT INTO admission_report 
        (client_name, acc_type, report_date,
        casualty_admission, casualty_referral,
        maternity_admission, maternity_referral,
        obama_admission, obama_referral,
        rta_admission, rta_referral,
        prime_care_admission, prime_care_referral,
        physical_assault_admission, physical_assault_referral,
        sexual_assault_admission, sexual_assault_referral)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $mysqli->prepare($query);
    $stmt->bind_param(
        "sssiiiiiiiiiiiiii",
        $client_name, $acc_type, $report_date,
        $admissions['casualty'], $referrals['casualty'],
        $admissions['maternity'], $referrals['maternity'],
        $admissions['obama'], $referrals['obama'],
        $admissions['rta'], $referrals['rta'],
        $admissions['prime_care'], $referrals['prime_care'],
        $admissions['physical_assault'], $referrals['physical_assault'],
        $admissions['sexual_assault'], $referrals['sexual_assault']
    );

    if ($stmt->execute()) {
        $success = "Report submitted successfully.";
        $report_data = $_POST; // Store submitted data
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
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
            <?php include 'components/app_brand.php'; ?>
            <div class="menu-inner-shadow"></div>
            <?php include 'components/side_bar.php'; ?>
        </aside>

        <div class="layout-page">
            <?php include 'components/nav_bar.php'; ?>

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="row">
                        <div class="col-xl">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Daily Admission Report</h5>
                                </div>
                                <div class="card-body">

                                    <?php if (isset($success) || isset($err)): ?>
                                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                        <script>
                                            document.addEventListener("DOMContentLoaded", function () {
                                                Swal.fire({
                                                    icon: '<?php echo isset($success) ? "success" : "error"; ?>',
                                                    title: '<?php echo isset($success) ? "Success" : "Error"; ?>',
                                                    text: '<?php echo isset($success) ? $success : $err; ?>',
                                                    confirmButtonText: 'OK'
                                                });
                                            });
                                        </script>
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
                                                       value="<?php echo $report_data['report_date'] ?? date('Y-m-d'); ?>" required>
                                            </div>
                                        </div>

                                        <div class="table-responsive mt-4">
                                            <table class="table table-bordered" id="reportTable">
                                                <thead class="bg-light text-center">
                                                <tr>
                                                    <th>Category</th>
                                                    <th>Admission</th>
                                                    <th>Referral</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                                                $categories = [
                                                    'casualty' => 'Casualty',
                                                    'maternity' => 'Maternity',
                                                    'obama' => 'Obama',
                                                    'rta' => 'RTA NO',
                                                    'prime_care' => 'Prime Care',
                                                    'physical_assault' => 'Physical Assault',
                                                    'sexual_assault' => 'Sexual Assault'
                                                ];
                                                foreach ($categories as $key => $label) {
                                                    $adm = $report_data["{$key}_admission"] ?? '';
                                                    $ref = $report_data["{$key}_referral"] ?? '';
                                                    echo "<tr>
                                                            <td>$label</td>
                                                            <td><input type='number' name='{$key}_admission' class='form-control admission' min='0' value='{$adm}' required></td>
                                                            <td><input type='number' name='{$key}_referral' class='form-control referral' min='0' value='{$ref}' required></td>
                                                        </tr>";
                                                }
                                                ?>
                                                <tr class="bg-light fw-bold">
                                                    <td>Total</td>
                                                    <td><input type="number" id="total_admission" class="form-control" readonly></td>
                                                    <td><input type="number" id="total_referral" class="form-control" readonly></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="d-flex gap-2 mt-3">
                                            <button type="button" id="confirmSubmit" class="btn btn-primary" style="max-width: 200px;">Submit Report</button>
                                            <button type="button" id="editButton" class="btn btn-warning" style="max-width: 150px;" disabled>Edit</button>
                                        </div>
                                        <input type="submit" name="submit_report" id="realSubmit" style="position:absolute; left:-9999px;">
                                    </form>

                                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                    <script>
                                        function calculateTotals() {
                                            let totalAdmission = 0;
                                            let totalReferral = 0;

                                            document.querySelectorAll('.admission').forEach(input => {
                                                totalAdmission += parseInt(input.value) || 0;
                                            });

                                            document.querySelectorAll('.referral').forEach(input => {
                                                totalReferral += parseInt(input.value) || 0;
                                            });

                                            document.getElementById('total_admission').value = totalAdmission;
                                            document.getElementById('total_referral').value = totalReferral;
                                        }

                                        function toggleInputs(disabled) {
                                            document.querySelectorAll('.admission, .referral, input[name="report_date"]').forEach(input => {
                                                input.disabled = disabled;
                                            });
                                        }

                                        document.querySelectorAll('.admission, .referral').forEach(input => {
                                            input.addEventListener('input', calculateTotals);
                                        });

                                        calculateTotals();

                                        document.getElementById("confirmSubmit").addEventListener("click", function () {
                                            const totalAdmission = document.getElementById("total_admission").value || 0;
                                            const totalReferral = document.getElementById("total_referral").value || 0;

                                            Swal.fire({
                                                title: "Submit Report?",
                                                html: `Total Admissions: <b>${totalAdmission}</b><br>Total Referrals: <b>${totalReferral}</b>`,
                                                icon: "question",
                                                showCancelButton: true,
                                                confirmButtonText: "Yes, submit",
                                                cancelButtonText: "Cancel"
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    document.getElementById("editButton").disabled = false;
                                                    localStorage.setItem("editModeStart", Date.now());

                                                    setTimeout(() => {
                                                        document.getElementById("editButton").disabled = true;
                                                        toggleInputs(true);
                                                        localStorage.removeItem("editModeStart");
                                                    }, 60000);

                                                    document.getElementById("realSubmit").click();
                                                }
                                            });
                                        });

                                        document.getElementById("editButton").addEventListener("click", function () {
                                            toggleInputs(false);
                                        });

                                        window.addEventListener("DOMContentLoaded", function () {
                                            const started = localStorage.getItem("editModeStart");
                                            const hasReportData = <?php echo !empty($report_data) ? 'true' : 'false'; ?>;

                                            if (hasReportData) {
                                                toggleInputs(true);

                                                if (started) {
                                                    const elapsed = Date.now() - parseInt(started);
                                                    if (elapsed < 60000) {
                                                        document.getElementById("editButton").disabled = false;
                                                        toggleInputs(false);

                                                        setTimeout(() => {
                                                            document.getElementById("editButton").disabled = true;
                                                            toggleInputs(true);
                                                            localStorage.removeItem("editModeStart");
                                                        }, 60000 - elapsed);
                                                    } else {
                                                        document.getElementById("editButton").disabled = true;
                                                        toggleInputs(true);
                                                        localStorage.removeItem("editModeStart");
                                                    }
                                                }
                                            } else {
                                                toggleInputs(false);
                                            }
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
