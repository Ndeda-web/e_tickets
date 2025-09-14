<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

// Restrict to only Senior Director Nurse
if ($_SESSION['role'] !== 'Senior Director Nurse') {
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Access Denied</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: "error",
                title: "Access Denied",
                text: "Only Senior Director Nurses are allowed to access this page.",
                confirmButtonColor: "#d33"
            }).then(() => {
                window.location.href = "pages_dashboard.php";
            });
        </script>
    </body>
    </html>';
    exit();
}

// Handle ward deletion
if (isset($_POST['delete_ward'])) {
    $wardToDelete = $_POST['delete_ward'];
    $stmt = $mysqli->prepare("DELETE FROM ward_bed_capacity WHERE ward = ?");
    $stmt->bind_param('s', $wardToDelete);
    $stmt->execute();
    $stmt->close();

    $success = "Ward '$wardToDelete' deleted successfully.";
}

// Get unique wards dynamically from DB
$wards = [];
$result = $mysqli->query("SELECT DISTINCT ward FROM ward_bed_capacity ORDER BY ward ASC");
while ($row = $result->fetch_assoc()) {
    $wards[] = $row['ward'];
}

// Get current report date
$report_date = $_POST['report_date'] ?? date('Y-m-d');

// Fetch latest bed capacity per ward
$existing_data = [];
foreach ($wards as $ward) {
    $stmt = $mysqli->prepare("SELECT b_capacity FROM ward_bed_capacity WHERE ward = ? ORDER BY report_date DESC LIMIT 1");
    $stmt->bind_param('s', $ward);
    $stmt->execute();
    $stmt->bind_result($b_capacity);
    if ($stmt->fetch()) {
        $existing_data[$ward] = $b_capacity;
    }
    $stmt->close();
}

// Handle form submission
if (isset($_POST['submit_beds'])) {
    $report_date = $_POST['report_date'];

    foreach ($wards as $ward) {
        $field = strtolower(str_replace([' ', '/', '-'], '_', $ward)) . '_b_capacity';
        $b_capacity = $_POST[$field] ?? 0;

        $stmt = $mysqli->prepare("SELECT id FROM ward_bed_capacity WHERE report_date = ? AND ward = ?");
        $stmt->bind_param('ss', $report_date, $ward);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->close();
            $update = $mysqli->prepare("UPDATE ward_bed_capacity SET b_capacity = ? WHERE report_date = ? AND ward = ?");
            $update->bind_param('iss', $b_capacity, $report_date, $ward);
            $update->execute();
            $update->close();
        } else {
            $stmt->close();
            $insert = $mysqli->prepare("INSERT INTO ward_bed_capacity (report_date, ward, b_capacity) VALUES (?, ?, ?)");
            $insert->bind_param('ssi', $report_date, $ward, $b_capacity);
            $insert->execute();
            $insert->close();
        }
    }

    $success = "Bed capacity updated successfully.";

    // Refresh data
    $existing_data = [];
    foreach ($wards as $ward) {
        $stmt = $mysqli->prepare("SELECT b_capacity FROM ward_bed_capacity WHERE ward = ? ORDER BY report_date DESC LIMIT 1");
        $stmt->bind_param('s', $ward);
        $stmt->execute();
        $stmt->bind_result($b_capacity);
        if ($stmt->fetch()) {
            $existing_data[$ward] = $b_capacity;
        }
        $stmt->close();
    }
}
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr"
      data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<?php include 'components/head.php'; ?>

<style>
.uniform-input {
    min-width: 70px;
    height: 38px;
    padding: .25rem .5rem;
    font-size: .875rem;
    text-align: center;
}
@media (max-width: 768px) {
    .uniform-input {
        min-width: 55px;
        font-size: .75rem;
    }
}
</style>

<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
            <?php include 'components/app_brand.php'; ?>
            <div class="menu-inner-shadow"></div>
            <?php include 'components/side_bar.php'; ?>
        </aside>

        <div class="layout-page">
            <?php include 'components/nav_bar.php'; ?>

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="row">
                        <div class="col-xl">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Ward – Bed Capacity Entry</h5>
                                </div>
                                <div class="card-body">

                                    <?php if (isset($success)): ?>
                                        <div class="alert alert-success"><?= $success ?></div>
                                    <?php endif; ?>

                                    <form method="post">
                                        <div class="mb-3">
                                            <label class="form-label">Date for Entry</label>
                                            <input type="date" name="report_date" class="form-control"
                                                   value="<?= htmlspecialchars($report_date) ?>" required>
                                        </div>

                                        <div class="table-responsive mb-3">
                                            <table class="table table-bordered text-center align-middle small">
                                                <thead class="bg-light">
                                                <tr>
                                                    <th>Ward</th>
                                                    <th>Bed&nbsp;Capacity</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php 
                                                $total = 0;
                                                if (!empty($wards)):
                                                    foreach ($wards as $ward): 
                                                        $name = strtolower(str_replace([' ', '/', '-'], '_', $ward)) . '_b_capacity';
                                                        $value = $existing_data[$ward] ?? '';
                                                        if (is_numeric($value)) $total += (int)$value;
                                                ?>
                                                    <tr>
                                                        <td><strong><?= strtoupper($ward) ?></strong></td>
                                                        <td>
                                                            <input type="number"
                                                                   name="<?= $name ?>"
                                                                   class="form-control uniform-input bed-input"
                                                                   min="0"
                                                                   value="<?= htmlspecialchars($value) ?>"
                                                                   required>
                                                        </td>
                                                        <td>
                                                            <button type="submit"
                                                                    name="delete_ward"
                                                                    value="<?= htmlspecialchars($ward) ?>"
                                                                    formaction=""
                                                                    formmethod="post"
                                                                    onclick="return confirm('Are you sure you want to delete this ward?');"
                                                                    class="btn btn-sm btn-danger">
                                                                Delete
                                                            </button>
                                                        </td>
                                                    </tr>
                                                <?php 
                                                    endforeach;
                                                endif;
                                                ?>
                                                <tr>
                                                    <td><strong>TOTAL</strong></td>
                                                    <td>
                                                        <input type="number" readonly class="form-control uniform-input total-field" value="<?= $total ?>">
                                                    </td>
                                                    <td></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <?php if (!empty($wards)): ?>
                                            <button type="submit" name="submit_beds" class="btn btn-primary">
                                                <?= !empty($existing_data) ? 'Update Bed Capacity' : 'Save Bed Capacity' ?>
                                            </button>
                                        <?php endif; ?>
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

<script>
document.addEventListener('DOMContentLoaded', () => {
    const inputs = document.querySelectorAll('.bed-input');
    const totalField = document.querySelector('.total-field');

    function updateTotal() {
        let total = 0;
        inputs.forEach(input => {
            const val = parseInt(input.value);
            if (!isNaN(val)) total += val;
        });
        if (totalField) totalField.value = total;
    }

    inputs.forEach(input => {
        input.addEventListener('input', updateTotal);
    });

    updateTotal(); // on page load
});
</script>

<?php include 'components/script.php'; ?>
</body>
</html>
