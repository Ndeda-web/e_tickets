<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Nairobi');

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

if (isset($_POST['submit_form'])) {
    $stmt = $mysqli->prepare("INSERT INTO blood_donor_register (
        donor_no, pilot_tube_no, donor_name, sex, dob, phone_number, id_passport, address, occupation,
        education_level, prev_donations, donations_last_12_months, blood_group, weight,
        signature, blood_type, pack_type, pack_weight, blood_screening_result, blood_typing_result, status
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "sssssssssssissssssssss",
        $_POST['donor_no'],
        $_POST['pilot_tube_no'],
        $_POST['donor_name'],
        $_POST['sex'],
        $_POST['dob'],
        $_POST['phone_number'],
        $_POST['id_passport'],
        $_POST['address'],
        $_POST['occupation'],
        $_POST['education_level'],
        $_POST['prev_donations'],
        $_POST['donations_last_12_months'],
        $_POST['blood_group'],
        $_POST['weight'],
        $_POST['signature'],
        $_POST['blood_type'],
        $_POST['pack_type'],
        $_POST['pack_weight'],
        $_POST['blood_screening_result'],
        $_POST['blood_typing_result'],
        $_POST['status']
    );

    if ($stmt->execute()) {
        $success = "Donor record saved successfully.";
    } else {
        $err = "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr">
<?php include 'components/head.php'; ?>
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
                                    <h5 class="mb-0">Blood Donor Registration Form</h5>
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
                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <label class="form-label">Donor No</label>
                                                <input type="text" name="donor_no" class="form-control" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Pilot Tube Number</label>
                                                <input type="text" name="pilot_tube_no" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Donor Name (Surname, Other Names)</label>
                                                <input type="text" name="donor_name" class="form-control" required>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label">Identification Number</label>
                                                <input type="text" name="id_passport" class="form-control">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Date of Birth</label>
                                                <input type="date" name="dob" class="form-control" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Sex</label>
                                                <select name="sex" class="form-control" required>
                                                    <option value="">Select</option>
                                                    <option value="M">Male</option>
                                                    <option value="F">Female</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label">Weight (kg)</label>
                                                <input type="text" name="weight" class="form-control">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Phone Number</label>
                                                <input type="text" name="phone_number" class="form-control">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Education Level</label>
                                                <input type="text" name="education_level" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Occupation</label>
                                                <input type="text" name="occupation" class="form-control">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">No. of Previous Donations</label>
                                                <input type="number" name="prev_donations" class="form-control">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">No. of Donations in Last 12 Months</label>
                                                <input type="number" name="donations_last_12_months" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">ABO & Rd (D) Blood Group</label>
                                                <input type="text" name="blood_group" class="form-control">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Pack Type</label>
                                                <select name="pack_type" class="form-control">
                                                    <option value="">Select</option>
                                                    <option value="Q">Q</option>
                                                    <option value="T">T</option>
                                                    <option value="D">D</option>
                                                    <option value="S">S</option>
                                                    <option value="SP">SP</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Pack Weight (ml/s)</label>
                                                <input type="text" name="pack_weight" class="form-control">
                                            </div>
                                        </div>

                                        <h5 class="mt-4 mb-3">LABORATORY RESULT</h5>
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label">Blood Type</label>
                                                <input type="text" name="blood_type" class="form-control">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Blood Screening Result</label>
                                                <input type="text" name="blood_screening_result" class="form-control">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Donor Remarks</label>
                                                <input type="text" name="blood_typing_result" class="form-control" placeholder="Remarks / Typing Results">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label">Donor Status</label>
                                                <select name="status" class="form-control">
                                                    <option value="New">New</option>
                                                    <option value="Repeat">Repeat</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end">
                                            <button type="submit" name="submit_form" class="btn btn-primary px-4">
                                                Submit
                                            </button>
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
</body>
</html>
