<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname     = $_POST['fullname'] ?? '';
    $email        = $_POST['email'] ?? '';
    $country_code = $_POST['country_code'] ?? '';
    $phone        = $_POST['phone'] ?? '';
    $message      = $_POST['message'] ?? '';

    $fullPhone = trim($country_code . " " . $phone);

    $mail = new PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host       = 'mail.3dollarweb.co.ke';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'e-tickets@3dollarweb.co.ke';
        $mail->Password   = '*#Opano1997';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Main email to admin
        $mail->setFrom('info@3dollarweb.co.ke', '3Dollarweb Contact Form');
        $mail->addAddress('info@3dollarweb.co.ke', '3Dollarweb Admin');
        $mail->addReplyTo($email, $fullname);

        $mail->isHTML(true);
        $mail->Subject = "New Contact Form Submission from $fullname";
        $mail->Body    = '
        <!DOCTYPE html>
        <html>
        <head><meta charset="UTF-8"><title>New Contact Form Submission</title></head>
        <body style="font-family:Arial,sans-serif;background:#f4f4f4;margin:0;padding:0;">
          <table width="100%" style="background:#f4f4f4;padding:20px 0;">
            <tr>
              <td align="center">
                <table width="600" style="background:#fff;border:1px solid #ddd;border-radius:8px;overflow:hidden;">
                  <tr>
                    <td style="background:#d32f2f;padding:20px;text-align:center;color:#fff;font-size:20px;font-weight:bold;">
                      3Dollarweb Company
                    </td>
                  </tr>
                  <tr>
                    <td style="padding:20px;color:#333;font-size:14px;line-height:1.6;">
                      <h3>New Contact Form Submission</h3>
                      <p><strong>Name:</strong> '.$fullname.'</p>
                      <p><strong>Email:</strong> '.$email.'</p>
                      <p><strong>Phone:</strong> '.$fullPhone.'</p>
                      <h4 style="margin-top:20px;color:#d32f2f;">Message:</h4>
                      <div style="padding:15px;background:#f9f9f9;border-left:4px solid #d32f2f;margin:15px 0;">
                        '.$message.'
                      </div>
                      <p>Please follow up with this client as soon as possible.</p>
                    </td>
                  </tr>
                  <tr>
                    <td style="background:#f1f1f1;text-align:center;padding:15px;font-size:12px;color:#666;">
                      © '.date("Y").' 3Dollarweb Company | Powered by 3Dollarweb
                    </td>
                  </tr>
                </table>
              </td>
            </tr>
          </table>
        </body>
        </html>';

        $mail->send();

        // --- Copy to sender ---
        $copy = new PHPMailer(true);
        $copy->isSMTP();
        $copy->Host       = 'mail.3dollarweb.co.ke';
        $copy->SMTPAuth   = true;
        $copy->Username   = 'e-tickets@3dollarweb.co.ke';
        $copy->Password   = '*#Opano1997';
        $copy->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $copy->Port       = 587;

        $copy->setFrom('info@3dollarweb.co.ke', '3Dollarweb Team');
        $copy->addAddress($email, $fullname);
        $copy->isHTML(true);
        $copy->Subject = "Thank you for contacting 3Dollarweb";
        $copy->Body    = '
        <!DOCTYPE html>
        <html>
        <head><meta charset="UTF-8"><title>Contact Confirmation</title></head>
        <body style="font-family:Arial,sans-serif;background:#f4f4f4;margin:0;padding:0;">
          <table width="100%" style="background:#f4f4f4;padding:20px 0;">
            <tr>
              <td align="center">
                <table width="600" style="background:#fff;border:1px solid #ddd;border-radius:8px;overflow:hidden;">
                  <tr>
                    <td style="background:#d32f2f;padding:20px;text-align:center;color:#fff;font-size:20px;font-weight:bold;">
                      3Dollarweb Company
                    </td>
                  </tr>
                  <tr>
                    <td style="padding:20px;color:#333;font-size:14px;line-height:1.6;">
                      <p>Hi <strong>'.$fullname.'</strong>,</p>
                      <p>Thank you for reaching out to <strong>3Dollarweb</strong>. We have received your message and our team will get back to you shortly.</p>
                      <h3 style="margin-top:20px;color:#d32f2f;">Your Message</h3>
                      <p><strong>Email:</strong> '.$email.'</p>
                      <p><strong>Phone:</strong> '.$fullPhone.'</p>
                      <div style="padding:15px;background:#f9f9f9;border-left:4px solid #d32f2f;margin:15px 0;">
                        '.$message.'
                      </div>
                      <p>We truly value your communication with us.</p>
                      <p>Best regards,<br><strong>The 3Dollarweb Team</strong></p>
                    </td>
                  </tr>
                  <tr>
                    <td style="background:#f1f1f1;text-align:center;padding:15px;font-size:12px;color:#666;">
                      © '.date("Y").' 3Dollarweb Company | Powered by 3Dollarweb
                    </td>
                  </tr>
                </table>
              </td>
            </tr>
          </table>
        </body>
        </html>';

        $copy->send();

        echo json_encode(['status' => 'success', 'message' => 'Message sent successfully!']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Mailer Error: ' . $mail->ErrorInfo]);
    }
}
?>
