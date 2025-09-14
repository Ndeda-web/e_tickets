<?php
session_start();

include('conf/config.php');
include('conf/checklogin.php');
check_login();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require __DIR__ . '/../vendor/autoload.php';

$client_id = $_SESSION['client_id'];

function initiateSTKPush($amount, $phone, $channel_id, $reference, $callback_url, $apiUsername, $apiPassword) {
    $credentials = base64_encode("$apiUsername:$apiPassword");
    $payload = [
        "amount" => (int)$amount,
        "phone_number" => $phone,
        "channel_id" => $channel_id,
        "provider" => "m-pesa",
        "external_reference" => $reference,
        "customer_name" => "Aleki Sacco Client",
        "callback_url" => $callback_url
    ];

    $ch = curl_init("https://backend.payhero.co.ke/api/v2/payments");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "Authorization: Basic $credentials"
        ]
    ]);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    return [$error, json_decode($response, true)];
}

// STK Push Initiation
if (isset($_POST['initiate_stk'])) {
    $client_phone = $_POST['client_phone'];
    $transaction_amt = $_POST['transaction_amt'];
    $reference = $_POST['tr_code'];

    $apiUsername = 'h9ahzsXmoAZ7ZZzyt9rs';
    $apiPassword = 'YKiFPvtG3ErwvT11MPXKbZGUaygQykuGcilGX1C9';
    $channel_id = 2241;
    $callback_url = "https://stk.ceferd.org/payment_callback.php";

    list($error, $result) = initiateSTKPush($transaction_amt, $client_phone, $channel_id, $reference, $callback_url, $apiUsername, $apiPassword);

    if ($error || !$result['success']) {
        $err = "Failed to initiate MPESA STK Push: " . ($result['message'] ?? $error);
    } else {
        $success = "STK Push initiated. Awaiting user payment.";
    }
}

// MPESA Code Confirmation
if (isset($_POST['confirm_transaction'])) {
    $tr_code = $_POST['tr_code'];
    $account_id = $_GET['account_id'];
    $acc_name = $_POST['acc_name'];
    $account_number = $_GET['account_number'];
    $acc_type = $_POST['acc_type'];
    $tr_type = "Deposit";
    $tr_status = "Success";
    $client_name = $_POST['client_name'];
    $client_national_id = $_POST['client_national_id'];
    $transaction_amt = $_POST['transaction_amt'];
    $client_phone = $_POST['client_phone'];
    $client_email = $_POST['client_email'];

    // Check if code is unused
    $check = $mysqli->prepare("SELECT * FROM mpesa_transactions WHERE code = ? AND used = 0");
    $check->bind_param('s', $tr_code);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows === 1) {
        // Proceed with recording transaction
        $query = "INSERT INTO ib_transactions (tr_code, account_id, acc_name, account_number, acc_type, tr_type, tr_status, client_id, client_name, client_national_id, transaction_amt, client_phone) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param('ssssssssssss', $tr_code, $account_id, $acc_name, $account_number, $acc_type, $tr_type, $tr_status, $client_id, $client_name, $client_national_id, $transaction_amt, $client_phone);

        if ($stmt->execute()) {
            // Mark code as used
            $update = $mysqli->prepare("UPDATE mpesa_transactions SET used = 1 WHERE code = ?");
            $update->bind_param('s', $tr_code);
            $update->execute();

            $success = "Deposit recorded successfully.";
        } else {
            $err = "Database insert failed.";
        }
    } else {
        $err = "Invalid or already used MPESA code.";
    }
}
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr" data-theme="theme-default">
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
                <?php if (isset($success)): ?>
                    <div class="alert alert-success mt-3"> <?= htmlspecialchars($success) ?> </div>
                <?php elseif (isset($err)): ?>
                    <div class="alert alert-danger mt-3"> <?= htmlspecialchars($err) ?> </div>
                <?php endif; ?>

                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="row">
                        <div class="col-xl">
                            <div class="card mb-6">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Initiate MPESA STK Push</h5>
                                </div>
                                <div class="card-body pt-0">
                                    <form method="post" role="form">
                                        <?php
                                        $account_id = $_GET['account_id'] ?? 0;
                                        $ret = "SELECT * FROM ib_bankaccounts WHERE account_id = ?";
                                        $stmt = $mysqli->prepare($ret);
                                        $stmt->bind_param('i', $account_id);
                                        $stmt->execute();
                                        $res = $stmt->get_result();
                                        $row = $res->fetch_object();
                                        ?>

                                        <input type="hidden" name="client_name" value="<?= htmlspecialchars($row->client_name) ?>">
                                        <input type="hidden" name="client_national_id" value="<?= htmlspecialchars($row->client_national_id) ?>">
                                        <input type="hidden" name="account_number" value="<?= htmlspecialchars($row->account_number) ?>">
                                        <input type="hidden" name="acc_type" value="<?= htmlspecialchars($row->acc_type) ?>">
                                        <input type="hidden" name="acc_name" value="<?= htmlspecialchars($row->acc_name) ?>">

                                        <div class="form-floating mb-3">
                                            <input type="number" step="0.01" min="0" name="transaction_amt" required class="form-control" placeholder="Amount">
                                            <label>Amount</label>
                                        </div>

                                        <div class="form-floating mb-3">
                                            <input type="text" name="client_phone" required class="form-control" value="<?= htmlspecialchars($row->client_phone) ?>">
                                            <label>Phone Number</label>
                                        </div>

                                        <div class="form-floating mb-3">
                                            <?php $genCode = substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz'), 0, 12); ?>
                                            <input type="text" name="tr_code" value="<?= $genCode ?>" class="form-control" readonly>
                                            <label>Generated Transaction Code</label>
                                        </div>

                                        <button type="submit" name="initiate_stk" class="btn btn-primary">Initiate STK Push</button>
                                    </form>
                                </div>
                            </div>

                            <div class="card mt-4">
                                <div class="card-header">
                                    <h5>Confirm MPESA Code</h5>
                                </div>
                                <div class="card-body">
                                    <form method="post">
                                        <input type="hidden" name="client_name" value="<?= htmlspecialchars($row->client_name) ?>">
                                        <input type="hidden" name="client_national_id" value="<?= htmlspecialchars($row->client_national_id) ?>">
                                        <input type="hidden" name="account_number" value="<?= htmlspecialchars($row->account_number) ?>">
                                        <input type="hidden" name="acc_type" value="<?= htmlspecialchars($row->acc_type) ?>">
                                        <input type="hidden" name="acc_name" value="<?= htmlspecialchars($row->acc_name) ?>">
                                        <input type="hidden" name="client_phone" value="<?= htmlspecialchars($row->client_phone) ?>">
                                        <input type="hidden" name="client_email" value="<?= htmlspecialchars($row->client_email) ?>">

                                        <div class="form-floating mb-3">
                                            <input type="text" name="tr_code" required class="form-control">
                                            <label>Enter MPESA Code</label>
                                        </div>

                                        <div class="form-floating mb-3">
                                            <input type="number" step="0.01" name="transaction_amt" required class="form-control">
                                            <label>Amount</label>
                                        </div>

                                        <button type="submit" name="confirm_transaction" class="btn btn-success">Confirm Transaction</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="content-backdrop fade"></div>
                </div>
            </div>
        </div>
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
</div>
<?php include 'components/script.php'; ?>
</body>
</html>

