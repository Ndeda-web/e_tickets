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

// Load ticket type
if (isset($_POST['load_ticket'])) {
    $id = intval($_POST['search_id']);
    $stmt = $mysqli->prepare("SELECT * FROM ticket_types WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $update_data = $result->fetch_assoc();
        $update_mode = true;
    } else {
        $err = "No ticket type found with that ID.";
    }
}

// Create / Update ticket type
if (isset($_POST['create_ticket']) || isset($_POST['update_ticket'])) {
    $id = $_POST['id'] ?? null;
    $ticket_name = $_POST['ticket_name'];
    $ticket_code = $_POST['ticket_code'];
    $ticket_description = $_POST['ticket_description'];

    // Check for duplicate ticket_code
    if (isset($_POST['create_ticket'])) {
        $stmt = $mysqli->prepare("SELECT id FROM ticket_types WHERE ticket_code=? LIMIT 1");
        $stmt->bind_param("s", $ticket_code);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $err = "Ticket code already exists. Please use a different code.";
        } else {
            $stmt = $mysqli->prepare("INSERT INTO ticket_types (ticket_name, ticket_code, ticket_description) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $ticket_name, $ticket_code, $ticket_description);
            $stmt->execute();
            $success = "Ticket type created successfully.";
        }
    }

    if (isset($_POST['update_ticket'])) {
        // Ensure no other record has the same ticket_code
        $stmt = $mysqli->prepare("SELECT id FROM ticket_types WHERE ticket_code=? AND id!=? LIMIT 1");
        $stmt->bind_param("si", $ticket_code, $id);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $err = "Ticket code already exists. Please use a different code.";
        } else {
            $stmt = $mysqli->prepare("UPDATE ticket_types SET ticket_name=?, ticket_code=?, ticket_description=? WHERE id=?");
            $stmt->bind_param("sssi", $ticket_name, $ticket_code, $ticket_description, $id);
            $stmt->execute();
            $success = "Ticket type updated successfully.";
        }
    }
}
?>

<!doctype html>
<html lang="en">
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
                  <h5 class="mb-0">Add / Update Ticket Types</h5>
                </div>

                <div class="card-body">
                  <form method="POST">
                    <input type="hidden" name="id" value="<?= $update_data['id'] ?? '' ?>">

                    <div class="row g-4">
                      <!-- Ticket Name -->
                      <div class="col-md-6">
                        <div class="form-floating">
                          <input type="text" class="form-control" name="ticket_name" value="<?= $update_data['ticket_name'] ?? '' ?>" required />
                          <label>Ticket Name</label>
                        </div>
                      </div>

                      <!-- Ticket Code -->
                      <div class="col-md-6">
                        <div class="form-floating">
                          <input type="text" class="form-control" name="ticket_code" value="<?= $update_data['ticket_code'] ?? '' ?>" required />
                          <label>Ticket Code</label>
                        </div>
                      </div>

                      <!-- Ticket Description -->
                      <div class="col-md-12">
                        <div class="form-floating">
                          <textarea class="form-control" name="ticket_description" style="height:100px"><?= $update_data['ticket_description'] ?? '' ?></textarea>
                          <label>Ticket Description</label>
                        </div>
                      </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-4 d-flex gap-2 flex-wrap">
                      <button type="submit" name="create_ticket" class="btn btn-primary">Add Ticket Type</button>
                      <input type="number" name="search_id" placeholder="Search by ID" class="form-control w-auto" />
                      <button type="submit" name="load_ticket" class="btn btn-secondary">Load Ticket Type</button>
                      <?php if ($update_mode): ?>
                        <button type="submit" name="update_ticket" class="btn btn-success">Update Ticket Type</button>
                      <?php endif; ?>
                    </div>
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
  Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'success',
    title: '<?= $success ?>',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true
  });
});
</script>
<?php elseif (isset($err)): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'error',
    title: '<?= $err ?>',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true
  });
});
</script>
<?php endif; ?>
</body>
</html>
