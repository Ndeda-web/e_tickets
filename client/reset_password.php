<?php
session_start();
include('conf/config.php');
require 'vendor/autoload.php';

$successOutput = "";
$err = "";

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Check if token exists and not expired
    $stmt = $mysqli->prepare("SELECT client_id, expires_at FROM password_resets WHERE token = ?");
    $stmt->bind_param('s', $token);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($client_id, $expires_at);
        $stmt->fetch();

        if (strtotime($expires_at) >= time()) {
            // Token valid, handle password reset
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $new_password = $_POST['new_password'];
                $confirm_password = $_POST['confirm_password'];

                if ($new_password !== $confirm_password) {
                    $err = "Passwords do not match.";
                } elseif (strlen($new_password) < 6) {
                    $err = "Password must be at least 6 characters.";
                } else {
                    $hashed = password_hash($new_password, PASSWORD_DEFAULT);

                    $update = $mysqli->prepare("UPDATE ib_clients SET password = ? WHERE client_id = ?");
                    $update->bind_param('ss', $hashed, $client_id);
                    $update->execute();

                    // Delete token after successful reset
                    $mysqli->query("DELETE FROM password_resets WHERE client_id = '$client_id'");

                    $successOutput = "
                        <div class='alert mt-4 custom-alert-blue'>
                            <h4 class='alert-heading'>Password Reset Successful</h4>
                            <p>Your password has been updated. You can now log in with your new credentials.</p>
                            <a href='https://nurse.care.jootrh.go.ke/client/pages_login.php' class='btn btn-success mt-3'>Login</a>
                        </div>
                    ";
                }
            }
        } else {
            $err = "Reset link has expired. Please request a new one.";
        }
    } else {
        $err = "Invalid reset link.";
    }
} else {
    $err = "No reset token provided.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password | Nurse Care</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #e8f5e9, #e0f7fa);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-glass {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            border-radius: 16px;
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

        .custom-alert-blue {
            background-color: #e0f2f1;
            border-left: 6px solid #00796b;
            padding: 20px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="card-glass">
    <h3 class="form-title text-center">Reset Password</h3>
    <p class="form-text text-center">Enter a new password for your account.</p>

    <?php if ($err): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
    <?php endif; ?>

    <?= $successOutput ?>

    <?php if (!$successOutput && isset($client_id)): ?>
    <form method="POST">
        <div class="mb-3">
            <label for="new_password" class="form-label">New Password</label>
            <input type="password" name="new_password" id="new_password" class="form-control form-control-lg" required>
        </div>
        <div class="mb-3">
            <label for="confirm_password" class="form-label">Confirm Password</label>
            <input type="password" name="confirm_password" id="confirm_password" class="form-control form-control-lg" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Reset Password</button>
    </form>
    <?php endif; ?>
</div>

</body>
</html>
