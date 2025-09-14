<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('conf/config.php');
include('conf/checklogin.php');
check_login();
$admin_id = $_SESSION['admin_id'];

$success = null;
$err = null;

if (isset($_POST['update_client_account'])) {
    $client_number = $_GET['client_number'];

    $query = "SELECT * FROM ib_clients WHERE client_number = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('s', $client_number);
    $stmt->execute();
    $res = $stmt->get_result();
    $existing_data = $res->fetch_object();

    $name = $_POST['name'];
    $national_id = $_POST['national_id'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $ward = $_POST['ward'];

    $profile_pic = $_FILES["profile_pic"]["name"];
    if ($profile_pic) {
        move_uploaded_file($_FILES["profile_pic"]["tmp_name"], "dist/img/" . $profile_pic);
    } else {
        $profile_pic = $existing_data->profile_pic;
    }

    if (
        $existing_data->name !== $name ||
        $existing_data->national_id !== $national_id ||
        $existing_data->phone !== $phone ||
        $existing_data->email !== $email ||
        $existing_data->address !== $address ||
        $existing_data->ward !== $ward ||
        $existing_data->profile_pic !== $profile_pic
    ) {
        $query = "UPDATE ib_clients SET name=?, national_id=?, phone=?, email=?, address=?, ward=?, profile_pic=? WHERE client_number = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param('ssssssss', $name, $national_id, $phone, $email, $address, $ward, $profile_pic, $client_number);
        $stmt->execute();

        if ($stmt) {
            $success = "Client Account Updated";
        } else {
            $err = "Please Try Again Or Try Later";
        }
    } else {
        $err = "No changes were made to the account.";
    }
}

if (isset($_POST['change_client_password'])) {
    $password = sha1(md5($_POST['password']));
    $client_number = $_GET['client_number'];
    $query = "UPDATE ib_clients SET password=? WHERE client_number=?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('ss', $password, $client_number);
    $stmt->execute();
    if ($stmt) {
        $success = "Client Password Updated";
    } else {
        $err = "Please Try Again Or Try Later";
    }
}
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr"
      data-theme="theme-default" data-assets-path="../assets/"
      data-template="vertical-menu-template-free" data-style="light">
<?php include("components/head.php"); ?>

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
        <?php
        $client_number = $_GET['client_number'];
        $ret = "SELECT * FROM ib_clients WHERE client_number = ?";
        $stmt = $mysqli->prepare($ret);
        $stmt->bind_param('s', $client_number);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($row = $res->fetch_object()) {
            $profile_picture = $row->profile_pic == ''
                ? "<img class='img-fluid' src='../assets/img/user_icon.png' alt='User profile picture'>"
                : "<img class='img-fluid' src='../assets/img/$row->profile_pic' alt='User profile picture'>";
        ?>

        <div class="container-xxl flex-grow-1 container-p-y">
          <?php if ($err): ?>
            <div class="alert alert-danger" role="alert"><?php echo $err; ?></div>
          <?php elseif ($success): ?>
            <div class="alert alert-success" role="alert"><?php echo $success; ?></div>
          <?php endif; ?>

          <div class="row">
            <div class="col-md-12">
              <div class="card mb-6">
                <div class="card-body">
                  <h3><?php echo $row->name; ?></h3>
                  <div class="d-flex align-items-start align-items-sm-center gap-6">
                    <?php echo $profile_picture; ?>
                    <div class="button-wrapper">
                      <label for="upload" class="btn btn-sm btn-primary me-3 mb-4" tabindex="0">
                        <span class="d-none d-sm-block">Upload new photo</span>
                        <i class="ri-upload-2-line d-block d-sm-none"></i>
                        <input type="file" id="upload" class="account-file-input" hidden accept="image/png, image/jpeg"/>
                      </label>
                      <button type="button" class="btn btn-sm btn-outline-danger account-image-reset mb-4">
                        <i class="ri-refresh-line d-block d-sm-none"></i>
                        <span class="d-none d-sm-block">Reset</span>
                      </button>
                      <div>Allowed JPG, GIF or PNG. Max size of 800K</div>
                    </div>
                  </div>
                </div>

                <div class="card-body pt-0">
                  <form method="POST" enctype="multipart/form-data">
                    <div class="row mt-1 g-5">
                      <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                          <input class="form-control" type="text" id="inputName" name="name"
                                 value="<?php echo $row->name; ?>" autofocus/>
                          <label for="inputName">Client Name</label>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                          <input class="form-control" type="text" id="inputPhone" name="phone"
                                 value="<?php echo $row->phone; ?>" autofocus/>
                          <label for="inputPhone">Contact</label>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                          <input class="form-control" type="text" id="inputNumber" name="number"
                                 value="<?php echo $row->client_number; ?>" readonly/>
                          <label for="inputNumber">Client Number</label>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                          <input class="form-control" type="text" id="inputEmail" name="email"
                                 value="<?php echo $row->email; ?>"/>
                          <label for="inputEmail">E-mail</label>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                          <input class="form-control" type="text" id="InputNational_id"
                                 name="national_id" value="<?php echo $row->national_id; ?>"/>
                          <label for="InputNational_id">National ID NO</label>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                          <input class="form-control" type="text" id="inputAddress" name="address"
                                 value="<?php echo $row->address; ?>"/>
                          <label for="inputAddress">Address</label>
                        </div>
                      </div>

                      <!-- Ward Dropdown -->
                      <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                          <select class="form-select" id="inputWard" name="ward" required>
                            <option value="" disabled>Select Ward</option>
                            <?php
                            $wards = ['ward 1','ward 2','ward 7 annex','ward 7','ward 8',
                                      'obama','HDU','ICU','CAS','L/WD','P/NATAL','NBU',
                                      'ward 4','ward 9','neuro/ortho','primecare','renal','theatre'];
                            foreach ($wards as $w) {
                              $sel = $row->ward === $w ? 'selected' : '';
                              echo "<option value=\"{$w}\" {$sel}>{$w}</option>";
                            }
                            ?>
                          </select>
                          <label for="inputWard">Ward</label>
                        </div>
                      </div>

                    </div>
                    <div class="mt-6">
                      <button name="update_client_account" type="submit" class="btn btn-primary me-3">
                        Update Account
                      </button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Change Password -->
        <div class="container-xxl flex-grow-1 container-p-y">
          <div class="row">
            <div class="col-md-12">
              <div class="card mb-6">
                <div class="card-body">
                  <h5 class="card-header">Change Password</h5>
                  <div class="card-body pt-0">
                    <form method="POST">
                      <div class="row mt-1 g-5">
                        <div class="col-md-6">
                          <div class="form-floating form-floating-outline">
                            <input type="password" id="inputNewPassword" class="form-control"
                                   name="password" placeholder="Password" required/>
                            <label for="inputNewPassword">New Password</label>
                          </div>
                        </div>
                      </div>
                      <div class="mt-6">
                        <button name="change_client_password" type="submit"
                                class="btn btn-primary me-3">Change Password
                        </button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <?php } else {
          echo "<div class='alert alert-danger'>Client not found.</div>";
        } ?>

      </div>
    </div>
  </div>

  <!-- Overlay -->
  <div class="layout-overlay layout-menu-toggle"></div>
  <?php include 'components/script.php'; ?>
</body>
</html>
