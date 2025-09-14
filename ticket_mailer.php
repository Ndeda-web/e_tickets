<?php
require __DIR__ . '/vendor/autoload.php'; // adjust if vendor folder is in /admin/vendor
require_once __DIR__ . '/libs/tcpdf/tcpdf.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Generate PDF ticket using TCPDF
 */
function generateTicketPDF($event, $tickets, $customerName) {
    $pdf = new TCPDF();
    $pdf->AddPage();

    $html  = "<h1>{$event['title']}</h1>";
    $html .= "<p><strong>Date:</strong> " . date("d M Y", strtotime($event['event_date'])) . "</p>";
    $html .= "<p><strong>Location:</strong> {$event['location']}</p>";
    $html .= "<p><strong>Attendee:</strong> $customerName</p>";
    $html .= "<h3>Tickets:</h3><ul>";

    foreach ($tickets as $ticketName => $qty) {
        $html .= "<li>" . htmlspecialchars($ticketName) . " x " . intval($qty) . "</li>";
    }
    $html .= "</ul>";

    $pdf->writeHTML($html);

    return $pdf->Output('ticket.pdf', 'S'); // return as string
}

/**
 * Send email with PDF ticket attached
 */
function sendTicketEmail($toEmail, $pdfContent) {
    $mail = new PHPMailer(true);

    try {
        // Debug output → log
        $mail->SMTPDebug  = 2; 
        $mail->Debugoutput = 'error_log';

        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'mail.jootrh.go.ke';       // ✅ update to your SMTP host
        $mail->SMTPAuth   = true;
        $mail->Username   = 'georgeopano@jootrh.go.ke'; // ✅ update to your SMTP user
        $mail->Password   = '*#Opano1997';             // ✅ update to your SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('no-reply@yourdomain.com', 'E-Tickets');
        $mail->addAddress($toEmail);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Your Event Tickets';
        $mail->Body    = 'Thank you for your purchase! Please find your tickets attached.';
        $mail->AltBody = 'Thank you for your purchase! Please find your tickets attached.';

        // Attachment
        $mail->addStringAttachment($pdfContent, 'tickets.pdf');

        $mail->send();
        error_log("✅ Email sent successfully to $toEmail");
        return true;
    } catch (Exception $e) {
        error_log("❌ Mailer Error for $toEmail: " . $mail->ErrorInfo);
        return false;
    }
}
