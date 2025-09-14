<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$logDir = __DIR__ . '/logs';
@mkdir($logDir, 0777, true);

$logFile = "$logDir/mail_test.log";
$debugFile = "$logDir/phpmailer_debug.log";

function log_line($file, $line) {
    file_put_contents($file, date("Y-m-d H:i:s") . " | $line\n", FILE_APPEND);
}

try {
    $mail = new PHPMailer(true);
    $mail->SMTPDebug = 2;
    $mail->Debugoutput = function($str, $level) use ($debugFile) {
        log_line($debugFile, $str);
    };

    $mail->isSMTP();
    $mail->Host       = 'mail.jootrh.go.ke';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'georgeopano@jootrh.go.ke';
    $mail->Password   = '*#Opano1997';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('georgeopano@jootrh.go.ke', 'Test Sender');
    $mail->addAddress('youremail@example.com'); // your address here

    $mail->Subject = 'PHPMailer SMTP Test';
    $mail->Body    = 'This is a test email from PHPMailer via SMTP.';
    $mail->AltBody = 'This is a test email from PHPMailer via SMTP.';

    $mail->send();
    log_line($logFile, "SUCCESS: Email sent!");
    echo "Email sent! Check your inbox.";
} catch (Exception $e) {
    log_line($logFile, "ERROR: " . $mail->ErrorInfo);
    echo "Sending failed — check logs.";
}
