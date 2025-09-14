<?php
session_start();
include('conf/config.php');

// Load Composer's autoloader
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$successOutput = "";
$err = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = "Please enter a valid email address.";
    } else {
        $stmt = $mysqli->prepare("SELECT client_id FROM ib_clients WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $token = bin2hex(random_bytes(32));
            $stmt->bind_result($client_id);
            $stmt->fetch();

            $expiry = date("Y-m-d H:i:s", strtotime('+1 hour'));
            $mysqli->query("DELETE FROM password_resets WHERE client_id = '$client_id'");

            $insert = $mysqli->prepare("INSERT INTO password_resets (client_id, token, expires_at) VALUES (?, ?, ?)");
            $insert->bind_param('sss', $client_id, $token, $expiry);
            $insert->execute();

            $reset_link = "https://nurse.care.jootrh.go.ke/client/reset_password.php?token=$token";

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'mail.jootrh.go.ke';
                $mail->SMTPAuth = true;
                $mail->Username = 'georgeopano@jootrh.go.ke';
                $mail->Password = '*#Opano1997';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('noreply@jootrh.go.ke', 'JOOTRH Nurse Care');
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Password Reset Request';

                $mail->Body = "
                <div style='font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 30px;'>
                    <div style='max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 0 10px rgba(0,0,0,0.1);'>
                        <div style='background-color: #00695c; padding: 20px; text-align: center;'>
                            <img src='https://nurse.care.jootrh.go.ke/client/files/hospital_logo.jpg' alt='JOOTRH Logo' width='100' style='margin-bottom: 10px;'>
                            <h2 style='color: #ffffff;'>JOOTRH Nurse Care</h2>
                        </div>
                        <div style='padding: 30px; color: #333;'>
                            <p>Dear User,</p>
                            <p>We received a request to reset your password for your JOOTRH Nurse Care account associated with this email address.</p>
                            <p>To reset your password, please click the button below:</p>
                            <div style='text-align: center; margin: 30px 0;'>
                                <a href='$reset_link' style='background-color: #00695c; color: #ffffff; padding: 12px 25px; text-decoration: none; border-radius: 5px;'>Reset Password</a>
                            </div>
                            <p><strong>This link will expire in 1 hour.</strong></p>
                            <p>If you did not request a password reset, please ignore this email. No changes will be made to your account.</p>
                            <p>Best regards,<br>The JOOTRH Nurse Care Team</p>
                        </div>
                        <div style='background-color: #eeeeee; text-align: center; padding: 15px; font-size: 12px; color: #555;'>
                            © " . date('Y') . " Jaramogi Oginga Odinga Teaching & Referral Hospital. All rights reserved.
                        </div>
                    </div>
                </div>";

                $mail->AltBody = "Dear user,\n\nClick the link to reset your password:\n$reset_link\n\nThis link expires in 1 hour.\n\nIf you did not request this, please ignore this message.\n\n- JOOTRH Nurse Care Team";

                $mail->send();

                $successOutput = "
                    <div class='alert mt-4 custom-alert-blue'>
                        <h4 class='alert-heading'>Reset Link Sent</h4>
                        <p>We've sent a password reset link to <strong>$email</strong>.</p>
                        <hr>
                        <p>Please check your inbox and follow the instructions.</p>
                        <a href='https://nurse.care.jootrh.go.ke/client/pages_login.php' class='btn btn-success mt-3'>Back to Login</a>
                    </div>
                ";
            } catch (Exception $e) {
                $err = "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
            }
        } else {
            $err = "No account found with that email.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password | Nurse Care</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .card-glass {
            background: #ffffff;
            border-radius: 15px;
            padding: 40px 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 460px;
            width: 100%;
            position: relative;
            z-index: 2;
        }

        .form-title {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .form-text {
            color: #6c757d;
            margin-bottom: 25px;
        }

        .btn-primary {
            padding: 10px;
            font-weight: 600;
        }

        .back-link {
            margin-top: 20px;
            display: block;
            text-align: center;
            color: #0d6efd;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .authentication-image-object-left,
        .authentication-image-object-right {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 200px;
            opacity: 0.08;
            z-index: 1;
        }

        .authentication-image-object-left {
            left: 0;
        }

        .authentication-image-object-right {
            right: 0;
        }

        .custom-alert-blue {
            background-color: #e0f2f1;
            border-left: 6px solid #00796b;
            padding: 20px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<!-- Background Images Matching Login -->
<img src="assets/img/nurse4.jpg" alt="Nurse Left" class="authentication-image-object-left d-none d-md-block">
<img src="assets/img/nurse4.jpg" alt="Nurse Right" class="authentication-image-object-right d-none d-md-block">

<div class="card-glass">
    <h3 class="form-title text-center">Forgot Password</h3>
    <p class="form-text text-center">Enter your registered email to receive a password reset link.</p>

    <?php if ($err): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
    <?php endif; ?>

    <?= $successOutput ?>

    <?php if (!$successOutput): ?>
        <form method="POST" novalidate>
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" name="email" id="email" class="form-control form-control-lg" required placeholder="you@example.com">
            </div>
            <button type="submit" name="submit" class="btn btn-primary w-100">Send Reset Link</button>
        </form>
    <?php endif; ?>

    <a href="https://nurse.care.jootrh.go.ke/client/pages_login.php" class="back-link">← Back to login</a>
</div>

</body>
</html>
