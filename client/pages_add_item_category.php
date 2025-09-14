<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Nairobi');
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

// ================== AJAX: Search Item Categories ==================
if (isset($_GET['search_items'])) {
    header('Content-Type: application/json');
    $term = $_GET['q'] ?? '';

    if (!empty($term)) {
        $stmt = $mysqli->prepare("SELECT id, name FROM items WHERE name LIKE CONCAT('%', ?, '%') ORDER BY name ASC LIMIT 10");
        $stmt->bind_param("s", $term);
        $stmt->execute();
        $result = $stmt->get_result();

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = ['id' => $row['id'], 'text' => $row['name']];
        }
        echo json_encode($items);
    } else {
        echo json_encode([]);
    }
    exit;
}

// ================== Handle Add Item Category ==================
if (isset($_POST['submit_item'])) {
    $item_name           = $_POST['item_name'] ?? '';
    $item_description    = $_POST['item_description'] ?? '';
    $item_code           = $_POST['item_code'] ?? '';
    $item_classification = $_POST['item_classification'] ?? '';
    $created_by          = $_SESSION['name'] ?? 'Unknown';
    $created_at          = date('Y-m-d H:i:s');

    // ✅ Check duplicate item code
    $check = $mysqli->prepare("SELECT COUNT(*) FROM items WHERE item_code = ?");
    $check->bind_param("s", $item_code);
    $check->execute();
    $check->bind_result($count);
    $check->fetch();
    $check->close();

    if ($count > 0) {
        $err = "Item with code '$item_code' already exists.";
    } else {
        $query = "INSERT INTO items (name, description, item_code, item_classification, created_by, created_at) 
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param(
            'ssssss',
            $item_name,
            $item_description,
            $item_code,
            $item_classification,
            $created_by,
            $created_at
        );

        if ($stmt->execute()) {
            $success = "Item category added successfully.";
        } else {
            $err = "Failed to add item category: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="en">
<?php include 'components/head.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<body>
<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">
    <aside id="layout-menu" class="layout-menu menu-vertical bg-menu-theme">
      <?php include 'components/app_brand.php'; ?>
      <div class="menu-inner-shadow"></div>
      <?php include 'components/side_bar.php'; ?>
    </aside>

    <div class="layout-page">
      <?php include 'components/nav_bar.php'; ?>
      <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
          <div class="row">
            <div class="col-xl-12">
              <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Add New Item Category</h5></div>
                <div class="card-body">
                  <?php if (isset($success) || isset($err)): ?>
                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                    <script>
                    document.addEventListener("DOMContentLoaded", function () {
                        Swal.fire({
                            icon: "<?php echo isset($success) ? 'success' : 'error'; ?>",
                            title: "<?php echo isset($success) ? 'Success' : 'Error'; ?>",
                            text: "<?php echo isset($success) ? $success : $err; ?>",
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true,
                            willClose: () => {
                                <?php if(isset($success)): ?>
                                    // Reload page to reset form and prevent duplicate submission
                                    window.location.href = window.location.href;
                                <?php endif; ?>
                            }
                        });
                    });
                    </script>
                  <?php endif; ?>

                  <form method="post">
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Item Name</label>
                        <input type="text" name="item_name" class="form-control" required>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Item Code</label>
                        <input type="text" name="item_code" class="form-control" required>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Item Classification</label>
                        <select name="item_classification" class="form-control" required>
                          <option value="">-- Select Classification --</option>
                          <option value="Assets">Assets</option>
                          <option value="Consumables">Consumables</option>
                          <option value="Intangibles">Intangibles</option>
                          <option value="Special Purpose Items">Special Purpose Items</option>
                        </select>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="item_description" class="form-control"></textarea>
                      </div>
                    </div>

                    <div class="d-flex justify-content-end">
                      <button type="submit" name="submit_item" class="btn btn-success px-4">Add Item Category</button>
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
    <div class="layout-overlay layout-menu-toggle"></div>
  </div>
</div>

<?php include 'components/script.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('#item_category').select2({
        placeholder: '-- Search Item Category --',
        ajax: {
            url: '?search_items=1',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { q: params.term };
            },
            processResults: function (data) {
                return { results: data };
            },
            cache: true
        }
    });
});
</script>
</body>
</html>
