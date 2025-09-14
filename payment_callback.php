<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

header('Content-Type: application/json');

require __DIR__ . '/conf/config.php';   // $mysqli connection
require __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

// ---------- Utilities ----------
function ensure_dir($path, $mode = 0755) {
    if (!is_dir($path)) @mkdir($path, $mode, true);
}
function log_line($file, $line) {
    ensure_dir(dirname($file), 0777);
    file_put_contents($file, date('Y-m-d H:i:s') . " | " . $line . PHP_EOL, FILE_APPEND);
}

// ---------- Paths & logging ----------
$logFile = __DIR__ . '/logs/payment_callback.log';
ensure_dir(__DIR__ . '/logs', 0777);
ensure_dir(__DIR__ . '/receipts', 0755);

// ---------- Read & validate input ----------
$raw = file_get_contents('php://input');
log_line($logFile, "RAW: " . $raw);

if (!$raw) {
    echo json_encode(['success'=>false,'message'=>'Empty request body']);
    exit;
}

$payload = json_decode($raw, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['success'=>false,'message'=>'Invalid JSON']);
    exit;
}

$response  = $payload['response'] ?? [];
$reference = $response['ExternalReference'] ?? null;
$statusRaw = $response['Status'] ?? null;
$phone     = $response['Phone']  ?? null;

$map = [
    'Success'   => 'Completed',
    'Completed' => 'Completed',
    'Failed'    => 'Failed',
    'Cancelled' => 'Cancelled',
    'Pending'   => 'Pending',
];
$status = $map[$statusRaw] ?? 'Pending';

if (!$reference || !$statusRaw) {
    echo json_encode(['success'=>false,'message'=>'Missing required fields']);
    exit;
}

