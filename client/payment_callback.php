<?php
require_once 'conf/config.php';

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || empty($data['status']) || $data['status'] !== 'SUCCESS') {
    http_response_code(400);
    echo json_encode(["message" => "Invalid or failed payment."]);
    exit;
}

$mpesa_code = $data['transaction_reference'] ?? null;
$amount = $data['amount'] ?? null;
$reference = $data['external_reference'] ?? null;
$phone = $data['phone_number'] ?? null;

if (!$mpesa_code || !$amount || !$reference) {
    http_response_code(400);
    echo json_encode(["message" => "Missing required fields."]);
    exit;
}

// Optional: Log for debugging
file_put_contents('logs/mpesa_callback.log', json_encode($data) . PHP_EOL, FILE_APPEND);

// Check if already used
$check = $mysqli->prepare("SELECT * FROM ib_transactions WHERE tr_code = ?");
$check->bind_param('s', $reference);
$check->execute();
$res = $check->get_result();
if ($res->num_rows > 0) {
    echo json_encode(["message" => "Transaction already recorded."]);
    exit;
}

// Fetch account info using tr_code (sent as reference)
$getAcc = $mysqli->prepare("SELECT * FROM ib_bankaccounts WHERE client_phone = ?");
$getAcc->bind_param('s', $phone);
$getAcc->execute();
$accResult = $getAcc->get_result();

if ($accResult->num_rows !== 1) {
    http_response_code(404);
    echo json_encode(["message" => "Bank account not found."]);
    exit;
}

$row = $accResult->fetch_assoc();
$tr_type = 'Deposit';
$tr_status = 'Success';

$query = "INSERT INTO ib_transactions (tr_code, account_id, acc_name, account_number, acc_type, tr_type, tr_status, client_id, client_name, client_national_id, transaction_amt, client_phone) 
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $mysqli->prepare($query);
$stmt->bind_param(
    'ssssssssssss',
    $reference,
    $row['account_id'],
    $row['acc_name'],
    $row['account_number'],
    $row['acc_type'],
    $tr_type,
    $tr_status,
    $row['client_id'],
    $row['client_name'],
    $row['client_national_id'],
    $amount,
    $phone
);

if ($stmt->execute()) {
    echo json_encode(["message" => "Transaction saved successfully."]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Failed to save transaction."]);
}
