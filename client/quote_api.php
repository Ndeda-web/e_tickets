<?php
header('Content-Type: application/json');

// Default quote fallback
$default = [
  "q" => "Nursing is a work of heart.",
  "a" => "NurseCare Bot"
];

$response = @file_get_contents("https://zenquotes.io/api/random");

if ($response !== FALSE) {
    $data = json_decode($response, true);
    echo json_encode($data[0]);
} else {
    echo json_encode($default);
}
?>
