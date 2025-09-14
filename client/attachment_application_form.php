<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Africa/Nairobi');
session_start();

include('conf/config.php');

if (isset($_POST['submit_form'])) {
    $fields = [
        "program_name","level_of_study","training_institution","year_of_study",
        "surname","first_name","other_names","nationality","id_passport","dob",
        "gender","marital_status","religion","full_address","town","postal_code",
        "county","email","phone","kin_name","kin_relationship","kin_phone",
        "kin_alt_phone","supervisor_name","supervisor_phone","supervisor_email"
    ];

    foreach ($fields as $f) {
        $$f = trim($_POST[$f] ?? '');
    }
    $declaration = isset($_POST['declaration']) ? 1 : 0;

    // Prevent duplicate ID/Passport
    $check = $mysqli->prepare("SELECT id FROM attachment_applications WHERE id_passport = ?");
    $check->bind_param("s", $id_passport);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        $err = "An application with this ID/Passport number already exists.";
    } else {
        // Upload dir
        $uploads_dir = "uploads/attachments/";
        if (!file_exists($uploads_dir)) mkdir($uploads_dir, 0777, true);

        function saveFile($field, $uploads_dir, $allowed_exts) {
            if (!empty($_FILES[$field]['name'])) {
                $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, $allowed_exts)) {
                    return ['error' => "Invalid file type for $field. Allowed: " . implode(", ", $allowed_exts)];
                }
                $filename = time() . "_" . preg_replace("/[^A-Za-z0-9_\-\.]/", "_", $_FILES[$field]['name']);
                $target = rtrim($uploads_dir, '/') . '/' . $filename;
                if (move_uploaded_file($_FILES[$field]['tmp_name'], $target)) {
                    return ['path' => $target];
                } else {
                    return ['error' => "Failed to upload $field."];
                }
            }
            return ['path' => ''];
        }

        // File validations
        $id_card_res = saveFile('id_card', $uploads_dir, ['pdf']);
        if (empty($id_card_res['path'])) $err = $id_card_res['error'] ?? "Scanned National ID (PDF) is required.";

        $passport_res = saveFile('passport_photo', $uploads_dir, ['jpg','jpeg','png']);
        if (empty($passport_res['path']) && empty($err)) $err = $passport_res['error'] ?? "Passport photo (JPG/PNG) is required.";

        $inst_letter_res = saveFile('institution_letter', $uploads_dir, ['pdf','doc','docx']);
        if (empty($inst_letter_res['path']) && empty($err)) $err = $inst_letter_res['error'] ?? "Institution letter (PDF/DOC/DOCX) is required.";

        $hep_res = saveFile('hep_b_card', $uploads_dir, ['pdf']);
        if (!empty($hep_res['error']) && empty($err)) $err = $hep_res['error'];

        if (empty($err)) {
            // Generate and store token
            $token = bin2hex(random_bytes(12));

            $stmt = $mysqli->prepare("INSERT INTO attachment_applications 
                (program_name, level_of_study, training_institution, year_of_study, surname, first_name, other_names, nationality, id_passport, dob, gender, marital_status, religion, full_address, town, postal_code, county, email, phone, kin_name, kin_relationship, kin_phone, kin_alt_phone, supervisor_name, supervisor_phone, supervisor_email, id_card_path, passport_photo_path, institution_letter_path, hep_b_card_path, declaration, tracking_token) 
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

            // FIX: Last param type changed from "i" (integer) to "s" (string)
            $stmt->bind_param(
                "ssssssssssssssssssssssssssssssss",
                $program_name, $level_of_study, $training_institution, $year_of_study,
                $surname, $first_name, $other_names, $nationality, $id_passport, $dob,
                $gender, $marital_status, $religion, $full_address, $town, $postal_code,
                $county, $email, $phone, $kin_name, $kin_relationship, $kin_phone,
                $kin_alt_phone, $supervisor_name, $supervisor_phone, $supervisor_email,
                $id_card_res['path'], $passport_res['path'], $inst_letter_res['path'], 
                $hep_res['path'], $declaration, $token
            );

            if ($stmt->execute()) {
                $success = "Application submitted successfully.";

                // Format applicant name
                $applicant_name = trim($first_name . ' ' . $surname);
                if ($applicant_name === '') $applicant_name = 'Applicant';

                // Normalize phone number
                $phone_number = preg_replace('/\s+/', '', $phone);
                if (strpos($phone_number, '+') === 0) $phone_number = substr($phone_number, 1);
                if (strpos($phone_number, '0') === 0) $phone_number = '254' . substr($phone_number, 1);
                elseif (strpos($phone_number, '7') === 0 && strlen($phone_number) == 9) $phone_number = '254' . $phone_number;

                // Send SMS
                if (preg_match('/^254\d{9}$/', $phone_number)) {
                    $status_url = "https://nurse.care.jootrh.go.ke/client/status.php?token=" . urlencode($token);
                    $message = "Hello {$applicant_name}, your industrial attachment application has been received and is under review. Track status: {$status_url}";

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
                    curl_exec($ch);
                    curl_close($ch);
                }

            } else {
                $err = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
    }
    $check->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Industrial Attachment Application Form</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    body { background-color: #f8f9fa; }
    .card { border-radius: 12px; }
    .section-title {
        font-weight: bold; color: #0056b3;
        border-left: 4px solid #007bff;
        padding-left: 10px; margin-top: 30px;
        display: flex; align-items: center; gap: 8px;
    }
    .section-title i { color: #007bff; }
    input.form-control, select.form-select, textarea.form-control {
        height: 50px; font-size: 1rem;
        padding: 10px 12px; border-radius: 8px;
    }
    label { font-weight: 500; margin-top: 8px; }
    .btn { padding: 12px 20px; font-size: 1.05rem; border-radius: 8px; }
    .btn-container { display: flex; justify-content: center; gap: 15px; }
    .btn-container .btn { min-width: 150px; flex: 0; }
    @media (max-width: 768px) {
        .btn-container { flex-direction: row; flex-wrap: nowrap; }
        .btn-container .btn { width: 50%; flex: 1; }
    }
</style>
<script>
// Client-side file type validation
document.addEventListener("DOMContentLoaded", function() {
    const allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            const file = this.files[0];
            if (file && !allowedTypes.includes(file.type)) {
                alert("Invalid file type. Allowed formats: JPG, PNG, PDF");
                this.value = '';
            }
        });
    });
});
</script>
</head>
<body>

