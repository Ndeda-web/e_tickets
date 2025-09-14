<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

if (!isset($_GET['report_id']) || !is_numeric($_GET['report_id'])) {
    die('Invalid Report ID.');
}

$report_id = (int) $_GET['report_id'];

// Fetch existing report
$query = "SELECT * FROM patient_reports WHERE id = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("i", $report_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die('Report not found.');
}
$report = $result->fetch_assoc();

// Handle update submission
if (isset($_POST['update_report'])) {
    $report_date = $_POST['report_date'];
    $adults = $_POST['adults'];
    $children = $_POST['children'];
    $mothers = $_POST['mothers'];
    $babies = $_POST['babies'];
    $total = $_POST['total'];

    $query = "UPDATE patient_reports 
              SET report_date = ?, adults = ?, children = ?, mothers = ?, babies = ?, total = ? 
              WHERE id = ?";

    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("siiiiii", $report_date, $adults, $children, $mothers, $babies, $total, $report_id);

    if ($stmt->execute()) {
        $success = "Report updated successfully.";
    } else {
        $err = "Failed to update report.";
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
                                    <h5 class="mb-0">✏️ Edit Patient Report</h5>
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
                                            });
                                        </script>
                                    <?php endif; ?>

                                    <form method="post">
                                        <div class="row g-4">
                                            <div class="col-md-12">
                                                <label class="form-label">Report Date</label>
                                                <input type="date" name="report_date" class="form-control"
                                                       value="<?= htmlspecialchars($report['report_date']) ?>" required>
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
                                                    <td><input type="number" name="adults" min="0"
                                                               value="<?= (int)$report['adults'] ?>"
                                                               class="form-control" required></td>
                                                </tr>
                                                <tr>
                                                    <th>Children</th>
                                                    <td><input type="number" name="children" min="0"
                                                               value="<?= (int)$report['children'] ?>"
                                                               class="form-control" required></td>
                                                </tr>
                                                <tr>
                                                    <th>Mothers</th>
                                                    <td><input type="number" name="mothers" min="0"
                                                               value="<?= (int)$report['mothers'] ?>"
                                                               class="form-control" required></td>
                                                </tr>
                                                <tr>
                                                    <th>Babies</th>
                                                    <td><input type="number" name="babies" min="0"
                                                               value="<?= (int)$report['babies'] ?>"
                                                               class="form-control" required></td>
                                                </tr>
                                                <tr>
                                                    <th>Total</th>
                                                    <td><input type="number" name="total" readonly
                                                               value="<?= (int)$report['total'] ?>"
                                                               class="form-control bg-light text-dark fw-bold"></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <button type="submit" name="update_report" class="btn btn-primary mt-2">Update Report</button>
                                        <a href="javascript:history.back()" class="btn btn-secondary mt-2">Cancel</a>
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
                                    </script>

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
