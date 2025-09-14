<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
date_default_timezone_set('Africa/Nairobi');
session_start();

include('conf/config.php');
include('conf/checklogin.php');
check_login();

// Load departments
$departments = [];
$dept_stmt = $mysqli->prepare("SELECT id, name FROM departments ORDER BY name ASC");
$dept_stmt->execute();
$res = $dept_stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $departments[] = $row;
}
$dept_stmt->close();

// Load consultants (surgeons)
$surgeons = [];
$surgeon_stmt = $mysqli->prepare("SELECT id, name FROM surgeons WHERE role = 'consultant' ORDER BY name ASC");
$surgeon_stmt->execute();
$res = $surgeon_stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $surgeons[] = $row;
}
$surgeon_stmt->close();

// Load theatres
$theatres = [];
$theatre_stmt = $mysqli->prepare("SELECT name FROM departments WHERE name LIKE '%Theatre%' ORDER BY name ASC");
$theatre_stmt->execute();
$res = $theatre_stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $theatres[] = $row['name'];
}
$theatre_stmt->close();

// AJAX: Patient search
if (isset($_GET['ajax']) && $_GET['ajax'] === 'search_patient' && isset($_GET['q'])) {
    $q = $_GET['q'];
    $results = [];

    if ($q !== '') {
        $stmt = $mysqli->prepare("SELECT id, patient_name, patient_id, phone_number, email FROM clinic_bookings WHERE patient_id LIKE CONCAT('%', ?) OR patient_name LIKE CONCAT('%', ?) ORDER BY patient_name ASC LIMIT 10");
        $stmt->bind_param("ss", $q, $q);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $results[] = [
                'id' => $row['id'],
                'client_name' => $row['patient_name'],
                'op_ip_no' => $row['patient_id'],
                'phone' => $row['phone_number'],
                'email' => $row['email'],
            ];
        }
        $stmt->close();
    }

    header('Content-Type: application/json');
    echo json_encode($results);
    exit;
}

// AJAX: Fetch services
if (isset($_GET['ajax']) && $_GET['ajax'] === 'fetch_services') {
    $results = [];
    $stmt = $mysqli->prepare("SELECT id, name, category, code, cost FROM theatre_services ORDER BY name ASC");
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $results[] = $row;
    }
    $stmt->close();

    header('Content-Type: application/json');
    echo json_encode($results);
    exit;
}

// Handle form submission
if (isset($_POST['submit_booking'])) {
    $patient_id = $_POST['patient_id'];
    $booking_date = $_POST['booking_date'];
    $procedure = $_POST['procedure'];
    $surgeon = $_POST['surgeon'];
    $theatre = $_POST['theatre'];
    $priority = $_POST['priority'];
    $patient_source = $_POST['patient_source'] ?? null;
    $comments = $_POST['comments'] ?? '';
    $created_by = $_SESSION['name'] ?? 'Unknown';

    $client_phone = preg_replace('/\D/', '', $_POST['client_phone']);
    $client_email = $_POST['client_email'];

    $price_services = $_POST['price_service'] ?? [];
    $estimated_prices = $_POST['estimated_price'] ?? [];
    $extra_services = [];

    foreach ($price_services as $index => $srv) {
        $price = $estimated_prices[$index] ?? '0';
        if ($srv !== '') {
            $extra_services[] = "$srv:$price";
        }
    }

    $extra_services_str = implode('; ', $extra_services);

    if (!preg_match('/^254[71]\d{8}$/', $client_phone)) {
        $err = "Invalid phone number format.";
    } elseif (!filter_var($client_email, FILTER_VALIDATE_EMAIL)) {
        $err = "Invalid email address.";
    } else {
        // Check for duplicate booking
        $check_stmt = $mysqli->prepare("SELECT COUNT(*) FROM theatre_bookings WHERE patient_id = ? AND booking_date = ?");
        $check_stmt->bind_param("ss", $patient_id, $booking_date);
        $check_stmt->execute();
        $check_stmt->bind_result($count);
        $check_stmt->fetch();
        $check_stmt->close();

        if ($count > 0) {
            $err = "This patient already has a booking on the selected date.";
        } else {
            $stmt = $mysqli->prepare("INSERT INTO theatre_bookings (patient_id, booking_date, `procedure`, surgeon, theatre, priority, patient_source, created_by, extra_services, comments) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssssss", $patient_id, $booking_date, $procedure, $surgeon, $theatre, $priority, $patient_source, $created_by, $extra_services_str, $comments);

            if ($stmt->execute()) {
                $success = "Booking submitted successfully.";
            } else {
                $err = "Submission failed: " . $stmt->error;
            }

            $stmt->close();
        }
    }
}
?>

