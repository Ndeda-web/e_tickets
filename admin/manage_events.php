<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

$admin_id = $_SESSION['admin_id'];

$update_mode = false;
$update_data = [];

// Fetch clients from ib_admin
$clients = [];
$cresult = $mysqli->query("SELECT admin_id, name, email FROM ib_admin ORDER BY name ASC");
if ($cresult) {
  while ($row = $cresult->fetch_assoc()) {
    $clients[] = $row;
  }
}

// Load event by ID
if (isset($_POST['load_event'])) {
  $id = intval($_POST['search_id']);
  $stmt = $mysqli->prepare("SELECT * FROM events WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $result = $stmt->get_result();
  if ($result && $result->num_rows > 0) {
    $update_data = $result->fetch_assoc();
    $update_mode = true;
  } else {
    $err = "No event found with that ID.";
  }
}

// Create new event
if (isset($_POST['create_event'])) {
  $title = $_POST['title'];
  $location = $_POST['location'];
  $event_date = $_POST['event_date'];
  $event_time = $_POST['event_time'];
  $organized_by = $_POST['organized_by'];
  $description = $_POST['description'];
  $client_id = intval($_POST['client_id']);
  $channel_id = $_POST['channel_id']; // NEW FIELD

  // Upload banner
  $banner = null;
  if (!empty($_FILES['banner']['name'])) {
    $targetDir = "uploads/events/";
    if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);
    $banner = $targetDir . time() . "_" . basename($_FILES["banner"]["name"]);
    move_uploaded_file($_FILES["banner"]["tmp_name"], $banner);
  }

  $stmt = $mysqli->prepare("INSERT INTO events (title, location, event_date, event_time, organized_by, description, banner, client_id, channel_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("sssssssis", $title, $location, $event_date, $event_time, $organized_by, $description, $banner, $client_id, $channel_id);
  $stmt->execute();

  $success = "Event created successfully.";
}

// Update existing event
if (isset($_POST['update_event'])) {
  $id = intval($_POST['id']);
  $title = $_POST['title'];
  $location = $_POST['location'];
  $event_date = $_POST['event_date'];
  $event_time = $_POST['event_time'];
  $organized_by = $_POST['organized_by'];
  $description = $_POST['description'];
  $client_id = intval($_POST['client_id']);
  $channel_id = $_POST['channel_id']; // NEW FIELD

  // Handle banner
  $banner = null;
  if (!empty($_FILES['banner']['name'])) {
    $targetDir = "uploads/events/";
    if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);
    $banner = $targetDir . time() . "_" . basename($_FILES["banner"]["name"]);
    move_uploaded_file($_FILES["banner"]["tmp_name"], $banner);
  } else {
    // Keep old banner
    $stmt = $mysqli->prepare("SELECT banner FROM events WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $banner = $stmt->get_result()->fetch_assoc()['banner'];
  }

  $stmt = $mysqli->prepare("UPDATE events SET title=?, location=?, event_date=?, event_time=?, organized_by=?, description=?, banner=?, client_id=?, channel_id=? WHERE id=?");
  $stmt->bind_param("sssssssisi", $title, $location, $event_date, $event_time, $organized_by, $description, $banner, $client_id, $channel_id, $id);
  $stmt->execute();

  $success = "Event updated successfully.";

  // Reload event into form
  $stmt = $mysqli->prepare("SELECT * FROM events WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $update_data = $stmt->get_result()->fetch_assoc();
  $update_mode = true;
}
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr" data-theme="theme-default">
<?php include("components/head.php"); ?>

<body>
<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">

    <!-- Sidebar -->
    <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
      <?php include 'components/app_brand.php'; ?>
      <div class="menu-inner-shadow"></div>
      <?php include 'components/side_bar.php'; ?>
    </aside>

    <!-- Main Page -->
    <div class="layout-page">
      <?php include 'components/nav_bar.php'; ?>

      <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
          <div class="row">
            <div class="col-xl">
              <div class="card mb-6">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0">Add / Update Events</h5>
                </div>

                <div class="card-body">

                  <!-- Main Form for Add / Update -->
                  <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $update_data['id'] ?? '' ?>">

                    <div class="row g-4">
                      <!-- Title -->
                      <div class="col-md-6">
                        <div class="form-floating">
                          <input type="text" class="form-control" name="title" value="<?= $update_data['title'] ?? '' ?>" required />
                          <label>Event Title</label>
                        </div>
                      </div>

                      <!-- Location -->
                      <div class="col-md-6">
                        <div class="form-floating">
                          <input type="text" class="form-control" name="location" value="<?= $update_data['location'] ?? '' ?>" required />
                          <label>Location</label>
                        </div>
                      </div>

                      <!-- Date -->
                      <div class="col-md-6">
                        <div class="form-floating">
                          <input type="date" class="form-control" name="event_date" value="<?= $update_data['event_date'] ?? '' ?>" required />
                          <label>Event Date</label>
                        </div>
                      </div>

                      <!-- Time -->
                      <div class="col-md-6">
                        <div class="form-floating">
                          <input type="time" class="form-control" name="event_time" value="<?= $update_data['event_time'] ?? '' ?>" required />
                          <label>Event Time</label>
                        </div>
                      </div>

                      <!-- Organized By -->
                      <div class="col-md-6">
                        <div class="form-floating">
                          <input type="text" class="form-control" name="organized_by" value="<?= $update_data['organized_by'] ?? '' ?>" required />
                          <label>Organized By</label>
                        </div>
                      </div>

                      <!-- Client (Dropdown) -->
                      <div class="col-md-6">
                        <div class="form-floating">
                          <select class="form-select" name="client_id" required>
                            <option value="">-- Select Client --</option>
                            <?php foreach ($clients as $c): ?>
                              <option value="<?= $c['admin_id'] ?>" 
                                <?= (isset($update_data['client_id']) && $update_data['client_id'] == $c['admin_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['name']) ?> (<?= htmlspecialchars($c['email']) ?>)
                              </option>
                            <?php endforeach; ?>
                          </select>
                          <label>Client</label>
                        </div>
                      </div>

                      <!-- Channel ID -->
                      <div class="col-md-6">
                        <div class="form-floating">
                          <input type="text" class="form-control" name="channel_id" value="<?= $update_data['channel_id'] ?? '' ?>" required />
                          <label>Channel ID</label>
                        </div>
                      </div>

                      <!-- Banner Upload -->
                      <div class="col-md-12">
                        <label class="form-label">Event Banner</label>
                        <input type="file" class="form-control" name="banner" accept="image/*" />
                        <?php if (!empty($update_data['banner'])): ?>
                          <img src="<?= $update_data['banner'] ?>" alt="Event Banner" class="mt-2" width="150">
                        <?php endif; ?>
                      </div>

                      <!-- Description -->
                      <div class="col-md-12">
                        <div class="form-floating">
                          <textarea class="form-control" name="description" style="height:100px"><?= $update_data['description'] ?? '' ?></textarea>
                          <label>Description</label>
                        </div>
                      </div>
                    </div>

                    <!-- Actions (Main form) -->
                    <div class="mt-4 d-flex gap-2 flex-wrap">
                      <button type="submit" name="create_event" class="btn btn-primary">Add Event</button>
                      <?php if ($update_mode): ?>
                        <button type="submit" name="update_event" class="btn btn-success">Update Event</button>
                      <?php endif; ?>
                    </div>
                  </form>

                  <!-- Separate Form for Loading Event -->
                  <form method="POST" class="d-flex gap-2 mt-3">
                    <input type="number" name="search_id" placeholder="Search by ID" class="form-control w-auto" required />
                    <button type="submit" name="load_event" class="btn btn-secondary">Load Event</button>
                  </form>

                </div>

              </div>
            </div>
          </div>
        </div>
        <div class="content-backdrop fade"></div>
      </div>
    </div>
  </div>
</div>

<div class="layout-overlay layout-menu-toggle"></div>
<?php include 'components/script.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($success)): ?>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({ icon: 'success', title: 'Success', text: '<?= $success ?>' });
  });
</script>
<?php elseif (isset($err)): ?>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({ icon: 'error', title: 'Error', text: '<?= $err ?>' });
  });
</script>
<?php endif; ?>
</body>
</html>