<?php if (!empty($success)): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    Swal.fire({
        icon: 'success',
        title: 'Application Submitted!',
        text: 'Your application has been successfully submitted.',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    }).then(() => {
        window.location.href = "https://nurse.care.jootrh.go.ke/index";
    });
});
</script>
<?php elseif (!empty($err)): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    Swal.fire({
        icon: 'error',
        title: 'Submission Failed',
        text: <?= json_encode($err) ?>,
        showConfirmButton: true
    });
});
</script>
<?php endif; ?>

<div class="container mt-4 mb-5">
    <div class="card shadow-sm p-4 border-0">
        
        <div class="p-4 mb-3 text-white rounded shadow-sm" 
             style="background: linear-gradient(135deg, #007bff, #0056b3);">
            <h2 class="text-center fw-bold mb-1">
                <i class="bi bi-journal-text"></i> Industrial Attachment Application Form
            </h2>
            <p class="text-center mb-0" style="font-size: 0.95rem;">
                Applicants must upload required documents.<br>
                Application is absolutely <strong>FREE</strong>. No fee is required.<br>
                Attachment fee is <strong>Ksh. 3,000</strong> for Kenyan Citizens and 
                <strong>USD 100</strong> for foreign students for a maximum of three months. 
                (Non-refundable).
            </p>
        </div>

        <form action="" method="post" enctype="multipart/form-data">
            <!-- Program Details -->
            <h5 class="section-title"><i class="bi bi-mortarboard-fill"></i> Program Details</h5>
            <div class="row g-3">
                <div class="col-md-6"><label>Program Name *</label><input type="text" name="program_name" class="form-control" required></div>
                <div class="col-md-6">
                    <label>Level of Study *</label>
                    <select name="level_of_study" class="form-select" required>
                        <option value="">-- Select --</option>
                        <option>Certificate</option>
                        <option>Diploma</option>
                        <option>Higher Diploma</option>
                        <option>Bachelor's Degree</option>
                        <option>Postgraduate Diploma</option>
                        <option>Master's Degree</option>
                        <option>Doctorate (PhD)</option>
                    </select>
                </div>
                <div class="col-md-6"><label>Training Institution *</label><input type="text" name="training_institution" class="form-control" required></div>
                <div class="col-md-6"><label>Year of Study</label><input type="text" name="year_of_study" class="form-control"></div>
            </div>

            <!-- Personal Details -->
            <h5 class="section-title"><i class="bi bi-person-vcard-fill"></i> Personal Details</h5>
            <div class="row g-3">
                <div class="col-md-4"><label>Surname *</label><input type="text" name="surname" class="form-control" required></div>
                <div class="col-md-4"><label>First Name *</label><input type="text" name="first_name" class="form-control" required></div>
                <div class="col-md-4"><label>Other Names</label><input type="text" name="other_names" class="form-control"></div>
                <div class="col-md-6">
                    <label>Nationality *</label>
                    <select name="nationality" class="form-select" required>
                        <option value="">-- Select --</option>
                        <option>Kenyan</option>
                        <option>Ugandan</option>
                        <option>Tanzanian</option>
                        <option>Rwandan</option>
                        <option>South Sudanese</option>
                        <option>Somali</option>
                        <option>Ethiopian</option>
                        <option>Other</option>
                    </select>
                </div>
                <div class="col-md-6"><label>ID/Passport No *</label><input type="text" name="id_passport" class="form-control" required></div>
                <div class="col-md-6"><label>Date of Birth *</label><input type="date" name="dob" class="form-control" required></div>
                <div class="col-md-3"><label>Gender *</label><select name="gender" class="form-select" required><option value="">-- Select --</option><option>Male</option><option>Female</option></select></div>
                <div class="col-md-3"><label>Marital Status *</label><select name="marital_status" class="form-select" required><option value="">-- Select --</option><option>Single</option><option>Married</option></select></div>
                <div class="col-md-6"><label>Religion</label><input type="text" name="religion" class="form-control"></div>
            </div>

            <!-- Contact Information -->
            <h5 class="section-title"><i class="bi bi-telephone-fill"></i> Contact Information</h5>
            <div class="row g-3">
                <div class="col-md-6"><label>Full Address *</label><input type="text" name="full_address" class="form-control" required></div>
                <div class="col-md-6"><label>Town *</label><input type="text" name="town" class="form-control" required></div>
                <div class="col-md-4"><label>Postal Code *</label><input type="text" name="postal_code" class="form-control" required></div>
                <div class="col-md-4">
                    <label>County *</label>
                    <select name="county" class="form-select" required>
                        <option value="">-- Select --</option>
                        <?php
                        $counties = ["Nairobi","Mombasa","Kisumu","Nakuru","Kiambu","Uasin Gishu","Kericho","Bomet","Kakamega","Busia","Siaya","Migori","Homa Bay","Kisii","Nyamira","Embu","Meru","Tharaka-Nithi","Kitui","Machakos","Makueni","Garissa","Wajir","Mandera","Marsabit","Isiolo","Turkana","West Pokot","Samburu","Elgeyo-Marakwet","Baringo","Nandi","Bungoma","Trans Nzoia","Laikipia","Nyandarua","Murang'a","Kirinyaga","Nyeri","Vihiga","Taita-Taveta","Kwale","Kilifi","Lamu","Tana River","Narok","Kajiado"];
                        foreach ($counties as $county) {
                            echo "<option>$county</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-4"><label>Email *</label><input type="email" name="email" class="form-control" required></div>
                <div class="col-md-6"><label>Phone *</label><input type="tel" name="phone" class="form-control" required></div>
            </div>

            <!-- Next of Kin -->
            <h5 class="section-title"><i class="bi bi-people-fill"></i> Next of Kin</h5>
            <div class="row g-3">
                <div class="col-md-6"><label>Full Name *</label><input type="text" name="kin_name" class="form-control" required></div>
                <div class="col-md-6"><label>Relationship *</label><select name="kin_relationship" class="form-select" required><option value="">-- Select --</option><option>Parent</option><option>Spouse</option><option>Sibling</option><option>Child</option><option>Relative</option><option>Guardian</option><option>Friend</option><option>Other</option></select></div>
                <div class="col-md-6"><label>Phone Number *</label><input type="tel" name="kin_phone" class="form-control" required></div>
                <div class="col-md-6"><label>Alternative Number</label><input type="tel" name="kin_alt_phone" class="form-control"></div>
            </div>

            <!-- Institution Supervisor -->
            <h5 class="section-title"><i class="bi bi-person-badge-fill"></i> Institution Supervisor Details</h5>
            <div class="row g-3">
                <div class="col-md-4"><label>Name</label><input type="text" name="supervisor_name" class="form-control"></div>
                <div class="col-md-4"><label>Phone</label><input type="tel" name="supervisor_phone" class="form-control"></div>
                <div class="col-md-4"><label>Email</label><input type="email" name="supervisor_email" class="form-control"></div>
            </div>

            <!-- Required Documents -->
            <h5 class="section-title"><i class="bi bi-folder-fill"></i> Required Documents</h5>
<div class="row g-3">
    <!-- ID card: PDF only -->
    <div class="col-md-6">
        <label>Scanned National ID *</label>
        <input type="file" name="id_card" class="form-control" accept="application/pdf" required>
    </div>

    <!-- Passport photo: JPG or PNG -->
    <div class="col-md-6">
        <label>Passport Size Photo *</label>
        <input type="file" name="passport_photo" class="form-control" accept="image/jpeg,image/png" required>
    </div>

    <!-- Institution letter: PDF, DOC, DOCX -->
    <div class="col-md-6">
        <label>Letter from Institution *</label>
        <input type="file" name="institution_letter" class="form-control" accept="application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required>
    </div>

    <!-- Hepatitis B card: PDF only -->
    <div class="col-md-6">
        <label>Hepatitis B Card (optional)</label>
        <input type="file" name="hep_b_card" class="form-control" accept="application/pdf">
    </div>
</div>


            <!-- Declaration -->
            <h5 class="section-title"><i class="bi bi-pencil-square"></i> Declaration</h5>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="declaration" id="declaration" required>
                <label class="form-check-label" for="declaration">
                    I declare that all information provided is true and correct. Providing false information may result in withdrawal of engagement.
                </label>
            </div>

            <!-- Buttons -->
            <div class="btn-container">
                <a href="https://nurse.care.jootrh.go.ke/index" class="btn btn-secondary">
                    <i class="bi bi-arrow-left-circle"></i> Back
                </a>
                <button type="submit" name="submit_form" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Submit
                </button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
