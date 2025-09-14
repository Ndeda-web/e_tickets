<?php
// WHO API credentials
$client_id = "c225d982-9815-4510-b06c-e88e810209b3_5ae43eb8-a5ac-4e6b-ba3d-07bca2e12e44";
$client_secret = "eqHTaZUpf45x9gCtZO5gJ9fZbvNSrPRXHnfvfGbxnJ4=";

// Logging helper
function log_message($msg) {
    $timestamp = date("[Y-m-d H:i:s]");
    file_put_contents(__DIR__ . '/log.txt', "$timestamp $msg\n", FILE_APPEND);
}

// Step 1: Get query
$query = $_GET['q'] ?? '';
if (!$query) {
    echo json_encode(["error" => "Empty query"]);
    exit;
}

// Step 2: Get access token
$token_url = "https://icdaccessmanagement.who.int/connect/token";
$token_post_data = http_build_query([
    "grant_type" => "client_credentials",
    "client_id" => $client_id,
    "client_secret" => $client_secret,
    "scope" => "icdapi_access"
]);

$tokenCurl = curl_init($token_url);
curl_setopt_array($tokenCurl, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $token_post_data,
    CURLOPT_HTTPHEADER => ["Content-Type: application/x-www-form-urlencoded"],
    
    // TEMPORARY workaround (⚠️ Not for production)
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => false,
]);

$token_response = curl_exec($tokenCurl);
if (curl_errno($tokenCurl)) {
    log_message("Token cURL error: " . curl_error($tokenCurl));
    echo json_encode(["error" => "Token cURL error", "msg" => curl_error($tokenCurl)]);
    curl_close($tokenCurl);
    exit;
}
curl_close($tokenCurl);

$token_info = json_decode($token_response, true);
log_message("Token Response:\n" . print_r($token_info, true));

$access_token = $token_info['access_token'] ?? null;
if (!$access_token) {
    log_message("Token error: access_token not found");
    echo json_encode(["error" => "Token fetch failed", "response" => $token_info]);
    exit;
}

// Step 3: ICD-11 API Search
$searchUrl = "https://icd.who.int/icdapi/search?q=" . urlencode($query) . "&releaseId=2024-02&flatResults=true";
log_message("Search URL: $searchUrl");

$searchCurl = curl_init($searchUrl);
curl_setopt_array($searchCurl, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer $access_token",
        "Accept: application/json"
    ],
    
    // TEMPORARY workaround (⚠️ Not for production)
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => false,
]);

$result = curl_exec($searchCurl);
if (curl_errno($searchCurl)) {
    $error = curl_error($searchCurl);
    log_message("Search cURL error:\n" . $error);
    echo json_encode(["error" => "Search cURL error", "msg" => $error]);
    curl_close($searchCurl);
    exit;
}
curl_close($searchCurl);

// Step 4: Return results
header('Content-Type: application/json');
echo $result;
log_message("Search success for query: $query");
