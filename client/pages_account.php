<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();

$client_id = $_SESSION['client_id'];
$err = $success = "";

// Update account details
if (isset($_POST['update_account'])) {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);

    $query = "UPDATE ib_clients SET name=?, email=? WHERE client_id=?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('sss', $name, $email, $client_id);

    if ($stmt->execute()) {
        $success = $stmt->affected_rows > 0 ? "Account Updated Successfully" : "No changes made";
    } else {
        $err = "An error occurred. Please try again.";
    }
    $stmt->close();
}

// Change password
if (isset($_POST['change_password'])) {
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $query = "SELECT password FROM ib_clients WHERE client_id=?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('s', $client_id);
    $stmt->execute();
    $stmt->bind_result($current_password_hash);
    $stmt->fetch();
    $stmt->close();

    $is_valid = false;

    if (strlen($current_password_hash) === 40) {
        $hashed_input = sha1(md5($old_password));
        $is_valid = ($hashed_input === $current_password_hash);
    } else {
        $is_valid = password_verify($old_password, $current_password_hash);
    }

    if (!$is_valid) {
        $err = "Old password does not match.";
    } elseif ($new_password !== $confirm_password) {
        $err = "New password and confirmation do not match.";
    } else {
        $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $query = "UPDATE ib_clients SET password=? WHERE client_id=?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param('ss', $new_password_hash, $client_id);
        if ($stmt->execute()) {
            $success = "Password updated successfully.";
        } else {
            $err = "Failed to update password. Try again later.";
        }
        $stmt->close();
    }
}
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template-free"
    data-style="light">
<?php include("components/head.php"); ?>

<!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">

        <!-- Sidebar -->
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
            <?php include 'components/app_brand.php'; ?>
            <?php include 'components/side_bar.php'; ?>
        </aside>

        <div class="layout-page">
            <?php include 'components/nav_bar.php'; ?>
            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">

                    <?php
                    $ret = "SELECT * FROM ib_clients WHERE client_id = ?";
                    $stmt = $mysqli->prepare($ret);
                    $stmt->bind_param('s', $client_id);
                    $stmt->execute();
                    $res = $stmt->get_result();
                    if ($row = $res->fetch_object()):
                        $profile_picture = $row->profile_pic
                            ? "<img class='img-fluid' src='../assets/img/$row->profile_pic' alt='User profile picture'>"
                            : "<img class='img-fluid' src='../assets/img/user_icon.png' alt='User profile picture'>";
                    ?>

                    <!-- Account Info -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="d-flex align-items-center gap-4">
                                <?= $profile_picture ?>
                                <div>
                                    <label for="upload" class="btn btn-sm btn-primary mb-2">
                                        Upload new photo
                                        <input type="file" id="upload" hidden accept="image/png, image/jpeg" />
                                    </label>
                                    <button type="button" class="btn btn-sm btn-outline-danger mb-2">Reset</button>
                                    <p>Allowed JPG, GIF or PNG. Max size of 800K</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <form method="POST">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" name="name" class="form-control"
                                                value="<?= htmlspecialchars($row->name) ?>" required>
                                            <label>Name</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" name="number" class="form-control"
                                                value="<?= htmlspecialchars($row->client_number) ?>" readonly>
                                            <label>Client Number</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="email" name="email" class="form-control"
                                                value="<?= htmlspecialchars($row->email) ?>">
                                            <label>Email</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <button name="update_account" type="submit" class="btn btn-primary">Update Account</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Change Password -->
                    <div class="card mb-4">
                        <h5 class="card-header">Change Password</h5>
                        <div class="card-body pt-0">
                            <form method="POST">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="password" name="old_password" class="form-control" required>
                                            <label>Old Password</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="password" name="new_password" class="form-control" required>
                                            <label>New Password</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="password" name="confirm_password" class="form-control" required>
                                            <label>Confirm New Password</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <button name="change_password" type="submit" class="btn btn-primary">Change Password</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <?php endif; ?>
                </div>
                <div class="content-backdrop fade"></div>
            </div>
        </div>
    </div>
</div>

<!-- Show SweetAlert2 alerts -->
<?php if ($err): ?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: <?= json_encode($err) ?>,
        confirmButtonColor: '#d33'
    });
</script>
<?php elseif ($success): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: <?= json_encode($success) ?>,
        confirmButtonColor: '#3085d6'
    });
</script>
<?php endif; ?>

<?php include 'components/script.php'; ?>
</body>
</html>
