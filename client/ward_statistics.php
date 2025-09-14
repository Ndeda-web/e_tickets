<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$client_id = $_SESSION['client_id'];

$wards = ['ICU', 'CAS', 'LWD', 'Gynae', 'YOU', 'EU', 'ORTHO', 'MALE', 'MBU', 'MCH', 'EID', 'CCC', 'OPD', 'MOPC', 'CARE', 'MOPD', 'THEATRE', 'REF'];
$metrics = ['died', 'discharges', 'deliveries', 'cs', 'laparotomies', 'other_operations', 'patients', 'biopsy_fnac'];

if (isset($_POST['submit_statistics'])) {
    $report_date = $_POST['report_date'];
    $client_name = $_POST['client_name'];
    $acc_type = $_POST['acc_type'];

    foreach ($wards as $ward) {
        $data = [];
        foreach ($metrics as $metric) {
            $key = strtolower($ward) . '_' . $metric;
            $data[$metric] = $_POST[$key] ?? 0;
        }

        $query = "INSERT INTO ward_statistics 
            (report_date, client_name, acc_type, ward, died, discharges, deliveries, cs, laparotomies, other_operations, patients, biopsy_fnac)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $mysqli->prepare($query);
        $stmt->bind_param(
            "ssssiiiiiiii",
            $report_date, $client_name, $acc_type, $ward,
            $data['died'], $data['discharges'], $data['deliveries'], $data['cs'],
            $data['laparotomies'], $data['other_operations'], $data['patients'], $data['biopsy_fnac']
        );
        $stmt->execute();
    }

    $success = "Ward statistics submitted successfully.";
}
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr">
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
                                <div class="card-header"><h5>Ward Statistics Report</h5></div>
                                <div class="card-body">
                                    <?php if (isset($success)): ?>
                                        <div class="alert alert-success"><?= $success ?></div>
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

                                    <form method="post">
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
                                                       value="<?= date('Y-m-d') ?>" required>
                                            </div>
                                        </div>

                                        <div class="table-responsive mt-4">
                                            <table class="table table-bordered text-center">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th>Ward</th>
                                                        <?php foreach ($metrics as $metric): ?>
                                                            <th><?= ucwords(str_replace(['_', 'cs'], [' ', 'C/S'], $metric)) ?></th>
                                                        <?php endforeach; ?>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php foreach ($wards as $ward): ?>
                                                    <tr>
                                                        <td><?= $ward ?></td>
                                                        <?php foreach ($metrics as $metric): ?>
                                                            <td>
                                                                <input type="number" name="<?= strtolower($ward) . '_' . $metric ?>" 
                                                                       class="form-control" min="0" value="0" required>
                                                            </td>
                                                        <?php endforeach; ?>
                                                    </tr>
                                                <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>

                                        <button type="submit" name="submit_statistics" class="btn btn-primary mt-3">Submit Statistics</button>
                                    </form>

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
