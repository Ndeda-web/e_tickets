<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Nairobi');

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

// Handle claim form submission
if (isset($_POST['submit_claim'])) {
    $entry_date = $_POST['entry_date'] ?? '';
    $claims = $_POST['claims'] ?? [];
    $emergency_cases = $_POST['emergency_cases'] ?? 0.00;
    $grand_total = $_POST['grand_total'] ?? 0.00;
    $created_by = $_SESSION['name'] ?? 'Unknown';

    // Server-side validation: ensure no empty claim fields
    $all_claims_filled = array_reduce($claims, function ($carry, $item) {
        return $carry && is_numeric($item);
    }, true);

    if (empty($entry_date) || !$all_claims_filled || !is_numeric($emergency_cases)) {
        $err = "All fields are required and must be valid numbers.";
    } else {
        $claims_json = json_encode($claims);

        $query = "INSERT INTO sha_claims 
                  (entry_date, claim_data, emergency_cases, grand_total, created_by)
                  VALUES (?, ?, ?, ?, ?)";

        $stmt = $mysqli->prepare($query);
        $stmt->bind_param('ssdss', $entry_date, $claims_json, $emergency_cases, $grand_total, $created_by);

        if ($stmt->execute()) {
            $success = "Claim submitted successfully.";
        } else {
            $err = "Submission failed: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr">
<?php include 'components/head.php'; ?>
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
                        <div class="col-xl">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">SHA Claim Submission Form</h5>
                                </div>
                                <div class="card-body">

                                    <?php if (isset($success) || isset($err)): ?>
                                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                        <script>
                                            document.addEventListener("DOMContentLoaded", function () {
                                                Swal.fire({
                                                    icon: "<?php echo isset($success) ? 'success' : 'error'; ?>",
                                                    title: "<?php echo isset($success) ? 'Success' : 'Error'; ?>",
                                                    text: "<?php echo isset($success) ? $success : $err; ?>",
                                                    confirmButtonColor: '#3085d6',
                                                    confirmButtonText: 'OK'
                                                });
                                            });
                                        </script>
                                    <?php endif; ?>

                                    <form method="post">
                                        <div class="row mb-4">
                                            <div class="col-md-4">
                                                <label class="form-label">Date</label>
                                                <input type="date" name="entry_date" class="form-control"
                                                       value="<?php echo date('Y-m-d'); ?>" required>
                                            </div>
                                        </div>

                                        <div class="table-responsive mb-4">
                                            <table class="table table-bordered">
                                                <thead>
                                                <tr>
                                                    <th>NO</th>
                                                    <th>DETAILS</th>
                                                    <th>AMOUNT (KES)</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                                                $sha_items = [
                                                    "Inpatient rebates", "Surgeries", "Maternity", "Oncology", "MRI", "CT Scan",
                                                    "Renal (Dialysis)", "Echo", "Doppler Ultrasound", "Obstetric ultrasound",
                                                    "HBA1C", "FNA", "Histology", "PSA", "EATFMAR", "Ambulance", "Abdominal ultrasound",
                                                    "Lab work", "Anti-D", "CBC", "Consultation", "HER",
                                                    "UEC", "EEG"
                                                ];
                                                foreach ($sha_items as $index => $label) {
                                                    echo "<tr>
                                                            <td>" . ($index + 1) . "</td>
                                                            <td>$label</td>
                                                            <td><input type='number' name='claims[$index]' step='0.01' class='form-control claim-input' required></td>
                                                          </tr>";
                                                }
                                                ?>
                                                </tbody>
                                                <tfoot>
                                                <tr>
                                                    <th colspan="2" class="text-end">GRAND TOTAL (KES)</th>
                                                    <th><input type="text" id="grand_total" name="grand_total" class="form-control" readonly></th>
                                                </tr>
                                                </tfoot>
                                            </table>
                                        </div>

                                        <h6 class="mt-4">Emergency Cases (Total Only, NOT included in grand total)</h6>
                                        <div class="mb-4">
                                            <label for="emergency_total" class="form-label">Emergency Cases Total (KES)</label>
                                            <input type="number" step="0.01" name="emergency_cases" id="emergency_total" class="form-control" required>
                                        </div>

                                        <div class="d-flex justify-content-end">
                                            <button type="submit" name="submit_claim" class="btn btn-primary px-4">Submit Claim</button>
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

<script>
document.addEventListener("DOMContentLoaded", function () {
    const claimInputs = document.querySelectorAll(".claim-input");
    const totalField = document.getElementById("grand_total");

    function calculateTotal() {
        let total = 0;
        claimInputs.forEach(input => {
            const value = parseFloat(input.value);
            if (!isNaN(value)) {
                total += value;
            }
        });
        totalField.value = total.toFixed(2);
    }

    claimInputs.forEach(input => {
        input.addEventListener("input", calculateTotal);
    });

    calculateTotal(); // initial total if pre-filled
});
</script>

<?php include 'components/script.php'; ?>
</body>
</html>
