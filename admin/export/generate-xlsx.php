<?php
require '../../config/config.php';
// CONNECT TO DATABASE
// ! CHANGE THESE SETTINGS TO YOUR OWN !
define('DB_HOST', 'localhost');
define('DB_NAME', 'routex_db');
define('DB_CHARSET', 'utf8');
define('DB_USER', 'routex_admin_db');
define('DB_PASSWORD', 'Oracle995@');
//define('DB_HOST', $servername);
//define('DB_NAME', $dbname);
//define('DB_CHARSET', 'utf8');
//define('DB_USER', $username);
//define('DB_PASSWORD', $password);
$pdo = new PDO(
    "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET,
    DB_USER, DB_PASSWORD, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => true,
    ]
);

// CREATE PHPSPREADSHEET OBJECT
require "index.php";
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// CREATE A NEW SPREADSHEET + POPULATE DATA
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Exported Data');
$stmt = $pdo->prepare("SELECT awb_no, awb_pickup, awb_pieces, awb_weight, awb_shp_acc, awb_shp_company, awb_shp_cont, awb_shp_mob, awb_shp_ref, awb_shp_add, awb_org, org_desc, awb_rec_company, awb_rec_cont, awb_rec_mob, awb_rec_ref, awb_rec_add, awb_dest, dest_desc, awb_desc_goods, awb_notes as Remarks, awb_cod
 , awb_charge, awb_total, latest_branch, latest_courier, latest_sheet_no, latest_status, latest_status_desc, latest_status_comment,latest_pod FROM awb");
$stmt->execute();
$i = 2;
$sheet->setCellValue('A' . 1, 'AWB');
$sheet->setCellValue('B' . 1, 'Pickup');
$sheet->setCellValue('C' . 1, 'Pieces');
$sheet->setCellValue('D' . 1, 'Weight');
$sheet->setCellValue('E' . 1, 'Shipper Account');
$sheet->setCellValue('F' . 1, 'Shipper Company');
$sheet->setCellValue('G' . 1, 'Shipper Contact');
$sheet->setCellValue('H' . 1, 'Shipper Mobile');
$sheet->setCellValue('I' . 1, 'Shipper Ref');
$sheet->setCellValue('J' . 1, 'Shipper Address');
$sheet->setCellValue('K' . 1, 'ORG');
$sheet->setCellValue('L' . 1, 'ORG Description');
$sheet->setCellValue('M' . 1, 'Receiver Company');
$sheet->setCellValue('N' . 1, 'Receiver Contact');
$sheet->setCellValue('O' . 1, 'Receiver Mobile');
$sheet->setCellValue('P' . 1, 'Receiver Ref');
$sheet->setCellValue('Q' . 1, 'Receiver Address');
$sheet->setCellValue('R' . 1, 'Dest');
$sheet->setCellValue('S' . 1, 'Dest Description');
$sheet->setCellValue('T' . 1, 'Description of goods');
$sheet->setCellValue('U' . 1, 'Remarks');
$sheet->setCellValue('V' . 1, 'COD');
$sheet->setCellValue('W' . 1, 'Charge');
$sheet->setCellValue('X' . 1, 'Total');
$sheet->setCellValue('Y' . 1, 'Branch');
$sheet->setCellValue('Z' . 1, 'Courier name');
$sheet->setCellValue('AA' . 1, 'Sheet no');
$sheet->setCellValue('AB' . 1, 'Status');
$sheet->setCellValue('AC' . 1, 'Status description');
$sheet->setCellValue('AD' . 1, 'Status comment');
$sheet->setCellValue('AE' . 1, 'POD');

while ($row = $stmt->fetch(PDO::FETCH_NAMED)) {
    $sheet->setCellValue('A' . $i, $row['awb_no']);
    $sheet->setCellValue('B' . $i, $row['awb_pickup']);
    $sheet->setCellValue('C' . $i, $row['awb_pieces']);
    $sheet->setCellValue('D' . $i, $row['awb_weight']);
    $sheet->setCellValue('E' . $i, $row['awb_shp_acc']);
    $sheet->setCellValue('F' . $i, $row['awb_shp_company']);
    $sheet->setCellValue('G' . $i, $row['awb_shp_cont']);
    $sheet->setCellValue('H' . $i, $row['awb_shp_mob']);
    $sheet->setCellValue('I' . $i, $row['awb_shp_ref']);
    $sheet->setCellValue('J' . $i, $row['awb_shp_add']);
    $sheet->setCellValue('K' . $i, $row['awb_org']);
    $sheet->setCellValue('L' . $i, $row['org_desc']);
    $sheet->setCellValue('M' . $i, $row['awb_rec_company']);
    $sheet->setCellValue('N' . $i, $row['awb_rec_cont']);
    $sheet->setCellValue('O' . $i, $row['awb_rec_mob']);
    $sheet->setCellValue('P' . $i, $row['awb_rec_ref']);
    $sheet->setCellValue('Q' . $i, $row['awb_rec_add']);
    $sheet->setCellValue('R' . $i, $row['awb_dest']);
    $sheet->setCellValue('S' . $i, $row['dest_desc']);
    $sheet->setCellValue('T' . $i, $row['awb_desc_goods']);
    $sheet->setCellValue('U' . $i, $row['Remarks']);
    $sheet->setCellValue('V' . $i, $row['awb_cod']);
    $sheet->setCellValue('W' . $i, $row['awb_charge']);
    $sheet->setCellValue('X' . $i, $row['awb_total']);
    $sheet->setCellValue('Y' . $i, $row['latest_branch']);
    $sheet->setCellValue('Z' . $i, $row['latest_courier']);
    $sheet->setCellValue('AA' . $i, $row['latest_sheet_no']);
    $sheet->setCellValue('AB' . $i, $row['latest_status']);
    $sheet->setCellValue('AC' . $i, $row['latest_status_desc']);
    $sheet->setCellValue('AD' . $i, $row['latest_status_comment']);
    $sheet->setCellValue('AE' . $i, $row['latest_pod']);
    $i++;
}
$stmt->closeCursor();

// OUTPUT
$writer = new Xlsx($spreadsheet);
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Exported Data.xlsx"');
header('Cache-Control: max-age=0');
header('Expires: Fri, 11 Nov 2011 11:11:11 GMT');
header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
header('Cache-Control: cache, must-revalidate');
header('Pragma: public');
$writer->save('php://output');
?>