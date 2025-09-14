<?php
session_start();
include('conf/config.php');

$err = "";

// Handle login
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $input_password = $_POST['password'];

    if (!$email || !$input_password) {
        $err = "Please fill in all fields.";
    } else {
        $stmt = $mysqli->prepare("SELECT client_id, name, password, acc_type FROM ib_clients WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($client_id, $name, $stored_password, $acc_type);
            $stmt->fetch();

            $is_valid = false;
            if (strlen($stored_password) === 40) {
                $is_valid = (sha1(md5($input_password)) === $stored_password);
            } else {
                $is_valid = password_verify($input_password, $stored_password);
            }

            if ($is_valid) {
                // Upgrade legacy password
                if (strlen($stored_password) === 40) {
                    $new_hash = password_hash($input_password, PASSWORD_DEFAULT);
                    $update_stmt = $mysqli->prepare("UPDATE ib_clients SET password = ? WHERE client_id = ?");
                    $update_stmt->bind_param('si', $new_hash, $client_id);
                    $update_stmt->execute();
                    $update_stmt->close();
                }

                // Set session
                $_SESSION['client_id'] = $client_id;
                $_SESSION['name'] = $name;
                $_SESSION['acc_type'] = $acc_type;
                $_SESSION['user_id'] = $client_id;
                $_SESSION['user_type'] = 'client';

                // Load client privileges
                $priv_stmt = $mysqli->prepare("
                    SELECT p.code 
                    FROM user_privileges up
                    JOIN privileges p ON up.privilege_id = p.id
                    WHERE up.user_id = ?
                ");
                $priv_stmt->bind_param('i', $client_id);
                $priv_stmt->execute();
                $result = $priv_stmt->get_result();
                $_SESSION['privileges'] = [];
                while ($row = $result->fetch_assoc()) {
                    $_SESSION['privileges'][] = $row['code'];
                }
                $priv_stmt->close();

                header("Location: pages_dashboard.php");
                exit;
            } else {
                $err = "Invalid email or password.";
            }
        } else {
            $err = "Client account not found.";
        }

        $stmt->close();
    }
}

// Fetch system settings
$ret = "SELECT * FROM `ib_systemsettings` LIMIT 1";
$settings = $mysqli->query($ret)->fetch_object();
?>


<!doctype html>
<html lang="en" class="light-style layout-wide customizer-hide" dir="ltr"
      data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<?php include("components/head.php"); ?>

<body>
<div class="position-relative">
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner py-6 mx-4">
            <div class="card shadow-lg p-5" style="border-radius: 15px;">
                <!-- Logo -->
                <a href="../index.php">
                    <div class="app-brand justify-content-center mb-4 text-center">
                        <span class="app-brand-logo demo">
                            <img src="<?= htmlspecialchars($settings->logo ?? 'files/hospital_logo.jpg') ?>" style="width: 100px; height: 100px;">
                        </span>
                        <span class="app-brand-text demo text-heading fw-semibold" style="font-size: 1.5rem;">
                            <?= htmlspecialchars($settings->sys_name ?? 'Nurse Care') ?>
                        </span>
                    </div>
                </a>

                <div class="text-center mb-4">
                    <h2 class="welcome-text">Welcome</h2>
                </div>

                <p class="text-center mb-5">Please sign in to your account</p>

                <?php if (!empty($err)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
                <?php endif; ?>

                <form method="post" class="mb-5">
                    <div class="form-floating form-floating-outline mb-4">
                        <input type="email" class="form-control" id="email" name="email"
                               placeholder="Enter your email" required />
                        <label for="email">Email</label>
                    </div>

                    <div class="mb-4">
                        <div class="form-password-toggle">
                            <div class="input-group input-group-merge">
                                <div class="form-floating form-floating-outline">
                                    <input type="password" id="password" class="form-control" name="password"
                                           placeholder="••••••••" required />
                                    <label for="password">Password</label>
                                </div>
                                <span class="input-group-text cursor-pointer">
                                    <i class="ri-eye-off-line ri-20px"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4 d-flex justify-content-between align-items-center">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" id="remember-me" />
                            <label class="form-check-label" for="remember-me">Remember Me</label>
                        </div>
                        <a href="forgot_password.php">
                            <span>Forgot Password?</span>
                        </a>
                    </div>

                    <div class="mb-4">
                        <button class="btn btn-primary d-grid w-100" name="login" type="submit">Login</button>
                    </div>
                </form>
            </div>

            <!-- Background Images -->
            <img src="../assets/img/nurse4.jpg" alt="left-decor" class="authentication-image-object-left d-none d-lg-block" />
            <img src="../assets/img/auth-basic-mask-light.png" class="authentication-image d-none d-lg-block"
                 height="172" alt="triangle-bg" />
            <img src="../assets/img/nurse4.jpg" alt="right-decor" class="authentication-image-object-right d-none d-lg-block" />
        </div>
    </div>
</div>

<?php include 'components/script.php'; ?>
</body>
</html>
