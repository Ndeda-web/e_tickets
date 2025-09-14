<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$admin_id = $_SESSION['admin_id'];

// Counts for Summary
$countQueries = [
  'ticketTypes'   => "SELECT COUNT(*) FROM ticket_types",
  'transactions'  => "SELECT SUM(amount) FROM eticket_transactions WHERE status = 'Completed'",
  'events'        => "SELECT COUNT(*) FROM events",
  'ticketsSold'   => "SELECT SUM(sold), SUM(quantity) FROM event_tickets WHERE deleted_at IS NULL"
];

$stats = [];
foreach ($countQueries as $key => $query) {
  $stmt = $mysqli->prepare($query);
  $stmt->execute();

  if ($key === 'ticketsSold') {
    $stmt->bind_result($sold, $quantity);
    $stmt->fetch();
    $stats[$key] = [
      'sold'      => (int)$sold,
      'quantity'  => (int)$quantity,
      'remaining' => (int)$quantity - (int)$sold
    ];
  } else {
    $stmt->bind_result($count);
    $stmt->fetch();
    $stats[$key] = (float) $count;
  }
  $stmt->close();
}

// Fetch ticket analytics data
$ticketAnalytics = [];
$query = "
  SELECT e.title, t.type, t.price, t.quantity, t.sold
  FROM event_tickets t
  JOIN events e ON e.id = t.event_id
  WHERE t.deleted_at IS NULL
