<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_SERVER['CONTENT_TYPE']) &&
    strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false
) {
    $rawInput = file_get_contents('php://input');
    $data = json_decode($rawInput, true);

    if (!is_array($data) || !isset($data['name']) || trim($data['name']) === '') {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON input or missing category name.']);
        exit;
    }

    $categoryName = trim($data['name']);

    $stmt = $mysqli->prepare("SELECT id FROM service_categories WHERE name = ?");
    $stmt->bind_param('s', $categoryName);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Category already exists.']);
        exit;
    }
    $stmt->close();

    $insert = $mysqli->prepare("INSERT INTO service_categories (name) VALUES (?)");
    $insert->bind_param('s', $categoryName);
    if ($insert->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to insert category.']);
    }
    exit;
}

// ✅ Handle regular form actions
$admin_id = $_SESSION['admin_id'];
$update_mode = false;
$update_data = [];

$formAction = $_POST['formAction'] ?? '';

if ($formAction === 'load') {
    $search_code = strtoupper(trim($_POST['search_code']));
    $stmt = $mysqli->prepare("SELECT name, category, description, code, cost FROM theatre_services WHERE UPPER(code) = ?");
    $stmt->bind_param("s", $search_code);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $update_data = $result->fetch_assoc();
        $update_mode = true;
    } else {
        $err = "No service found with the given code.";
    }
}

if ($formAction === 'create') {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $code = strtoupper(trim($_POST['code']));
    $cost = floatval($_POST['cost']);
    $description = $_POST['description'];

    $check_stmt = $mysqli->prepare("SELECT * FROM theatre_services WHERE UPPER(code) = ?");
    $check_stmt->bind_param('s', $code);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    if ($check_result->num_rows > 0) {
        $err = "A service with this code already exists.";
    } else {
        $stmt = $mysqli->prepare("INSERT INTO theatre_services (name, category, code, cost, description) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssds', $name, $category, $code, $cost, $description);
        if ($stmt->execute()) {
            $success = "Service added successfully.";
        } else {
            $err = "Database error: " . $mysqli->error;
        }
    }
}

if ($formAction === 'update') {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $code = strtoupper(trim($_POST['code']));
    $cost = floatval($_POST['cost']);
    $description = $_POST['description'];

    $stmt = $mysqli->prepare("UPDATE theatre_services SET name = ?, category = ?, cost = ?, description = ? WHERE code = ?");
    $stmt->bind_param('ssdss', $name, $category, $cost, $description, $code);
    if ($stmt->execute()) {
        $success = "Service updated successfully.";
    } else {
        $err = "Failed to update service.";
    }
}
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed layout-compact">
<?php include("components/head.php"); ?>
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
          <div class="card mb-4">
            <div class="card-header"><h5>Add / Update Theatre or Implant Service</h5></div>
            <div class="card-body">
              <form id="serviceForm" method="POST">
                <input type="hidden" id="formAction" name="formAction" value="">

                <div class="row g-4">
                  <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                      <input class="form-control" type="text" name="name" value="<?= $update_data['name'] ?? '' ?>" required />
                      <label>Service Name</label>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                      <select class="form-select" name="category" required>
                        <option value="" disabled <?= empty($update_data['category']) ? 'selected' : '' ?>>Select Category</option>
                        <?php
                        $cat_stmt = $mysqli->query("SELECT name FROM service_categories ORDER BY name ASC");
                        while ($row = $cat_stmt->fetch_assoc()) {
                          $cat = $row['name'];
                          $selected = (isset($update_data['category']) && $update_data['category'] === $cat) ? 'selected' : '';
                          echo "<option value=\"$cat\" $selected>$cat</option>";
                        }
                        ?>
                      </select>
                      <label>Service Category</label>
                      <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" id="missingCategoryCheckbox">
                        <label class="form-check-label" for="missingCategoryCheckbox">My category is missing</label>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                      <input class="form-control" type="text" name="code" value="<?= $update_data['code'] ?? '' ?>" required />
                      <label>Unique Service Code</label>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                      <input class="form-control" type="number" step="0.01" name="cost" value="<?= $update_data['cost'] ?? '' ?>" required />
                      <label>Cost (KES)</label>
                    </div>
                  </div>

                  <div class="col-12">
                    <div class="form-floating form-floating-outline">
                      <textarea class="form-control" name="description"><?= $update_data['description'] ?? '' ?></textarea>
                      <label>Description</label>
                    </div>
                  </div>
                </div>

                <div class="mt-4 d-flex flex-wrap gap-2 align-items-center">
                  <button type="button" class="btn btn-primary" onclick="submitForm('create')">Add Service</button>
                  <input type="text" name="search_code" placeholder="Search by Service Code" class="form-control w-auto" />
                  <button type="button" class="btn btn-secondary" onclick="submitForm('load')">Load for Update</button>
                  <?php if ($update_mode): ?>
                    <button type="button" class="btn btn-success" onclick="submitForm('update')">Update Service</button>
                  <?php endif; ?>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <div class="content-backdrop fade"></div>
    </div>
  </div>
</div>

<!-- Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Add New Category</h5></div>
      <div class="modal-body">
        <input type="text" id="newCategoryInput" class="form-control" placeholder="Enter new category">
      </div>
      <div class="modal-footer">
        <button type="button" id="saveNewCategory" class="btn btn-primary">Add Category</button>
      </div>
    </div>
  </div>
</div>

<div class="layout-overlay layout-menu-toggle"></div>
<?php include 'components/script.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($success)): ?>
  <script>
    Swal.fire({ icon: 'success', title: 'Success', text: '<?= $success ?>', confirmButtonColor: '#3085d6' });
  </script>
<?php elseif (isset($err)): ?>
  <script>
    Swal.fire({ icon: 'error', title: 'Error', text: '<?= $err ?>', confirmButtonColor: '#d33' });
  </script>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const missingCheckbox = document.getElementById('missingCategoryCheckbox');
  const addCategoryModal = new bootstrap.Modal(document.getElementById('addCategoryModal'));
  const newCategoryInput = document.getElementById('newCategoryInput');
  const saveNewCategory = document.getElementById('saveNewCategory');
  const categorySelect = document.querySelector('select[name="category"]');

  missingCheckbox.addEventListener('change', () => {
    if (missingCheckbox.checked) addCategoryModal.show();
  });

  saveNewCategory.addEventListener('click', () => {
    const newCat = newCategoryInput.value.trim();
    if (newCat) {
      fetch(location.href, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ name: newCat })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          const option = new Option(newCat, newCat, true, true);
          categorySelect.add(option);
          addCategoryModal.hide();
          newCategoryInput.value = '';
          missingCheckbox.checked = false;
          Swal.fire({ position: 'center', icon: 'success', title: 'Category added!', showConfirmButton: false, timer: 2000 });
        } else {
          Swal.fire({ icon: 'error', title: 'Error', text: data.message || "Error saving category." });
        }
      })
      .catch(() => {
        Swal.fire({ icon: 'error', title: 'Something went wrong', text: 'Could not save category.' });
      });
    } else {
      Swal.fire({ icon: 'warning', title: 'Missing Input', text: 'Please enter a valid category name.' });
    }
  });

  document.getElementById('addCategoryModal').addEventListener('hidden.bs.modal', () => {
    missingCheckbox.checked = false;
    newCategoryInput.value = '';
  });
});

function submitForm(action) {
  document.getElementById('formAction').value = action;
  document.getElementById('serviceForm').submit();
}
</script>

</body>
</html>