<!-- HTML output starts -->
<!doctype html>
<html lang="en">
<?php include 'components/head.php'; ?>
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
                    <div class="card">
                        <div class="card-header pb-0">
                            <h5>Theatre Booking Module</h5>
                        </div>
                        <div class="card-body pt-2">
                            <?php if (isset($success) || isset($err)): ?>
                                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                <script>
                                    document.addEventListener("DOMContentLoaded", function () {
                                        Swal.fire({
                                            icon: "<?php echo isset($success) ? 'success' : 'error'; ?>",
                                            title: "<?php echo isset($success) ? 'Success' : 'Error'; ?>",
                                            text: "<?php echo isset($success) ? $success : $err; ?>",
                                            confirmButtonText: 'OK'
                                        });
                                    });
                                </script>
                            <?php endif; ?>

                            <!-- Booking Form -->
                            <form method="post">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label>Search Patient (Patient Number)</label>
                                        <input type="text" id="patient_search" class="form-control" placeholder="Search patient number or name..." list="patient_suggestions" autocomplete="off" required>
                                        <datalist id="patient_suggestions"></datalist>
                                        <input type="hidden" name="patient_id" id="patient_id">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>Patient Name</label>
                                        <input type="text" id="patient_name" class="form-control" readonly>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>Phone</label>
                                        <input type="text" name="client_phone" id="patient_phone" class="form-control" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>Email</label>
                                        <input type="email" name="client_email" id="patient_email" class="form-control" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>Booking Date</label>
                                        <input type="date" name="booking_date" class="form-control" value="<?= date('Y-m-d'); ?>" min="<?= date('Y-m-d'); ?>" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>Procedure</label>
                                        <input type="text" name="procedure" class="form-control" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>Surgeon</label>
                                        <select name="surgeon" class="form-control" required>
                                            <option value="">-- Select Surgeon --</option>
                                            <?php foreach ($surgeons as $s): ?>
                                                <option value="<?= htmlspecialchars($s['name']); ?>"><?= htmlspecialchars($s['name']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>Theatre</label>
                                        <select name="theatre" class="form-control" required>
                                            <option value="">-- Select Theatre --</option>
                                            <?php foreach ($theatres as $t): ?>
                                                <option value="<?= htmlspecialchars($t); ?>"><?= htmlspecialchars($t); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>Priority</label>
                                        <select name="priority" class="form-control" required>
                                            <option value="">-- Select --</option>
                                            <option value="Normal">Normal</option>
                                            <option value="Urgent">Urgent</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>Patient Source</label>
                                        <select name="patient_source" class="form-control" required>
                                            <option value="">-- Select Department --</option>
                                            <?php foreach ($departments as $dept): ?>
                                                <option value="<?= $dept['id']; ?>"><?= htmlspecialchars($dept['name']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-8 mb-3">
                                        <label>Comments</label>
                                        <textarea name="comments" class="form-control" rows="3" placeholder="Additional notes..."></textarea>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label>Search & Add Theatre Implants</label>
                                    <input type="text" id="service_search_box" class="form-control" list="services_list" placeholder="Type to search..." autocomplete="off">
                                    <datalist id="services_list"></datalist>
                                </div>

                                <div id="selected_services_container" class="mb-4"></div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" name="submit_booking" class="btn btn-primary px-4">Submit Booking</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="content-backdrop fade"></div>
            </div>
        </div>
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
</div>

<!-- JS: Booking Form Scripts -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    let serviceList = [];
    const serviceSearchBox = document.getElementById("service_search_box");
    const serviceListDatalist = document.getElementById("services_list");

    serviceSearchBox.addEventListener("input", function () {
        const term = this.value.trim().toLowerCase();
        if (term.length < 2) {
            serviceListDatalist.innerHTML = '';
            return;
        }

        fetch("?ajax=fetch_services")
            .then(res => res.json())
            .then(data => {
                serviceList = data;
                const filtered = data.filter(s =>
                    `${s.name} (${s.category})`.toLowerCase().includes(term)
                );
                serviceListDatalist.innerHTML = '';
                filtered.forEach(s => {
                    const option = document.createElement("option");
                    option.value = `${s.name} (${s.category})`;
                    serviceListDatalist.appendChild(option);
                });
            });
    });

    serviceSearchBox.addEventListener("change", function () {
        const input = this.value.toLowerCase();
        const match = serviceList.find(s => `${s.name} (${s.category})`.toLowerCase() === input);
        if (match) {
            addService(match);
            this.value = '';
            serviceListDatalist.innerHTML = '';
        }
    });

    function addService(service) {
        if (document.querySelector(`[data-service-id="${service.id}"]`)) return;
        const container = document.getElementById("selected_services_container");
        const row = document.createElement("div");
        row.className = "row mb-2 align-items-center";
        row.dataset.serviceId = service.id;

        row.innerHTML = `
            <div class="col-md-6">
                <input type="text" class="form-control" value="${service.name} (${service.category})" readonly>
                <input type="hidden" name="price_service[]" value="${service.id}">
            </div>
            <div class="col-md-4">
                <input type="text" name="estimated_price[]" class="form-control" value="${service.cost}" readonly>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-sm btn-danger remove-service">Remove</button>
            </div>
        `;
        row.querySelector(".remove-service").addEventListener("click", () => row.remove());
        container.appendChild(row);
    }

    document.getElementById("patient_search").addEventListener("input", function () {
        fetch("?ajax=search_patient&q=" + encodeURIComponent(this.value))
            .then(res => res.json())
            .then(data => {
                const list = document.getElementById("patient_suggestions");
                list.innerHTML = '';
                data.forEach(p => {
                    const option = document.createElement("option");
                    option.value = `${p.op_ip_no} - ${p.client_name}`;
                    list.appendChild(option);
                });
                this.dataset.searchResults = JSON.stringify(data);
            });
    });

    document.getElementById("patient_search").addEventListener("change", function () {
        const selected = this.value.trim();
        const data = JSON.parse(this.dataset.searchResults || '[]');
        const match = data.find(p =>
            `${p.op_ip_no} - ${p.client_name}` === selected
        );
        if (match) {
            document.getElementById("patient_name").value = match.client_name;
            document.getElementById("patient_id").value = match.id;
            document.getElementById("patient_phone").value = match.phone;
            document.getElementById("patient_email").value = match.email;
        }
    });
});
</script>

<?php include 'components/script.php'; ?>
</body>
</html>
