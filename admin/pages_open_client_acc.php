<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$admin_id = $_SESSION['admin_id'];

// Register new account
if (isset($_POST['open_account'])) {
    $acc_name = $_POST['acc_name'];
    $account_number = $_POST['account_number'];
    $acc_type = strtolower(trim($_POST['acc_type']));
    $acc_rates = $_POST['acc_rates'];
    $acc_status = $_POST['acc_status'];
    $acc_amount = $_POST['acc_amount'];
    $client_id  = $_GET['client_id'];
    $client_national_id = $_POST['client_national_id'];
    $client_name = $_POST['client_name'];
    $client_phone = $_POST['client_phone'];
    $client_number = $_POST['client_number'];
    $client_email  = $_POST['client_email'];
    $client_adr  = $_POST['client_adr'];

    // Insert account
    $query = "INSERT INTO ib_bankaccounts (acc_name, account_number, acc_type, acc_rates, acc_status, acc_amount, client_id, client_name, client_national_id, client_phone, client_number, client_email, client_adr) 
              VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('sssssssssssss', $acc_name, $account_number, $acc_type, $acc_rates, $acc_status, $acc_amount, $client_id, $client_name, $client_national_id, $client_phone, $client_number, $client_email, $client_adr);
    $stmt->execute();

    if ($stmt) {
        $update = $mysqli->prepare("UPDATE ib_clients SET acc_type = ? WHERE client_id = ?");
        $update->bind_param('si', $acc_type, $client_id);
        $update->execute();

        if ($update) {
            $success = "Account Opened and Client Account Type Updated";
        } else {
            $err = "Account Opened but Failed to Update Client Account Type";
        }
    } else {
        $err = "Please Try Again Or Try Later";
    }
}
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template-free" data-style="light">
<?php include 'components/head.php'; ?>
<!-- Add SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
                <!-- Removed old PHP alert divs -->

                <?php
                $client_id = $_GET['client_id'];
                $ret = "SELECT * FROM ib_clients WHERE client_id = ?";
                $stmt = $mysqli->prepare($ret);
                $stmt->bind_param('i', $client_id);
                $stmt->execute();
                $res = $stmt->get_result();
                while ($row = $res->fetch_object()) {
                ?>
                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="row">
                        <div class="col-xl">
                            <div class="card mb-6">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Open <?php echo $row->name; ?> Nurse Account</h5>
                                </div>
                                <div class="card-body pt-0">
                                    <form method="post" enctype="multipart/form-data" role="form">
                                        <div class="row mt-1 g-5">
                                            <!-- Form fields remain unchanged -->
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" readonly name="client_name" value="<?php echo $row->name; ?>" required class="form-control" id="client_name">
                                                    <label for="client_name">Nurse Name</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" readonly name="client_number" value="<?php echo $row->client_number; ?>" class="form-control" id="ClientNumber">
                                                    <label for="clientNumber">Nurse Number</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" readonly name="client_phone" value="<?php echo $row->phone; ?>" required class="form-control" id="ClientPhoneNumber">
                                                    <label for="clientPhoneNumber">Nurse Phone Number</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" readonly value="<?php echo $row->national_id; ?>" name="client_national_id" required class="form-control" id="ClientNationalId">
                                                    <label for="ClientNationalId">Nurse National ID No.</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="email" readonly name="client_email" value="<?php echo $row->email; ?>" required class="form-control" id="ClientEmail">
                                                    <label for="client_email">Nurse Email</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" name="client_adr" readonly value="<?php echo $row->address; ?>" required class="form-control" id="ClientAddress">
                                                    <label for="client_adr">Nurse Address</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <select class="form-control" onChange="getiBankAccs(this.value);" name="acc_type" required>
                                                        <option value="">Select Account Type</option>
                                                        <?php
                                                        $ret = "SELECT * FROM ib_acc_types ORDER BY name ASC";
                                                        $stmt = $mysqli->prepare($ret);
                                                        $stmt->execute();
                                                        $res = $stmt->get_result();
                                                        while ($acc_row = $res->fetch_object()) {
                                                            echo '<option value="' . trim($acc_row->name) . '">' . $acc_row->name . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                    <label for="acc_type">Account Type</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" name="acc_rates" readonly required class="form-control" id="AccountRates">
                                                    <label for="acc_rates">Account Type Rates (%)</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <input type="text" name="acc_name" required class="form-control" id="AccountName">
                                                    <label for="acc_name">Account Name</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating form-floating-outline">
                                                    <?php $rand_acc = substr(str_shuffle('0123456789'), 0, 8); ?>
                                                    <input type="text" name="account_number" value="<?php echo $rand_acc; ?>" required class="form-control" id="AccountNumber">
                                                    <label for="account_number">Account Number</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6" style="display:none;">
                                                <input type="text" name="acc_status" value="Active" readonly required class="form-control">
                                            </div>
                                            <div class="col-md-6" style="display:none;">
                                                <input type="text" name="acc_amount" value="0" readonly required class="form-control">
                                            </div>
                                        </div>
                                        <div class="mt-6">
                                            <button name="open_account" type="submit" class="btn btn-primary me-3">Open Nurse Account</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="content-backdrop fade"></div>
                </div>
                <?php } ?>
            </div>
        </div>
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>

    <?php include 'components/script.php'; ?>

    <script>
        function getiBankAccs(accountType) {
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "fetch_account_rates.php?acc_type=" + accountType, true);
            xhr.onload = function () {
                if (xhr.status === 200) {
                    document.getElementById("AccountRates").value = xhr.responseText;
                } else {
                    console.error("Error fetching account rates");
                }
            };
            xhr.send();
        }
    </script>

    <!-- ✅ SweetAlert2 Trigger after Form Submission -->
    <?php if (isset($success)): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '<?php echo $success; ?>',
                confirmButtonText: 'OK'
            }).then(() => {
                // Optional redirect after success
                window.location.href = 'pages_open_client_acc.php?client_id=<?php echo $client_id; ?>';
            });
        </script>
    <?php elseif (isset($err)): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Failed',
                text: '<?php echo $err; ?>'
            });
        </script>
    <?php endif; ?>
</body>
</html>
