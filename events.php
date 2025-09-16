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
  <style>
    body { font-family: 'Poppins', sans-serif; background: #f4f6f9; color: #222; }
    .hero { background: linear-gradient(135deg, #0d6efd, #6610f2); color: #fff; text-align: center; padding: 80px 20px; margin-bottom: 50px; border-radius: 0 0 40px 40px; }
    .hero h1 { font-family: 'Playfair Display', serif; font-size: 2.8rem; margin-bottom: 15px; }
    .section-title { font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 700; text-align: center; margin-bottom: 30px; color: #0d1b2a; }
    .event-card { border-radius: 20px; background: #fff; overflow: hidden; display: flex; flex-direction: column; box-shadow: 0 6px 20px rgba(0,0,0,0.08); transition: transform 0.3s ease, box-shadow 0.3s ease; position: relative; }
    .event-card:hover { transform: translateY(-8px); box-shadow: 0 12px 30px rgba(0,0,0,0.15); }
    .event-banner { width: 100%; height: 220px; object-fit: cover; }
    .event-date-badge { position: absolute; top: 12px; left: 12px; background: #0d6efd; color: #fff; font-weight: 600; padding: 6px 12px; border-radius: 12px; font-size: 0.9rem; box-shadow: 0 2px 6px rgba(0,0,0,0.2); }
    .share-btn { position: absolute; top: 12px; right: 12px; background: #fff; border: none; border-radius: 50%; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 6px rgba(0,0,0,0.15); cursor: pointer; }
    .event-body { padding: 15px; flex-grow: 1; display: flex; flex-direction: column; }
    .event-body h5 { font-weight: 700; font-size: 1.1rem; margin-bottom: 6px; color: #0d1b2a; }
    .event-body .organized { font-size: 0.85rem; color: #444; margin-bottom: 6px; }
    .event-body .location { font-size: 0.85rem; color: #888; margin-bottom: 10px; }
    .buy-btn { background: linear-gradient(90deg, #0d6efd, #6610f2); color: #fff; border: none; border-radius: 10px; padding: 8px 16px; font-weight: 500; transition: 0.3s; width: 100%; text-align: center; margin-top: auto; }
    .buy-btn:hover { opacity: 0.9; }
  </style>
</head>
<body>

<!-- Navbar -->
<?php //include("navbar.php"); ?> 

<!-- Hero Section -->
<div class="hero">
  <h1>Discover All Events</h1>
  <p>Find exciting events ticketed by 3Dollarweb — concerts, fundraisers, conferences & more!</p>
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
