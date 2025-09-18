<?php include("conf/config.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>3Dollarweb | Contact Us</title>
  <link rel="icon" type="image/jpeg" href="client/files/hospital_logo.jpg">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css"/>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top shadow-sm">
  <div class="navbar-container mx-auto">
    <a class="navbar-brand fw-bold text-white" href="index.php">
      <i class="bi bi-ticket-perforated-fill me-1 text-primary"></i> 3Dollarweb
    </a>
    <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <i class="bi bi-list fs-1"></i>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-lg-center">
        <li class="nav-item px-2"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='index.php'?'active':'' ?>" href="index.php">Home</a></li>
        <li class="nav-item px-2"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='events.php'?'active':'' ?>" href="events.php">Events</a></li>
        <li class="nav-item px-2"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='about.php'?'active':'' ?>" href="about.php">About Us</a></li>
        <li class="nav-item px-2"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='contact.php'?'active':'' ?>" href="contact.php">Contact Us</a></li>
      </ul>
      <div class="d-flex ms-lg-3 mt-3 mt-lg-0">
        <a href="login.php" class="btn btn-outline-light me-2">Login</a>
        <a href="signup.php" class="btn btn-primary">Sign Up</a>
      </div>
    </div>
  </div>
</nav>

<!-- Contact Section -->
<div class="container my-5">
  <h1 class="section-title">Contact Us</h1>
  <p class="text-center mb-5">We’d love to hear from you. Reach out for inquiries, support, or custom event solutions.</p>

  <div class="row g-4">
    <!-- Contact Form -->
    <div class="col-lg-7">
      <div class="contact-box">
        <form id="contactForm" method="post">
          <div class="mb-3">
            <label for="fullname" class="form-label">Your Full Name</label>
            <input type="text" class="form-control" id="fullname" name="fullname" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Your Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <div class="mb-3">
            <label for="phone" class="form-label">Phone Number</label>
            <div class="input-group">
              <select class="form-select" style="max-width: 30%;" name="country_code">
                <option value="+254" selected>Kenya +254</option>
                <option value="+255">Tanzania +255</option>
                <option value="+256">Uganda +256</option>
                <option value="+1">USA +1</option>
                <option value="+44">UK +44</option>
              </select>
              <input type="tel" class="form-control" id="phone" name="phone" placeholder="Phone number" required>
            </div>
          </div>
          <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
          </div>
          <button type="submit" class="btn btn-primary w-100">Send Message</button>
        </form>
      </div>
    </div>

    <!-- Contact Info -->
    <div class="col-lg-5">
      <div class="contact-info">
        <h5>Get in Touch</h5>
        <p><i class="bi bi-telephone"></i> <strong>Call us:</strong> +254 798 045 221</p>
        <p><i class="bi bi-envelope"></i> <strong>Email:</strong> info@3dollarweb.co.ke</p>
        <p><i class="bi bi-geo-alt"></i> <strong>Address:</strong><br>4th Floor, Kalson Towers,<br>Kisumu, Kenya</p>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<?php include("footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.getElementById("contactForm").addEventListener("submit", function(e){
  e.preventDefault();
  let formData = new FormData(this);

  fetch("send_message.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    if(data.status === "success"){
      Swal.fire({
        toast: true,
        icon: 'success',
        title: data.message,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000
      });
      document.getElementById("contactForm").reset();
    } else {
      Swal.fire({
        toast: true,
        icon: 'error',
        title: data.message,
        position: 'top-end',
        showConfirmButton: false,
        timer: 4000
      });
    }
  });
});
</script>
</body>
</html>
