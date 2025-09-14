<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$client_id = $_SESSION['client_id'];

// Get nurse name and ward
$stmt = $mysqli->prepare("SELECT name, ward FROM ib_clients WHERE client_id = ?");
$stmt->bind_param('i', $client_id);
$stmt->execute();
$stmt->bind_result($nurse_name, $ward);
$stmt->fetch();
$stmt->close();

// Get greeting
date_default_timezone_set("Africa/Nairobi");
$hour = date("H");
$greeting = ($hour < 12) ? "Good Morning" : (($hour < 17) ? "Good Afternoon" : "Good Evening");
?>
<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr"
  data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template-free"
  data-style="light">

<head>
  <?php include("components/head.php"); ?>
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">

  <style>
    .nurse-name {
      font-family: 'Pacifico', cursive;
      font-size: 2rem;
      color: #0d47a1;
    }

    .motto {
      font-style: italic;
      color: #fff3cd;
      font-size: 0.95rem;
      background-color: rgba(255, 255, 255, 0.15);
      padding: 4px 10px;
      border-radius: 10px;
      margin-left: 15px;
    }

    .layout-container,
    .layout-page,
    .content-wrapper {
      position: relative;
      z-index: 1;
    }

    .layout-menu {
      position: relative;
      z-index: 1001;
      background-color: #ffffff !important;
    }

    .layout-overlay {
      z-index: 1000;
      pointer-events: none;
    }

    .layout-menu .menu-inner,
    .layout-menu .menu-inner .menu-item,
    .layout-menu .menu-inner .menu-item > a {
      background-color: #ffffff !important;
      color: #212529 !important;
    }

    .layout-menu .menu-inner .menu-item:hover > a {
      background-color: #f7f7f7 !important;
      color: #0d47a1 !important;
    }

    .layout-menu .menu-inner .menu-item.active > a {
      background-color: #ffffff !important;
      font-weight: bold;
      border-left: 3px solid #0d47a1;
      color: #0d47a1 !important;
    }
  </style>
</head>

<body>
  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
      <!-- Sidebar -->
      <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
        <?php include 'components/app_brand.php'; ?>
        <div class="menu-inner-shadow"></div>
        <?php include 'components/side_bar.php'; ?>
      </aside>
      <!-- /Sidebar -->

      <!-- Page Container -->
      <div class="layout-page">
        <!-- Navbar -->
        <?php include 'components/nav_bar.php'; ?>

        <!-- Main Content -->
        <div class="content-wrapper">
          <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row gy-6">

              <!-- Greeting & Quote Card -->
              <div class="col-lg-12">
                <div class="card h-100 shadow-sm">
                  <div class="card-header d-flex justify-content-between align-items-center bg-info text-white">
                    <div class="d-flex align-items-center w-100 justify-content-between">
                      <h5 class="card-title m-0 d-flex align-items-center">
                        <span class="motto ms-3">Motto: Excellent Clinical Outcomes</span>
                      </h5>
                      <!-- Optional icon removed -->
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="text-center py-4">
                      <h3><?= $greeting ?>, <span class="nurse-name"><?= htmlspecialchars($nurse_name); ?></span> 👩‍⚕️</h3>
                      <p id="quote-text" class="lead mt-3">Loading quote...</p>
                      <p id="quote-author" class="text-muted">—</p>
                    </div>
                  </div>
                </div>
              </div>
              <!-- /Greeting & Quote Card -->

            </div>
          </div>
          <div class="content-backdrop fade"></div>
        </div>
        <!-- /Content Wrapper -->
      </div>
      <!-- /Page Container -->
    </div>

    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>
  </div>

  <!-- Scripts -->
  <?php include 'components/script.php'; ?>

  <script>
    async function fetchQuote() {
      try {
        const res = await fetch('quote_api.php');
        const data = await res.json();
        document.getElementById('quote-text').textContent = `“${data.q}”`;
        document.getElementById('quote-author').textContent = `— ${data.a}`;
      } catch (error) {
        document.getElementById('quote-text').textContent = "“Be the nurse you would want as a patient.”";
        document.getElementById('quote-author').textContent = "— NurseCare Bot";
      }
    }

    fetchQuote(); // Initial fetch
    setInterval(fetchQuote, 30000); // Refresh every 30 seconds
  </script>
</body>
</html>
