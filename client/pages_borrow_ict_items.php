<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Nairobi');
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

// ================== AJAX: Search Borrowable ICT Assets by Category ==================
if (isset($_GET['search_items'])) {
    header('Content-Type: application/json');
    $term = trim($_GET['q'] ?? '');

    $sql = "
        SELECT ia.id, ia.item_description, i.name AS category_name
        FROM ict_assets ia
        INNER JOIN items i ON ia.item_category = i.id
        INNER JOIN departments d ON ia.department = d.id
        WHERE LOWER(d.name) = 'ict'
          AND LOWER(ia.can_be_borrowed) = 'yes'
    ";

    if (!empty($term)) {
        $sql .= " AND (i.name LIKE CONCAT('%', ?, '%') OR ia.item_description LIKE CONCAT('%', ?, '%'))";
        $sql .= " ORDER BY i.name ASC, ia.item_description ASC LIMIT 10";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("ss", $term, $term);
    } else {
        $sql .= " ORDER BY i.name ASC, ia.item_description ASC LIMIT 10";
        $stmt = $mysqli->prepare($sql);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = [
            'id'   => $row['id'],
            'text' => $row['category_name'] . " - " . $row['item_description']
        ];
    }

    echo json_encode($items);
    exit;
}

// ================== Handle Borrow Item ==================
if (isset($_POST['submit_borrow'])) {
    $item_id         = $_POST['item_id'];
    $borrower_name   = $_POST['borrower_name'];
    $phone_number    = $_POST['phone_number'];
    $department      = $_POST['department'];
    $place_of_use    = $_POST['place_of_use'];
    $borrow_datetime = $_POST['borrow_datetime'];
    $return_datetime = !empty($_POST['return_datetime']) ? $_POST['return_datetime'] : NULL;
    $quantity        = $_POST['quantity'];
    $created_by      = $_SESSION['name'] ?? 'Unknown';
    $created_at      = date('Y-m-d H:i:s');

    // ✅ Generate Borrow Code
    $borrow_code = "ICT-ITEM-" . rand(1000, 9999);

    // ✅ Insert Borrow Record
    $query = "INSERT INTO borrowed_items 
        (borrow_code, item_id, borrower_name, phone_number, department, place_of_use, borrow_datetime, return_datetime, quantity, created_by, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("sissssssiss", $borrow_code, $item_id, $borrower_name, $phone_number, $department, $place_of_use, $borrow_datetime, $return_datetime, $quantity, $created_by, $created_at);

    if ($stmt->execute()) {
        // ✅ Fetch item details for SMS
        $item_stmt = $mysqli->prepare("
            SELECT ia.item_description, i.name AS category_name
            FROM ict_assets ia
            INNER JOIN items i ON ia.item_category = i.id
            WHERE ia.id = ?
        ");
        $item_stmt->bind_param("i", $item_id);
        $item_stmt->execute();
        $item_result = $item_stmt->get_result()->fetch_assoc();
        $item_stmt->close();

        $item_name = $item_result['category_name'] . " - " . $item_result['item_description'];

        // ✅ SMS notification
        $message = "Hello $borrower_name, you borrowed $quantity x $item_name ($borrow_code) on $borrow_datetime from $department at $place_of_use. Please return by $return_datetime.";

        $url = "https://quicksms.advantasms.com/api/services/sendsms/";
        $data = [
            "apikey"     => "90079b9c5a8abfaea85864d5ca8bd9cb",
            "partnerID"  => "9876",
            "mobile"     => $phone_number,
            "message"    => $message,
            "shortcode"  => "JOOTRH"
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        $response = curl_exec($ch);
        curl_close($ch);

        $success = "Borrowing recorded successfully. Code: $borrow_code. SMS sent to $phone_number.";
    } else {
        $err = "Failed to record borrowing: " . $stmt->error;
    }
    $stmt->close();
}

// ================== Fetch Departments ==================
$departments = $mysqli->query("SELECT id, name FROM departments ORDER BY name ASC");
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

          <!-- Borrow Form -->
          <div class="row">
            <div class="col-xl-12">
              <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Borrow and Return ICT Asset Catalogue</h5></div>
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
                            timer: 3000,
                            timerProgressBar: true
                        });
                    });
                    </script>
                  <?php endif; ?>

                  <form method="post">
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Select Item</label>
                        <select id="borrow_item" name="item_id" class="form-control" required></select>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" class="form-control" min="1" value="1" required>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Borrower Name</label>
                        <input type="text" name="borrower_name" class="form-control" required>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone_number" class="form-control" placeholder="e.g. 2547XXXXXXXX" required>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Department</label>
                        <select name="department" class="form-control" required>
                          <option value="">-- Select Department --</option>
                          <?php while($dept = $departments->fetch_assoc()): ?>
                            <option value="<?php echo htmlspecialchars($dept['name']); ?>">
                              <?php echo htmlspecialchars($dept['name']); ?>
                            </option>
                          <?php endwhile; ?>
                        </select>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Place of Use</label>
                        <input type="text" name="place_of_use" class="form-control" required>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Borrow Date & Time</label>
                        <input type="datetime-local" name="borrow_datetime"
                               class="form-control"
                               value="<?php echo date('Y-m-d\TH:i'); ?>"
                               required>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Planned Return Date & Time</label>
                        <input type="datetime-local" name="return_datetime" class="form-control">
                      </div>
                    </div>

                    <div class="d-flex justify-content-end">
                      <button type="submit" name="submit_borrow" class="btn btn-primary px-4">Record Borrowing</button>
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
    $('#borrow_item').select2({
        placeholder: '-- Select Borrowable ICT Item --',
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
