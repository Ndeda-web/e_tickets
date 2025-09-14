<?php
session_start();

include('conf/config.php');
include('conf/checklogin.php');
check_login();

$client_id = $_SESSION['client_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Gather data from form or session
    $account_id = $_POST['account_id'] ?? null;
    $acc_name = $_POST['acc_name'] ?? null;
    $account_number = $_POST['account_number'] ?? null;
    $acc_type = $_POST['acc_type'] ?? null;
    $client_name = $_POST['client_name'] ?? null;
    $client_national_id = $_POST['client_national_id'] ?? null;
    $transaction_amt = $_POST['transaction_amt'] ?? null;
    $client_phone = $_POST['client_phone'] ?? null;

    if (!$account_id || !$acc_name || !$account_number || !$acc_type || !$client_name || !$transaction_amt || !$client_phone) {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields.']);
        exit;
    }

    // Prepare PayHero API request
    $url = "https://api.payhero.co.ke/api/v1/mpesa/stk/push/initiate";

    // PayHero API key (replace with your actual key)
    $api_key = 'YOUR_PAYHERO_API_KEY';

    $postData = [
        "phone" => $client_phone,
        "amount" => $transaction_amt,
        "account_reference" => $account_number,
        "transaction_desc" => "Deposit to $account_number",
        "callback_url" => "https://yourdomain.com/mpesa_callback.php"
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $api_key
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));

    $response = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpcode == 200) {
        $respObj = json_decode($response);

        if ($respObj->status === 'success') {
            $checkoutRequestID = $respObj->checkoutRequestID;

            // Insert a pending transaction with status Pending and no mpesa_ref yet
            $tr_code = substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz'), 0, 20);
            $tr_type = 'Deposit';
            $tr_status = 'Pending';
            $mpesa_ref = null;

            $stmt = $mysqli->prepare("INSERT INTO ib_transactions 
              (tr_code, account_id, acc_name, account_number, acc_type, tr_type, tr_status, client_id, client_name, client_national_id, transaction_amt, client_phone, mpesa_ref) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

            $stmt->bind_param('sssssssssssds',
                $tr_code, $account_id, $acc_name, $account_number, $acc_type,
                $tr_type, $tr_status, $client_id, $client_name, $client_national_id,
                $transaction_amt, $client_phone, $mpesa_ref);

            if ($stmt->execute()) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'STK Push initiated. Please check your phone.',
                    'checkoutRequestID' => $checkoutRequestID,
                    'tr_code' => $tr_code
                ]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to record transaction in database.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'STK Push failed: ' . $respObj->message]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to initiate STK Push. HTTP code: ' . $httpcode]);
    }
    exit;
}
?>
