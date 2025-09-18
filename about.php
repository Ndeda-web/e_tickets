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
  <link rel="stylesheet" href="styles.css"/>
  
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
