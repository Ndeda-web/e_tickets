<?php
session_start();
include('conf/config.php');

$timeframe = $_GET['timeframe'] ?? 'daily';

// Determine date filter based on timeframe
switch ($timeframe) {
  case 'weekly':
    $where = "DATE(created_at) >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
    break;
  case 'monthly':
    $where = "DATE(created_at) >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)";
    break;
  default:
    $where = "DATE(created_at) = CURDATE()";
    break;
}

// Helper function to fetch summed data
function fetchSum($mysqli, $columns, $table, $where) {
  $columnExpressions = array_map(function($c) {
    return "IFNULL($c, 0)";
  }, $columns);

  $query = "SELECT SUM(" . implode(' + ', $columnExpressions) . ") FROM $table WHERE $where";
  $stmt = $mysqli->prepare($query);
  
  if (!$stmt) {
    error_log("MySQL Error: " . $mysqli->error);
    return 0;
  }

  $stmt->execute();
  $stmt->bind_result($total);
  $stmt->fetch();
  $stmt->close();

  return (int)$total;
}

// Fetch totals
$admissions = fetchSum($mysqli, [
  'casualty_admission', 'maternity_admission', 'obama_admission',
  'rta_admission', 'prime_care_admission', 'physical_assault_admission',
  'sexual_assault_admission'
], 'admission_report', $where);

$referrals = fetchSum($mysqli, [
  'casualty_referral', 'maternity_referral', 'obama_referral',
  'rta_referral', 'prime_care_referral', 'physical_assault_referral',
  'sexual_assault_referral'
], 'admission_report', $where);

// Deaths
$deathsQuery = "SELECT SUM(deaths) FROM ward_daily_stats WHERE $where";
$stmt = $mysqli->prepare($deathsQuery);

$deaths = 0;
if ($stmt) {
  $stmt->execute();
  $stmt->bind_result($deaths);
  $stmt->fetch();
  $stmt->close();
}

echo json_encode([
  'admissions' => $admissions,
  'referrals' => $referrals,
  'deaths' => (int)$deaths
]);
?>
