<?php
include("conf/config.php");
session_start();

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $mysqli->prepare("SELECT id, password FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    if ($res && password_verify($password, $res['password'])) {
        $_SESSION['user_id'] = $res['id'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Login | 3Dollarweb</title>
  <link rel="icon" href="client/files/hospital_logo.jpg" type="image/jpeg">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f4f6f9;
      color: #222;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
    }
    .login-box {
      background: #fff;
      padding: 35px;
      border-radius: 20px;
      box-shadow: 0 6px 25px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 420px;
    }
    .login-box h1 {
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem;
      font-weight: 700;
      text-align: center;
      margin-bottom: 10px;
      color: #0d1b2a;
    }
    .login-box p {
      text-align: center;
      margin-bottom: 25px;
      color: #666;
    }
    .btn-login {
      background: linear-gradient(90deg, #0d6efd, #6610f2);
      border: none;
      color: #fff;
      font-weight: 500;
      padding: 12px;
      border-radius: 10px;
    }
    .btn-login:hover {
      opacity: 0.9;
    }
    .btn-reset {
      background: #f8f9fa;
      border: 1px solid #ddd;
      color: #0d6efd;
      font-weight: 500;
      padding: 10px;
      border-radius: 10px;
    }
    .btn-reset:hover {
      background: #e9ecef;
    }
    .form-label { font-weight: 500; }
  </style>
</head>
<body>

<div class="login-box">
  <h1>Login</h1>
  <p>Welcome back! Please log in to continue.</p>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="mb-3">
      <label for="email" class="form-label">Email Address</label>
      <input id="email" type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input id="password" type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-login w-100">Login</button>
  </form>

  <!-- Reset password button -->
  <div class="text-center mt-3">
    <a href="reset_password.php" class="btn btn-reset w-100">Forgot Password?</a>
  </div>

  <div class="text-center mt-3">
    <small>Don't have an account? <a href="signup.php">Sign Up</a></small>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
