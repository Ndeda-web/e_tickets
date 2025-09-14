<?php
require_once 'conf/config.php';
require_once 'vendor/autoload.php';
use Dompdf\Dompdf;

$id = $_GET['id'] ?? '';
$type = $_GET['type'] ?? '';

if (!$id || !in_array($type, ['pdf', 'csv'])) {
    exit('Invalid request');
}

$stmt = $mysqli->prepare("SELECT * FROM mortality_review WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$record = $result->fetch_assoc();
$stmt->close();

if (!$record) {
    exit('Record not found.');
}

$fields = [
    'Patient Name' => $record['patient_name'],
    'Sex' => $record['sex'],
    'Age' => $record['age'],
    'DFA' => $record['dfa'],
    'IP No' => $record['ip_no'],
    'Ward' => $record['ward'],
    'Date of Death' => $record['dod'],
    'Diagnosis' => $record['diagnosis']
];

if ($type === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="patient_'. $id .'.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, array_keys($fields));
    fputcsv($output, array_values($fields));
    fclose($output);
    exit;
}

if ($type === 'pdf') {
    ob_start(); ?>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; }
        h2, p { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 4px; text-align: left; }
    </style>
    <h2>JOOTRH Hospital</h2>
    <p><strong>Mortality Review - Patient Record</strong></p>
    <table>
        <?php foreach ($fields as $label => $value): ?>
            <tr>
                <th><?= htmlspecialchars($label) ?></th>
                <td><?= htmlspecialchars($value) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <?php
    $html = ob_get_clean();
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4');
    $dompdf->render();
    $dompdf->stream("patient_record_$id.pdf", ["Attachment" => true]);
    exit;
}
