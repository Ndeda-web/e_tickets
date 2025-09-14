<?php include("conf/config.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>3Dollarweb | About Us</title>
  <link rel="icon" type="image/jpeg" href="client/files/hospital_logo.jpg">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; background: #f4f6f9; color: #222; scroll-behavior: smooth; }
    .navbar { padding: 14px 0; }
    .navbar .nav-link { color: #fff !important; font-weight: 500; transition: 0.3s; position: relative; }
    .navbar .nav-link:hover, .navbar .nav-link.active { color: #0d6efd !important; }
    .navbar .nav-link.active::after { content: ""; position: absolute; bottom: -6px; left: 0; width: 100%; height: 2px; background: #0d6efd; border-radius: 2px; }
    .section-title { font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 700; text-align: center; margin-bottom: 20px; color: #0d1b2a; position: relative; }
    .section-title::after { content: ""; display: block; width: 80px; height: 4px; background: linear-gradient(90deg, #0d6efd, #6610f2); margin: 12px auto 0; border-radius: 2px; }
    .about-box { background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 6px 20px rgba(0,0,0,0.08); }
    .about-box p { margin-bottom: 15px; line-height: 1.8; }
    .values { margin-top: 30px; }
    .values .card { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); transition: 0.3s; }
    .values .card:hover { transform: translateY(-5px); }
    .values .icon { font-size: 2.5rem; color: #0d6efd; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top shadow-sm" style="background:#0d1b2a;">
  <div class="container">
    <a class="navbar-brand fw-bold text-white" href="index.php">
      <i class="bi bi-ticket-perforated-fill me-1 text-primary"></i> 3Dollarweb
    </a>
    <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <i class="bi bi-list fs-1"></i>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-lg-center">
        <li class="nav-item px-2"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item px-2"><a class="nav-link" href="events.php">Events</a></li>
        <li class="nav-item px-2"><a class="nav-link active" href="about.php">About Us</a></li>
        <li class="nav-item px-2"><a class="nav-link" href="contact.php">Contact Us</a></li>
      </ul>
      <div class="d-flex ms-lg-3 mt-3 mt-lg-0">
        <a href="login.php" class="btn btn-outline-light me-2">Login</a>
        <a href="signup.php" class="btn btn-primary">Sign Up</a>
      </div>
    </div>
  </div>
</nav>

<!-- About Section -->
<div class="container my-5">
  <h1 class="section-title">About Us</h1>
  <div class="about-box">
    <p>
      At <strong>3Dollarweb</strong>, we are passionate about transforming how events are discovered, managed, and experienced. 
      We provide a powerful, secure, and user-friendly platform that connects event organizers with audiences across Kenya and beyond.
    </p>
    <p>
      Our mission is simple: to make event management seamless and accessible while ensuring organizers and attendees enjoy a smooth digital experience. 
      From concerts and conferences to community gatherings, we make it easy to host and attend events stress-free.
    </p>
    <p>
      With cutting-edge technology and dedicated customer support, 3Dollarweb continues to empower communities through reliable ticketing and innovative event solutions.
    </p>
  </div>

  <!-- Core Values -->
  <div class="values">
    <div class="row g-4 mt-4">
      <div class="col-md-4">
        <div class="card text-center p-4 h-100">
          <div class="icon mb-3"><i class="bi bi-shield-check"></i></div>
          <h5>Reliability</h5>
          <p>Secure and dependable solutions that event organizers and attendees can trust.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-center p-4 h-100">
          <div class="icon mb-3"><i class="bi bi-lightbulb"></i></div>
          <h5>Innovation</h5>
          <p>We constantly innovate to deliver modern event management tools and experiences.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-center p-4 h-100">
          <div class="icon mb-3"><i class="bi bi-people"></i></div>
          <h5>Community</h5>
          <p>Connecting people and empowering communities through engaging events.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<?php include("footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
