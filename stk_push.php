<?php
header('Content-Type: application/json');
include 'conf/config.php';
include 'conf/env.php';
loadEnv(__DIR__ . '/.env');

// Ensure logs folder exists
if(!file_exists('logs')) mkdir('logs', 0777, true);

// Get raw input
$raw = file_get_contents('php://input');
file_put_contents('logs/stk_requests.log', date('Y-m-d H:i:s') . " | Incoming: " . $raw . PHP_EOL, FILE_APPEND);

if (empty($raw)) {
    echo json_encode(['success'=>false, 'message'=>'Empty request body']);
    exit;
}

// Decode JSON
$data = json_decode($raw, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['success'=>false, 'message'=>'Invalid JSON: ' . json_last_error_msg()]);
    exit;
}

// Required fields
foreach(['phone_number','amount','provider','external_reference','callback_url','event_id'] as $f){
    if (empty($data[$f])) {
        echo json_encode(['success'=>false,'message'=>"Missing field: $f"]);
        exit;
    }
}

// Assign variables
$phone = preg_replace('/\D/', '', $data['phone_number']);
$amount = (float)$data['amount'];
$reference = $data['external_reference'];
$event_id = (int)$data['event_id'];
$ticketsJson = json_encode($data['tickets'] ?? []);
$customer_email = $data['customer_name'] ?? 'E-Ticket User';

// Save transaction locally
$stmt = $mysqli->prepare("
    INSERT INTO eticket_transactions 
    (reference, event_id, ticket_details, amount, status, assigned_phone, email, created_at) 
    VALUES (?, ?, ?, ?, 'Pending', ?, ?, NOW())
");
$stmt->bind_param("sisdss", $reference, $event_id, $ticketsJson, $amount, $phone, $customer_email);
$stmt->execute();
$stmt->close();

// ✅ 1. Try to get event-specific channel_id
$eventChannelId = null;
$stmt = $mysqli->prepare("SELECT channel_id FROM events WHERE id=? LIMIT 1");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$res = $stmt->get_result();
if ($row = $res->fetch_assoc()) {
    $eventChannelId = $row['channel_id'];
}
$stmt->close();

// ✅ 2. Fallback to global if event has no channel
$channelId   = $eventChannelId ?: getenv('PAYHERO_CHANNEL_ID');

// ✅ Sensitive values (from .env)
$apiUsername = getenv('PAYHERO_USERNAME');
$apiPassword = getenv('PAYHERO_PASSWORD');

$payload = [
    "amount" => $amount,
    "phone_number" => $phone,
    "channel_id" => $channelId,
    "provider" => $data['provider'],
    "external_reference" => $reference,
    "customer_name" => $customer_email,
    "callback_url" => $data['callback_url']
];

// Masked log payload
$logPayload = $payload;
$logPayload['phone_number'] = substr($phone, 0, 4) . '******' . substr($phone, -2);
$logPayload['channel_id'] = ($eventChannelId) ? '[event-specific]' : '[default-env]';
file_put_contents('logs/stk_requests.log', date('Y-m-d H:i:s') . " | Payload: " . json_encode($logPayload) . PHP_EOL, FILE_APPEND);

// Send STK Push request to PayHero
$ch = curl_init("https://backend.payhero.co.ke/api/v2/payments");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Basic ' . base64_encode("$apiUsername:$apiPassword")
]);

$response = curl_exec($ch);
$error = curl_error($ch);
curl_close($ch);

// Log response (safely)
file_put_contents('logs/stk_requests.log', date('Y-m-d H:i:s') . " | Response: " . $response . PHP_EOL, FILE_APPEND);

if ($error) {
    echo json_encode(['success'=>false, 'message'=>"STK Push failed: $error"]);
    exit;
}

// Decode response
$res = json_decode($response, true);
if (!empty($res['success'])) {
    echo json_encode(['success'=>true, 'message'=>'STK Push sent successfully', 'response'=>$res]);
} else {
    echo json_encode([
        'success'=>false,
        'message'=>$res['message'] ?? 'Unknown error from PayHero',
        'response'=>$res
    ]);
}
?>