// ---------- Idempotency & transactional update ----------
$mysqli->begin_transaction();
try {
    $stmt = $mysqli->prepare("SELECT status, ticket_details, event_id, email, amount 
                              FROM eticket_transactions WHERE reference=? FOR UPDATE");
    $stmt->bind_param("s", $reference);
    $stmt->execute();
    $stmt->bind_result($currentStatus, $ticketDetailsJSON, $eventId, $customerEmail, $paidAmount);
    $found = $stmt->fetch();
    $stmt->close();

    if (!$found) throw new Exception("Transaction not found for $reference");

    $stmt = $mysqli->prepare("UPDATE eticket_transactions 
                              SET status=?, assigned_phone=?, updated_at=NOW() WHERE reference=?");
    $stmt->bind_param("sss", $status, $phone, $reference);
    $stmt->execute();
    $stmt->close();

    $ticketsPurchased = json_decode($ticketDetailsJSON ?? '[]', true) ?: [];
    $shouldProcessTickets = ($status === 'Completed' && $currentStatus !== 'Completed');

    if ($shouldProcessTickets) {
        foreach ($ticketsPurchased as $ticketId => $qty) {
            $qty = (int)$qty;
            if ($qty > 0) {
                $stmt = $mysqli->prepare("UPDATE event_tickets 
                                          SET sold = sold + ? 
                                          WHERE id = ? AND event_id = ?");
                $stmt->bind_param("iii", $qty, $ticketId, $eventId);
                $stmt->execute();
                $stmt->close();
            }
        }
    }

    $mysqli->commit();
} catch (Throwable $e) {
    $mysqli->rollback();
    log_line($logFile, "DB ERROR: " . $e->getMessage());
    echo json_encode(['success'=>false,'message'=>'DB error']);
    exit;
}

// ---------- On Completed: build PDF & email ----------
if ($status === 'Completed') {
    // Fetch event details
    $stmt = $mysqli->prepare("SELECT title, event_date, location, description FROM events WHERE id=?");
    $stmt->bind_param("i", $eventId);
    $stmt->execute();
    $event = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // Prepare ticket line items
    $lineItems = [];
    if (!empty($ticketsPurchased)) {
        $ids = implode(',', array_keys($ticketsPurchased));
        $res = $mysqli->query("SELECT id, type, price FROM event_tickets WHERE id IN ($ids)");
        while ($row = $res->fetch_assoc()) {
            $tid = (int)$row['id'];
            $qty = (int)($ticketsPurchased[$tid] ?? 0);
            if ($qty > 0) {
                $lineItems[] = [
                    'type'  => $row['type'],
                    'qty'   => $qty,
                    'price' => (float)$row['price'],
                    'total' => $qty * (float)$row['price'],
                ];
            }
        }
    }

    $eventTitle = htmlspecialchars($event['title'] ?? 'Event');
    $eventDate  = !empty($event['event_date']) ? date('d M Y', strtotime($event['event_date'])) : '';
    $eventLoc   = htmlspecialchars($event['location'] ?? '');
    $desc       = nl2br(htmlspecialchars($event['description'] ?? ''));

    $grand = 0.0;
    foreach ($lineItems as $li) $grand += $li['total'];
    if ($grand <= 0 && is_numeric($paidAmount)) $grand = (float)$paidAmount;

    // ---------- Embed logo as base64 ----------
    $logoPath = __DIR__ . '/images/3dollarweb.png';
    $logoData = '';
    if (file_exists($logoPath)) {
        $logoData = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
    }

    // ---------- Generate PDF (Ticket style) ----------
    $pdfHtml = '
<!doctype html>
<html>
<head><meta charset="utf-8">
<style>
body { font-family: DejaVu Sans, Arial, sans-serif; margin:0; padding:15px; background:#f9f9f9; }
.ticket {
  border:2px dashed #E32636;
  border-radius:12px;
  padding:20px;
  background:#fff;
  max-width:100%;
}
.header { text-align:center; margin-bottom:10px; }
.header img { height:40px; }
.header h2 { margin:10px 0 0; font-size:18px; color:#E32636; }
.details { font-size:13px; margin:10px 0; line-height:1.4; }
.details ul { padding-left:18px; margin:6px 0; }
.code { text-align:center; margin-top:15px; }
.code-box { display:inline-block; background:#E32636; color:#fff; padding:10px 15px; border-radius:8px; font-size:16px; font-weight:bold; letter-spacing:2px; }
.footer { text-align:center; font-size:11px; color:#777; margin-top:15px; }
</style>
</head>
<body>
<div class="ticket">
  <div class="header">
    <img src="'.$logoData.'" alt="3DollarWeb Logo">
    <h2>'.$eventTitle.'</h2>
  </div>
  <div class="details">
    <p><strong>Date:</strong> '.$eventDate.'</p>
    <p><strong>Venue:</strong> '.$eventLoc.'</p>
    <p><strong>Ticket(s):</strong></p>
    <ul>';
    foreach ($lineItems as $li) {
        $pdfHtml .= '<li>'.htmlspecialchars($li["qty"]." x ".$li["type"]).' @ KES '.number_format($li["price"],2).'</li>';
    }
    $pdfHtml .= '</ul>
    <p><strong>Total Paid:</strong> KES '.number_format($grand,2).'</p>
  </div>
  <div class="code">
    <div class="code-box">'.$reference.'</div>
  </div>
  <div class="footer">
    '.$desc.'<br>
    © '.date('Y').' 3DollarWeb
  </div>
</div>
</body>
</html>';

    try {
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($pdfHtml);
        $dompdf->setPaper([0, 0, 280, 500]); // Landscape ticket (width x height swapped)
        $dompdf->render();
        $pdfBytes = $dompdf->output();

        $pdfPath = __DIR__ . '/receipts/ticket-' . preg_replace('/[^A-Za-z0-9_\-]/','_', $reference) . '.pdf';
        file_put_contents($pdfPath, $pdfBytes);

        // ---------- Send email ----------
        if (!empty($customerEmail)) {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'mail.3dollarweb.co.ke';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'e-tickets@3dollarweb.co.ke';
                $mail->Password   = '*#Opano1997';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                $mail->setFrom('e-tickets@3dollarweb.co.ke', '3Dollarweb Company');
                $mail->addAddress($customerEmail);

                $mail->Subject = "Your Event Ticket - {$eventTitle} ({$reference})";

                $mail->isHTML(true);
                $mail->Body = '
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
body { font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:0; }
.container { max-width:600px; margin:30px auto; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 0 10px rgba(0,0,0,0.1); }
.header { background:#E32636; color:#fff; padding:20px; text-align:center; font-size:20px; font-weight:bold; }
.content { padding:20px; color:#333; line-height:1.5; }
.code-box { display:inline-block; background:#f1f1f1; padding:15px 25px; font-size:22px; font-weight:bold; letter-spacing:3px; margin:15px 0; border-radius:5px; }
.footer { background:#f7f7f7; text-align:center; font-size:12px; color:#888; padding:15px; }
a { color:#E32636; text-decoration:none; }
</style>
</head>
<body>
<div class="container">
    <div class="header">3Dollarweb Company</div>
    <div class="content">
        <p>Hello '.htmlspecialchars($customerEmail).',</p>
        <p>Thank you for your purchase! Your <strong>event ticket</strong> for <strong>'.$eventTitle.'</strong> is attached.</p>
        <p><strong>Reference:</strong> '.$reference.'<br>
        <strong>Date:</strong> '.$eventDate.'<br>
        <strong>Venue:</strong> '.$eventLoc.'</p>
        <p>Your Confirmation Code:</p>
        <div class="code-box">'.$reference.'</div>
        <p>Please present this ticket at the event entrance.</p>
        <p>Best regards,<br>The 3Dollarweb Company Team</p>
    </div>
    <div class="footer">
        © 2025 3Dollarweb Company | Powered by 3Dollarweb
    </div>
</div>
</body>
</html>';

                $mail->AltBody = "Hello {$customerEmail},\n\nThank you for your purchase. Your event ticket for {$eventTitle} (Ref: {$reference}) is attached.\n\nConfirmation Code: {$reference}\n\nDate: {$eventDate}\nVenue: {$eventLoc}\n\nBest regards,\n3Dollarweb Company";

                $mail->addAttachment($pdfPath);
                $mail->send();
                log_line($logFile, "Email sent to {$customerEmail}");
            } catch (MailException $e) {
                log_line($logFile, "MAIL ERROR: " . $e->getMessage());
            }
        }
    } catch (Throwable $e) {
        log_line($logFile, "PDF ERROR: " . $e->getMessage());
    }
}

echo json_encode(['success'=>true,'message'=>'Callback processed']);
