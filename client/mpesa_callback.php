<?php
// mpesa_callback.php

include('conf/config.php');

// Read JSON POST data
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    http_response_code(400);
    exit('Invalid request');
}

// Expected keys from PayHero callback (check their docs)
$checkoutRequestID = $data['CheckoutRequestID'] ?? null;
$mpesa_ref = $data['MpesaReceiptNumber'] ?? null;
$amount = $data['Amount'] ?? null;

if ($checkoutRequestID && $mpesa_ref) {
    // Update transaction where tr_status='Pending' and matching checkoutRequestID
    $stmt = $mysqli->prepare("UPDATE ib_transactions SET mpesa_ref = ?, tr_status = 'Success' WHERE tr_status = 'Pending' AND tr_code = ? LIMIT 1");
    // Assuming you saved checkoutRequestID as tr_code or store it separately
    // If you saved it separately, adjust query accordingly
    $stmt->bind_param('ss', $mpesa_ref, $checkoutRequestID);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['status' => 'success']);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Failed to update DB']);
    }
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing parameters']);
}
