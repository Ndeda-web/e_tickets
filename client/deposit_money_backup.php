<?php
// Enable error reporting for debugging - remove in production
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

include('conf/config.php');
include('conf/checklogin.php');
check_login();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php'; // Composer autoload for PHPMailer

$client_id = $_SESSION['client_id'];

if (isset($_POST['deposit'])) {
    $tr_code = $_POST['tr_code'];
    $account_id = $_GET['account_id'] ?? null;
    $acc_name = $_POST['acc_name'];
    $account_number = $_GET['account_number'] ?? null;
    $acc_type = $_POST['acc_type'];
    $tr_type  = $_POST['tr_type'] ?? 'Deposit';      // default to Deposit
    $tr_status = $_POST['tr_status'] ?? 'Success';  // default to Success
    $client_id  = $_GET['client_id'] ?? $client_id;
    $client_name  = $_POST['client_name'];
    $client_national_id  = $_POST['client_national_id'];
    $transaction_amt = $_POST['transaction_amt'];
    $client_phone = $_POST['client_phone'];
    $client_email = $_POST['client_email'] ?? ''; // Make sure to get client email

    // Validate required fields here (you can add more checks)
    if (!$account_id || !$account_number) {
        $err = "Missing account details.";
    } else {
        // Notification text
        $notification_details = "$client_name has deposited $$transaction_amt to bank account $account_number";

        // Insert transaction
        $query = "INSERT INTO ib_transactions (tr_code, account_id, acc_name, account_number, acc_type, tr_type, tr_status, client_id, client_name, client_national_id, transaction_amt, client_phone) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";
        $notification = "INSERT INTO ib_notifications (notification_details) VALUES (?)";

        $stmt = $mysqli->prepare($query);
        $notification_stmt = $mysqli->prepare($notification);

        if ($stmt && $notification_stmt) {
            $stmt->bind_param('ssssssssssss', $tr_code, $account_id, $acc_name, $account_number, $acc_type, $tr_type, $tr_status, $client_id, $client_name, $client_national_id, $transaction_amt, $client_phone);
            $notification_stmt->bind_param('s', $notification_details);

            if ($stmt->execute() && $notification_stmt->execute()) {
                // Send confirmation email to client and notification to admin
                try {
                    $mail = new PHPMailer(true);

                    // SMTP configuration
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'opanogeorge7@gmail.com';
                    $mail->Password = 'scmz ilwh ctbd ufgn'; // Use your app password here
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;

                    // 1) Send email to client
                    $mail->setFrom('your_gmail@gmail.com', 'Aleki Sacco');
                    $mail->addAddress($client_email ?: 'fallback_email@example.com', $client_name);
                    $mail->isHTML(true);
                    $mail->Subject = 'Transaction Confirmation';
                    $mail->Body = "
                        <h3>Transaction Successful</h3>
                        <p>Dear $client_name,</p>
                        <p>Your deposit of KES $transaction_amt to account number $account_number has been successfully processed.</p>
                        <p>Transaction Code: $tr_code</p>
                        <p>Thank you for banking with us!</p>
                    ";

                    $mail->send();

                    // Clear all recipients and attachments for next email
                    $mail->clearAddresses();
                    $mail->clearAttachments();

                    // 2) Send notification email to admin
                    $admin_email = 'dollarweb2@gmail.com';  // Replace with actual admin email
                    $mail->addAddress($admin_email, 'Admin');
                    $mail->Subject = 'New Deposit Notification';
                    $mail->Body = "
                        <h3>New Deposit Alert</h3>
                        <p>Client <strong>$client_name</strong> has deposited <strong>KES $transaction_amt</strong> to account number <strong>$account_number</strong>.</p>
                        <p>Transaction Code: $tr_code</p>
                        <p>Client Phone: $client_phone</p>
                        <p>Client Email: $client_email</p>
                    ";

                    $mail->send();

                    $success = "Money Deposited and Email Sent to Client and Admin";

                } catch (Exception $e) {
                    $err = "Money Deposited but email could not be sent. Mailer Error: {$mail->ErrorInfo}";
                }
            } else {
                $err = "Database error: Please try again.";
            }
        } else {
            $err = "Failed to prepare database statements.";
        }
    }
}
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template-free" data-style="light">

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
                    <div class="alert alert-success mt-3"><?= htmlspecialchars($success) ?></div>
                <?php elseif (isset($err)): ?>
                    <div class="alert alert-danger mt-3"><?= htmlspecialchars($err) ?></div>
                <?php endif; ?>

                <?php
                $account_id = $_GET['account_id'] ?? 0;
                $ret = "SELECT * FROM ib_bankaccounts WHERE account_id = ?";
                $stmt = $mysqli->prepare($ret);
                $stmt->bind_param('i', $account_id);
                $stmt->execute();
                $res = $stmt->get_result();

                while ($row = $res->fetch_object()) {
                ?>
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-xl">
                                <div class="card mb-6">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Deposit Money</h5>
                                    </div>
                                    <div class="card-body pt-0">
                                        <form method="post" role="form">
                                            <div class="row mt-1 g-5">
                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" readonly name="client_name" value="<?= htmlspecialchars($row->client_name) ?>" required class="form-control" id="client_name">
                                                        <label for="client_name">Client Name</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" readonly name="client_national_id" value="<?= htmlspecialchars($row->client_national_id) ?>" required class="form-control" id="ClientNationalId">
                                                        <label for="ClientNationalId">Client National ID No.</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" readonly name="client_phone" value="<?= htmlspecialchars($row->client_phone) ?>" required class="form-control" id="ClientPhoneNumber">
                                                        <label for="ClientPhoneNumber">Client Phone Number</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="email" name="client_email" value="<?= htmlspecialchars($row->client_email ?? '') ?>" required class="form-control" id="ClientEmail">
                                                        <label for="ClientEmail">Client Email</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" name="acc_name" value="<?= htmlspecialchars($row->acc_name) ?>" required class="form-control" id="AccountName">
                                                        <label for="AccountName">Account Name</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" name="account_number" value="<?= htmlspecialchars($row->account_number) ?>" required class="form-control" id="AccountNumber">
                                                        <label for="AccountNumber">Account Number</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" readonly name="acc_type" value="<?= htmlspecialchars($row->acc_type) ?>" class="form-control" id="Acc_Type">
                                                        <label for="Acc_Type">Account Type | Category</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <?php
                                                        $length = 20;
                                                        $_transcode = substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz'), 0, $length);
                                                        ?>
                                                        <input type="text" readonly name="tr_code" value="<?= htmlspecialchars($_transcode) ?>" class="form-control" id="Transaction_Code">
                                                        <label for="Transaction_Code">Transaction Code</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="number" step="0.01" min="0" name="transaction_amt" required class="form-control" id="TransactionAmount">
                                                        <label for="TransactionAmount">Amount Deposited</label>
                                                    </div>
                                                </div>

                                                <!-- Hidden fields -->
                                                <input type="hidden" name="tr_type" value="Deposit">
                                                <input type="hidden" name="tr_status" value="Success">

                                            </div>
                                            <div class="mt-6">
                                                <button type="submit" name="deposit" class="btn btn-primary me-3">Deposit Funds</button>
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
</div>

<?php include 'components/script.php'; ?>

</body>
</html>
