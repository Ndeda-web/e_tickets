<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
date_default_timezone_set('Africa/Nairobi');
session_start();

include('conf/config.php');
include('conf/checklogin.php');
check_login();

$departments = [];
$clinic_query = $mysqli->query("SELECT cc.department_id, d.name, cc.capacity, cc.clinic_days FROM clinic_capacity cc JOIN departments d ON cc.department_id = d.id ORDER BY d.name ASC");
while ($row = $clinic_query->fetch_assoc()) {
    $departments[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<?php include 'components/head.php'; ?>
<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <aside id="layout-menu" class="layout-menu menu-vertical bg-menu-theme">
            <?php include 'components/app_brand.php'; ?>
            <?php include 'components/side_bar.php'; ?>
        </aside>

        <div class="layout-page">
            <?php include 'components/nav_bar.php'; ?>
            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="card mt-4">
                        <div class="card-header"><h5>Search Confirmed Bookings</h5></div>
                        <div class="card-body">
                            <form id="searchForm">
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Clinic</label>
                                        <select name="search_clinic" id="search_clinic" class="form-control" required>
                                            <option value="">-- Select Clinic --</option>
                                            <?php foreach ($departments as $dept): ?>
                                                <option value="<?= htmlspecialchars($dept['name']) ?>">
                                                    <?= htmlspecialchars($dept['name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Start Date</label>
                                        <input type="date" name="start_date" id="start_date" class="form-control" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">End Date</label>
                                        <input type="date" name="end_date" id="end_date" class="form-control" required>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button type="submit" class="btn btn-success w-100">Search</button>
                                    </div>
                                </div>
                            </form>

                            <div class="row mb-3" id="exportSection" style="display: none;">
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-outline-primary w-100" id="exportPdfBtn">Export PDF</button>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-outline-success w-100" id="exportExcelBtn">Export Excel</button>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered" id="resultsTable" style="display: none;">
                                    <thead>
                                    <tr>
                                        <th>Booking Date</th>
                                        <th>Patient Name</th>
                                        <th>Patient ID</th>
                                        <th>Visit Type</th>
                                        <th>Priority</th>
                                        <th>Overbooked</th>
                                        <th>Source</th>
                                        <th>Reported By</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Comments</th>
                                    </tr>
                                    </thead>
                                    <tbody id="resultsBody"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="content-backdrop fade"></div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('searchForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const clinic = document.getElementById('search_clinic').value;
    const start = document.getElementById('start_date').value;
    const end = document.getElementById('end_date').value;

    fetch(`search_confirmed_bookings.php?clinic=${encodeURIComponent(clinic)}&start=${start}&end=${end}`)
        .then(res => res.json())
        .then(data => {
            const tbody = document.getElementById('resultsBody');
            const table = document.getElementById('resultsTable');
            const exportSection = document.getElementById('exportSection');

            tbody.innerHTML = '';
            exportSection.style.display = 'none';

            if (data.length > 0) {
                data.forEach(row => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${row.booking_date}</td>
                        <td>${row.patient_name}</td>
                        <td>${row.patient_id}</td>
                        <td>${row.visit_type}</td>
                        <td>${row.booking_priority}</td>
                        <td>${row.is_overbooked == 1 ? 'Yes' : 'No'}</td>
                        <td>${row.patient_source}</td>
                        <td>${row.reported_by}</td>
                        <td>${row.phone_number}</td>
                        <td>${row.email}</td>
                        <td>${row.comments || ''}</td>
                    `;
                    tbody.appendChild(tr);
                });

                table.style.display = 'table';
                exportSection.style.display = 'flex';

                document.getElementById('exportPdfBtn').onclick = function () {
                    window.open(`search_confirmed_bookings.php?clinic=${encodeURIComponent(clinic)}&start=${start}&end=${end}&export=pdf`, '_blank');
                };

                document.getElementById('exportExcelBtn').onclick = function () {
                    window.open(`search_confirmed_bookings.php?clinic=${encodeURIComponent(clinic)}&start=${start}&end=${end}&export=excel`, '_blank');
                };

            } else {
                tbody.innerHTML = `<tr><td colspan="11" class="text-center">No confirmed bookings found.</td></tr>`;
                table.style.display = 'table';
            }
        })
        .catch(err => {
            console.error(err);
            alert("Error fetching confirmed bookings.");
        });
});
</script>

<?php include 'components/script.php'; ?>
</body>
</html>
