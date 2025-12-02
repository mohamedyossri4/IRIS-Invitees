<?php
include("../config/db_config.php");
include("../config/info.php");
$conn = new mysqli($servername, $dbUser, $dbPass);
mysqli_select_db($conn, $dbname);
mysqli_query($conn, "SET NAMES 'utf8';");
mysqli_query($conn,"SET CHARACTER SET 'utf-8'");


$setSql = "select inv_mobile from invitees where checkedin_by is not null";
$setRec = mysqli_query($conn, $setSql);
$columnHeader = '';
$columnHeader = "Mobile" . "\t";

$setData = '';

while ($rec = mysqli_fetch_row($setRec)) {

    $rowData = '';
    mysqli_query($conn, "SET NAMES 'utf8';");
    foreach ($rec as $value) {
        $value = '"' . $value . '"' . "\t";
        $rowData .= $value;
    }
    $setData .= trim($rowData) . "\n";
}

header('Content-Encoding: UTF-8');
header('Content-type: application/vnd.ms-excel; charset=UTF-8');
header('Content-Disposition: attachment; filename=Checked In.xls');
echo ucwords($columnHeader) . "\n" . $setData . "\n";


?>