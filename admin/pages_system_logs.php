<?php
session_start();
include('conf/config.php');
include('conf/checklogin.php');
check_login();
$admin_id = $_SESSION['admin_id'];
?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr"
  data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template-free"
  data-style="light">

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

            <div class="card">
              <h5 class="card-header">Client Report Submission Logs</h5>
              <div class="table-responsive p-3">
                <table id="export" class="table table-hover table-bordered table-striped">
                  <thead class="thead-dark">
                    <tr>
                      <th>#</th>
                      <th>Date</th>
                      <th>Nurse Name</th>
                      <th>Ward</th>
                      <th>Report Type</th>
                      <th>Time Submitted</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $cnt = 1;
                    $query = "
                      SELECT ws.created_at, ws.client_name, ic.ward, 'Ward Daily Report' AS report_type
                      FROM ward_daily_stats ws
                      JOIN ib_clients ic ON ws.client_name = ic.name

                      UNION ALL

                      SELECT ar.created_at, ar.client_name, ic.ward, 'Admission Report' AS report_type
                      FROM admission_report ar
                      JOIN ib_clients ic ON ar.client_name = ic.name

                      UNION ALL

                      SELECT pr.created_at, pr.client_name, ic.ward, 'Patient Report' AS report_type
                      FROM patient_reports pr
                      JOIN ib_clients ic ON pr.client_name = ic.name

                      UNION ALL

                      SELECT sr.created_at, sr.client_name, sr.ward, 'Surgical Report' AS report_type
                      FROM surgical_reports sr
                      JOIN ib_clients ic ON sr.client_name = ic.name

                      ORDER BY created_at DESC
                    ";
                    $stmt = $mysqli->prepare($query);
                    $stmt->execute();
                    $res = $stmt->get_result();

                    while ($row = $res->fetch_assoc()) {
                      $dateOnly = date('Y-m-d', strtotime($row['created_at']));
                      $timeOnly = date('h:i A', strtotime($row['created_at']));
                    ?>
                      <tr>
                        <td><?= $cnt++; ?></td>
                        <td><?= $dateOnly; ?></td>
                        <td><?= htmlspecialchars($row['client_name']); ?></td>
                        <td><?= htmlspecialchars($row['ward']); ?></td>
                        <td><?= htmlspecialchars($row['report_type']); ?></td>
                        <td><?= $timeOnly; ?></td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="content-backdrop fade"></div>
        </div>
      </div>
    </div>

    <div class="layout-overlay layout-menu-toggle"></div>
  </div>

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

  <?php include 'components/script.php'; ?>

  <!-- DataTables & Export Scripts -->
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.70/vfs_fonts.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

  <!-- DataTable Initialization -->
  <script>
    $(document).ready(function () {
      $('#export').DataTable({
        dom: '<"row mb-2"<"col-md-6"B><"col-md-6"f>>rt<"row mt-2"<"col-md-5"i><"col-md-7"p>>',
        buttons: [
          {
            extend: 'excelHtml5',
            className: 'btn btn-outline-success btn-sm',
            title: 'Client Report Submission Logs'
          },
          {
            extend: 'print',
            className: 'btn btn-outline-primary btn-sm',
            title: 'Client Report Submission Logs'
          },
          {
            extend: 'pdfHtml5',
            className: 'btn btn-outline-danger btn-sm',
            title: 'Nurse Covering Report Submission Logs',
            orientation: 'landscape',
            pageSize: 'A4',
            exportOptions: { columns: [0, 1, 2, 3, 4, 5] },
            customize: function (doc) {
              doc.pageMargins = [40, 80, 40, 40];
              doc.defaultStyle.fontSize = 10;
              doc.styles.tableHeader = {
                fontSize: 11,
                bold: true,
                fillColor: '#eeeeee',
                color: 'black',
                alignment: 'center',
              };

              doc.content.splice(0, 0, {
                text: [
                  { text: 'STATE DEPARTMENT FOR MEDICAL SERVICES\n', fontSize: 14, bold: true, alignment: 'center' },
                  { text: 'JARAMOGI OGINGA ODINGA TEACHING & REFERRAL HOSPITAL\n\n', fontSize: 12, alignment: 'center' }
                ]
              });

              const tableNode = doc.content.find(node => node.table);
              if (tableNode) {
                tableNode.layout = {
                  hLineWidth: function () { return 0.5; },
                  vLineWidth: function () { return 0.5; },
                  hLineColor: function () { return '#aaa'; },
                  vLineColor: function () { return '#aaa'; },
                  paddingLeft: function () { return 6; },
                  paddingRight: function () { return 6; },
                  paddingTop: function () { return 4; },
                  paddingBottom: function () { return 4; },
                  fillColor: function (rowIndex) {
                    return (rowIndex % 2 === 0) ? null : '#f9f9f9';
                  }
                };

                tableNode.table.widths = ['5%', '15%', '25%', '20%', '20%', '15%'];
                tableNode.alignment = 'center';
              }
            }
          }
        ],
        language: {
          paginate: { previous: '&lt;', next: '&gt;' },
          info: "Showing page _PAGE_ of _PAGES_",
          search: "Search:",
          lengthMenu: "Results: _MENU_",
        },
        lengthMenu: [7, 10, 20, 50],
        pageLength: 10,
        stripeClasses: []
      });
    });
  </script>
</body>
</html>