";
$result = $mysqli->query($query);
while ($row = $result->fetch_assoc()) {
  $ticketAnalytics[] = $row;
}
?>
<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr" data-theme="theme-default">
<?php include("components/head.php"); ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
  .stat-card { border-radius: 20px; transition: 0.3s; color: #fff; position: relative; overflow: hidden; }
  .stat-card:hover { transform: translateY(-6px); box-shadow: 0 10px 28px rgba(0,0,0,0.18); }
  .stat-card::after { content: ""; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.15), transparent 70%); transform: rotate(25deg); opacity: 0; transition: opacity .4s; }
  .stat-card:hover::after { opacity: 1; }
  .icon-wrapper { width: 70px; height: 70px; margin: 0 auto 14px; display: flex; align-items: center; justify-content: center;
    border-radius: 18px; background: rgba(255,255,255,0.2); font-size: 2rem; color: #fff; box-shadow: inset 0 0 12px rgba(0,0,0,0.1); }
  .stat-title { font-size: 1rem; font-weight: 600; margin-bottom: 0.4rem; letter-spacing: 0.5px; text-transform: uppercase; opacity: 0.9; }
  .stat-value { font-size: 2.1rem; font-weight: 700; line-height: 1.3; }
  .stat-sub { font-size: 0.85rem; opacity: 0.95; margin-top: 2px; }
  .bg-gradient-blue    { background: linear-gradient(135deg, #4e73df, #224abe); }
  .bg-gradient-green   { background: linear-gradient(135deg, #1cc88a, #0e9d6e); }
  .bg-gradient-orange  { background: linear-gradient(135deg, #f6c23e, #dda20a); }
  .bg-gradient-purple  { background: linear-gradient(135deg, #6f42c1, #4b2a91); }
</style>

<body>
<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">
    <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
      <?php include 'components/app_brand.php'; ?>
      <?php include 'components/side_bar.php'; ?>
    </aside>

    <div class="layout-page">
      <?php include 'components/nav_bar.php'; ?>
      <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

          <!-- Page Header -->
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0"><i class="bi bi-speedometer2 me-2"></i> Dashboard Overview</h4>
          </div>

          <!-- Summary Cards -->
          <div class="row g-4 mb-4">
            <?php
              $summary = [
                ['title' => 'Ticket Types',   'count' => $stats['ticketTypes'], 'icon' => 'bi-ticket-perforated', 'bg' => 'bg-gradient-blue'],
                ['title' => 'Collections',    'count' => $stats['transactions'], 'icon' => 'bi-cash-stack', 'bg' => 'bg-gradient-green'],
                ['title' => 'Events',         'count' => $stats['events'], 'icon' => 'bi-calendar-event', 'bg' => 'bg-gradient-orange'],
                ['title' => 'Tickets Sold',   'count' => $stats['ticketsSold']['sold'], 'remaining' => $stats['ticketsSold']['remaining'], 'icon' => 'bi-collection', 'bg' => 'bg-gradient-purple']
              ];
              foreach ($summary as $item):
            ?>
            <div class="col-md-3 col-sm-6">
              <div class="card stat-card text-center p-4 h-100 <?= $item['bg'] ?>">
                <div class="icon-wrapper"><i class="bi <?= $item['icon'] ?>"></i></div>
                <div class="card-body p-2">
                  <div class="stat-title"><?= $item['title'] ?></div>
                  <div class="stat-value" data-value="<?= $item['count'] ?>" data-title="<?= $item['title'] ?>">
                    <?php if ($item['title'] === 'Collections'): ?>
                    <?php elseif ($item['title'] === 'Tickets Sold'): ?>
                      <div class="stat-sub">Sold: <span class="sold">0</span> | Remaining: <span class="remaining"><?= number_format($item['remaining']) ?></span></div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>

          <!-- Analytics Graph -->
          <div class="card mt-5">
            <div class="card-header">
              <h5 class="mb-0"><i class="bi bi-graph-up-arrow me-2"></i> Ticket Sales Analytics</h5>
            </div>
            <div class="card-body">
              <canvas id="ticketChart" height="120"></canvas>
            </div>
          </div>

        </div>
        <div class="content-backdrop fade"></div>
      </div>
    </div>
  </div>
  <div class="layout-overlay layout-menu-toggle"></div>
</div>

<?php include 'components/script.php'; ?>

<script>
document.addEventListener("DOMContentLoaded", () => {
  // Counter Animation
  const counters = document.querySelectorAll(".stat-value");
  counters.forEach(counter => {
    const endValue = parseFloat(counter.getAttribute("data-value"));
    const title = counter.getAttribute("data-title");
    let startValue = 0;
    const duration = 2000;
    const increment = endValue / (duration / 30);

    let timer = setInterval(() => {
      startValue += increment;
      if (startValue >= endValue) {
        startValue = endValue;
        clearInterval(timer);
      }
      if (title === "Collections") {
        counter.innerHTML = "KES " + startValue.toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});
      } else if (title === "Tickets Sold") {
        const sold = Math.floor(startValue);
        const remaining = "<?= number_format($stats['ticketsSold']['remaining']) ?>";
        counter.innerHTML = sold.toLocaleString() + '<div class="stat-sub">Sold: ' + sold.toLocaleString() + " | Remaining: " + remaining + "</div>";
      } else {
        counter.innerHTML = Math.floor(startValue).toLocaleString();
      }
    }, 30);
  });

  // Ticket Analytics Graph
  const ctx = document.getElementById('ticketChart').getContext('2d');
  const ticketData = <?= json_encode($ticketAnalytics) ?>;

  const labels = ticketData.map(row => row.title + " (" + row.type + ")");
  const soldData = ticketData.map(row => row.sold);
  const quantityData = ticketData.map(row => row.quantity);

  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [
        {
          label: 'Tickets Sold',
          data: soldData,
          backgroundColor: 'rgba(75, 192, 192, 0.7)'
        },
        {
          label: 'Tickets Available',
          data: quantityData.map((q, i) => q - soldData[i]),
          backgroundColor: 'rgba(255, 159, 64, 0.7)'
        }
      ]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'top' },
        tooltip: { mode: 'index', intersect: false }
      },
      scales: {
        x: { stacked: true },
        y: { stacked: true, beginAtZero: true }
      }
    }
  });
});
</script>
</body>
</html>
