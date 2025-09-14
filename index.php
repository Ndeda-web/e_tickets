<?php 
include("conf/config.php");  

// Fetch events
$events = [];
$result = $mysqli->query("SELECT * FROM events ORDER BY event_date ASC LIMIT 8");
while ($row = $result->fetch_assoc()) {   
  $events[] = $row; 
} 
?> 

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>3Dollarweb | Home</title>
  <link rel="icon" type="image/jpeg" href="client/files/hospital_logo.jpg">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <style>
    body { font-family: 'Poppins', sans-serif; background: #f4f6f9; color: #222; scroll-behavior: smooth; }
    .navbar { padding: 14px 0; }
    .navbar .nav-link {
      color: #fff !important;
      font-weight: 500;
      transition: 0.3s;
      position: relative;
    }
    .navbar .nav-link:hover,
    .navbar .nav-link.active {
      color: #0d6efd !important;
    }
    .navbar .nav-link.active::after {
      content: "";
      position: absolute;
      bottom: -6px;
      left: 0;
      width: 100%;
      height: 2px;
      background: #0d6efd;
      border-radius: 2px;
    }
    .hero { background: linear-gradient(135deg, #0d6efd, #6610f2); color: #fff; text-align: center; padding: 100px 20px; border-radius: 0 0 40px 40px; margin-bottom: 50px; font-family: 'Playfair Display', serif; position: relative; overflow: hidden; }
    .hero::after { content: ''; position: absolute; bottom: 0; left: 0; width: 100%; height: 80px; background: #f4f6f9; border-radius: 50% 50% 0 0; }
    .hero h1 { font-size: 3rem; font-weight: 700; margin-bottom: 15px; }
    .hero p { font-size: 1.2rem; opacity: 0.9; }
    .section-title { font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 700; text-align: center; margin-bottom: 40px; color: #0d1b2a; position: relative; }
    .section-title::after { content: ""; display: block; width: 80px; height: 4px; background: linear-gradient(90deg, #0d6efd, #6610f2); margin: 12px auto 0; border-radius: 2px; }
    .event-card { border-radius: 20px; background: #fff; overflow: hidden; display: flex; flex-direction: column; box-shadow: 0 6px 20px rgba(0,0,0,0.08); transition: transform 0.3s ease, box-shadow 0.3s ease; position: relative; }
    .event-card:hover { transform: translateY(-8px); box-shadow: 0 12px 30px rgba(0,0,0,0.15); }
    .event-banner { width: 100%; height: 220px; object-fit: cover; display: block; }
    .event-date-badge { position: absolute; top: 12px; left: 12px; background: #0d6efd; color: #fff; font-weight: 600; padding: 6px 12px; border-radius: 12px; font-size: 0.9rem; box-shadow: 0 2px 6px rgba(0,0,0,0.2); z-index: 5; }
    .share-btn { position: absolute; top: 12px; right: 12px; background: #fff; border: none; border-radius: 50%; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 6px rgba(0,0,0,0.15); z-index: 5; cursor: pointer; }
    .share-btn:hover { background: #f4f6f9; }
    .event-body { padding: 15px; flex-grow: 1; display: flex; flex-direction: column; }
    .event-body h5 { font-weight: 700; font-size: 1.1rem; margin-bottom: 6px; color: #0d1b2a; }
    .event-body .organized { font-size: 0.85rem; color: #444; margin-bottom: 6px; }
    .event-body .location { font-size: 0.85rem; color: #888; margin-bottom: 10px; }
    .buy-btn { background: linear-gradient(90deg, #0d6efd, #6610f2); color: #fff; border: none; border-radius: 10px; padding: 8px 16px; font-weight: 500; transition: 0.3s; width: 100%; text-align: center; margin-top: auto; }
    .buy-btn:hover { opacity: 0.9; }
    @media (max-width: 768px) { .hero h1 { font-size: 2.2rem; } .hero p { font-size: 1rem; } }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top shadow-sm" style="background:#0d1b2a;">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand fw-bold text-white" href="index.php">
      <i class="bi bi-ticket-perforated-fill me-1 text-primary"></i> 3Dollarweb
    </a>

    <!-- Mobile Toggle -->
    <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <i class="bi bi-list fs-1"></i>
    </button>

    <!-- Menu Links -->
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-lg-center">
        <li class="nav-item px-2">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='index.php'?'active':'' ?>" href="index.php">Home</a>
        </li>
        <li class="nav-item px-2">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='events.php'?'active':'' ?>" href="events.php">Events</a>
        </li>
        <li class="nav-item px-2">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='about.php'?'active':'' ?>" href="about.php">About Us</a>
        </li>
        <li class="nav-item px-2">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='contact.php'?'active':'' ?>" href="contact.php">Contact Us</a>
        </li>
      </ul>

      <!-- Right-side CTA buttons -->
      <div class="d-flex ms-lg-3 mt-3 mt-lg-0">
        <a href="login.php" class="btn btn-outline-light me-2">Login</a>
        <a href="signup.php" class="btn btn-primary">Sign Up</a>
      </div>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<div class="hero">
  <h1>Welcome to 3Dollarweb Companys</h1>
  <p>3Dollarweb is an event offering seamless solutions for users to create, manage events & buy tickets with ease.</p>
</div>

<!-- Events Section -->
<div class="container">
  <h2 class="section-title">Events Ticketed by 3Dollarweb</h2>
  <div id="events" class="row g-4">
    <?php if (!empty($events)): ?>
      <?php foreach ($events as $ev): ?>
        <?php 
          $eventDate = date("d M", strtotime($ev['event_date'])); 
          $bannerPath = !empty($ev['banner']) ? "admin/" . $ev['banner'] : "client/files/default_event.jpg";
          $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
          $domain   = $_SERVER['HTTP_HOST'];
          $eventUrl = $protocol . $domain . "/event_details.php?id=" . $ev['id'];
        ?>
        <div class="col-12 col-sm-6 col-lg-3 d-flex">
          <div class="event-card w-100 h-100">
            <div class="event-date-badge"><?= $eventDate ?></div>
            <button class="share-btn" data-bs-toggle="modal" data-bs-target="#shareModal<?= $ev['id'] ?>"><i class="bi bi-share"></i></button>
            <img src="<?= htmlspecialchars($bannerPath) ?>" alt="Event Banner" class="event-banner">
            <div class="event-body">
              <h5><?= htmlspecialchars($ev['title']) ?></h5>
              <p class="organized"><i class="bi bi-person"></i> Organized by: <?= htmlspecialchars($ev['organized_by']) ?></p>
              <p class="location"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($ev['location']) ?></p>
              <a href="event_details.php?id=<?= $ev['id'] ?>" class="btn buy-btn">Buy Tickets</a>
            </div>
          </div>
        </div>

        <!-- Share Modal -->
        <div class="modal fade" id="shareModal<?= $ev['id'] ?>" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-4 text-center">
              <h5 class="mb-3">Share this event</h5>
              <div class="d-flex justify-content-center gap-3">
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($eventUrl) ?>" target="_blank" class="btn btn-outline-primary"><i class="bi bi-facebook"></i></a>
                <a href="https://twitter.com/intent/tweet?url=<?= urlencode($eventUrl) ?>&text=<?= urlencode($ev['title']) ?>" target="_blank" class="btn btn-outline-info"><i class="bi bi-twitter"></i></a>
                <a href="https://wa.me/?text=<?= urlencode($ev['title'] . ' - ' . $eventUrl) ?>" target="_blank" class="btn btn-outline-success"><i class="bi bi-whatsapp"></i></a>
                <button class="btn btn-outline-secondary" onclick="navigator.clipboard.writeText('<?= $eventUrl ?>'); alert('Event link copied!');"><i class="bi bi-link-45deg"></i></button>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="text-center text-muted">No upcoming events available.</p>
    <?php endif; ?>
  </div>
</div>

<!-- Footer -->
<?php include("footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
