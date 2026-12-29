<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
$link = require_once 'db_connection.php';
$type = $_POST['export_format'] ?? ($_GET['type'] ?? 'excel');
$type = strtolower($type);
$sql = "SELECT id, email_address, signup_date, is_active 
        FROM " . EMAIL_LIST_TABLE . " 
        ORDER BY id ASC";
$result = $link->query($sql);
if (!$result) {
    die("Error fetching data: " . $link->error);
}
if ($type === 'excel') {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->fromArray(['ID', 'Email Address', 'Signup Date', 'Is Active'], NULL, 'A1');
    $row_num = 2;
    while ($row = $result->fetch_assoc()) {
        $sheet->setCellValue("A$row_num", $row['id']);
        $sheet->setCellValue("B$row_num", $row['email_address']);
        $sheet->setCellValue("C$row_num", $row['signup_date']);
        $sheet->setCellValue("D$row_num", $row['is_active'] ? 'Yes' : 'No');
        $row_num++;
    }
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="email_list.xlsx"');
    header('Cache-Control: max-age=0');
    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    $link->close();
    exit;
} elseif ($type === 'csv') {
    $filename = "email_list_" . date('Ymd_His') . ".csv";
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header("Pragma: no-cache");
    header("Expires: 0");
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Email Address', 'Signup Date', 'Is Active']);
    mysqli_data_seek($result, 0);
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['id'],
            $row['email_address'],
            $row['signup_date'],
            ($row['is_active'] ? 'Yes' : 'No')
        ]);
    }
    fclose($output);
    $link->close();
    exit;
} else {

    echo "Invalid export type. Use ?type=excel or ?type=csv, or submit the form.";
}
$link->close();
?>