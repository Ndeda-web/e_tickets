<?php 
include("conf/config.php");  

// Search & filter
$search = $_GET['search'] ?? '';
$search_sql = !empty($search) 
  ? "WHERE title LIKE '%".$mysqli->real_escape_string($search)."%' 
     OR location LIKE '%".$mysqli->real_escape_string($search)."%' 
     OR organized_by LIKE '%".$mysqli->real_escape_string($search)."%'" 
  : "";

// Fetch all events ordered by date
$events = [];
$result = $mysqli->query("SELECT * FROM events $search_sql ORDER BY event_date ASC");
while ($row = $result->fetch_assoc()) {   
  $events[] = $row; 
} 
?> 

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>All Events | 3Dollarweb</title>
  <link rel="icon" type="image/jpeg" href="client/files/hospital_logo.jpg">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet"/>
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

<!-- Hero Section -->
<div class="hero">
  <h1>Discover All Events</h1>
  <p>Find exciting events ticketed by 3Dollarweb — concerts, fundraisers, conferences & more!</p>
  <div class="hero-wave">
    <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path fill="#e0f7fa" fill-opacity="1" d="M0,64L48,69.3C96,75,192,85,288,80C384,75,480,53,576,53.3C672,53,768,75,864,80C960,85,1056,75,1152,69.3C1248,64,1344,64,1392,64L1440,64L1440,120L1392,120C1344,120,1248,120,1152,120C1056,120,960,120,864,120C768,120,672,120,576,120C480,120,384,120,288,120C192,120,96,120,48,120L0,120Z"></path>
    </svg>
  </div>
</div>

<!-- Search Bar -->
<div class="container mb-4">
  <form method="get" class="d-flex justify-content-center">
    <input type="text" name="search" class="form-control w-50 me-2" placeholder="Search by event name, location, organizer" value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
  </form>
</div>

<!-- Events Grid -->
<div class="container">
  <h2 class="section-title">All Events</h2>
  <div class="row g-4">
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
              <p class="organized"><i class="bi bi-person"></i> <?= htmlspecialchars($ev['organized_by']) ?></p>
              <p class="location"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($ev['location']) ?></p>
              <a href="event_details.php?id=<?= $ev['id'] ?>" class="btn buy-btn">View & Buy Tickets</a>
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
      <p class="text-center text-muted">No events available at the moment.</p>
    <?php endif; ?>
  </div>
</div>

<!-- Footer -->
<?php include("footer.php"); ?>  

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
