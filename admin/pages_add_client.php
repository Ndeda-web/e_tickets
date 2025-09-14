<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$admin_id = $_SESSION['admin_id'];

function send_account_sms($phone, $email, $plain_password) {
    $url = "https://quicksms.advantasms.com/api/services/sendsms/";

    $message = "Welcome to JOOTRH Nurse Care.\nUsername: $email\nPassword: $plain_password";

    $data = [
        "apikey"     => "90079b9c5a8abfaea85864d5ca8bd9cb",
        "partnerID"  => "9876",
        "mobile"     => $phone,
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

    return $response;
}

if (isset($_POST['create_staff_account'])) {
    $name = $_POST['name'];
    $national_id = $_POST['national_id'];
    $client_number = $_POST['client_number'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $plain_password = $_POST['password'];
    $password = sha1(md5($plain_password));
    $address  = $_POST['address'];
    $ward = $_POST['ward'];

    $profile_pic = $_FILES["profile_pic"]["name"];
    $target_dir = "../assets/img/";
    $target_file = $target_dir . basename($profile_pic);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    $uploadOk = 1;

    if ($_FILES["profile_pic"]["size"] > 2000000) {
        $err = "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    if (!in_array($imageFileType, $allowed_types)) {
        $err = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
            $query = "INSERT INTO ib_clients (name, national_id, client_number, phone, email, password, address, profile_pic, ward) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $mysqli->prepare($query);

            if ($stmt) {
                $stmt->bind_param('sssssssss', $name, $national_id, $client_number, $phone, $email, $password, $address, $profile_pic, $ward);
                $stmt->execute();

                if ($stmt->affected_rows > 0) {
                    send_account_sms($phone, $email, $plain_password);
                    $success = "Client Account Created Successfully.";
                } else {
                    $err = "Failed to create Client Account. Please try again.";
                }
                $stmt->close();
            } else {
                $err = "Database error: " . $mysqli->error;
            }
        } else {
            $err = "Sorry, there was an error uploading your file.";
        }
    }
}
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template-free" data-style="light">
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
        <div class="container-xxl flex-grow-1 container-p-y">
          <div class="row">
            <div class="col-xl">
              <div class="card mb-6">
                <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0">Add Staff</h5>
                </div>
                <div class="card-body">
                  <form method="POST" enctype="multipart/form-data" role="form">
                    <div class="row mt-1 g-5">
                      <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                          <input class="form-control" type="text" id="inputName" name="name" required autofocus />
                          <label for="inputName">Client Name</label>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                          <input class="form-control" type="text" id="inputEmail" name="email" />
                          <label for="inputEmail">Client E-mail</label>
                        </div>
                      </div>
                      <?php
                      $length = 4;
                      $_Number = substr(str_shuffle('0123456789'), 1, $length);
                      ?>
                      <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                          <input type="text" readonly class="form-control" id="inputStaffNumber" name="client_number" value="JOOTRH-Staff-<?php echo $_Number; ?>" />
                          <label for="inputStaffNumber">Client Number</label>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                          <input type="text" class="form-control" name="address" required />
                          <label for="address">Address</label>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                          <input class="form-control" type="text" id="inputPhone" name="phone" required />
                          <label for="inputPhone">Client Phone Number</label>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                          <input class="form-control" type="text" id="national_id" name="national_id" required />
                          <label for="inputNationalID">National ID No.</label>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                          <input class="form-control" type="password" id="inputPassword" name="password" required />
                          <label for="inputPassword">Client Password</label>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                          <input class="form-control" type="file" id="InputProfilePic" name="profile_pic" required/>
                          <label for="InputProfilePic">Profile Picture</label>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                          <select class="form-select" id="ward" name="ward" required>
                            <option value="" disabled selected>Loading wards...</option>
                          </select>
                          <label for="ward">Ward</label>
                        </div>
                      </div>
                    </div>
                    <div class="mt-6">
                      <button type="submit" name="create_staff_account" class="btn btn-primary me-3">Add Client</button>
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
    Swal.fire({ icon: 'success', title: 'Success', text: '<?php echo $success; ?>', confirmButtonColor: '#3085d6' });
  });
</script>
<?php elseif (isset($err)): ?>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({ icon: 'error', title: 'Error', text: '<?php echo $err; ?>', confirmButtonColor: '#d33' });
  });
</script>
<?php endif; ?>

<!-- Load Wards from departments -->
<script>
document.addEventListener("DOMContentLoaded", function () {
  fetch('get_departments.php')
    .then(response => response.json())
    .then(data => {
      const wardSelect = document.getElementById('ward');
      wardSelect.innerHTML = '<option value="" disabled selected>Select Ward</option>';
      data.forEach(dept => {
        const option = document.createElement('option');
        option.value = dept.id; // Use dept.name if you prefer names
        option.textContent = dept.name;
        wardSelect.appendChild(option);
      });
    })
    .catch(error => {
      console.error('Error fetching wards:', error);
      const wardSelect = document.getElementById('ward');
      wardSelect.innerHTML = '<option disabled>Error loading wards</option>';
    });
});
</script>
</body>
</html>
