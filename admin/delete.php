<?php

include('config/db_config.php');
include("config/info.php");
session_start();

$attId = $_GET['i'];
$resId = $_GET['r'];
$stmt = $conn->prepare("update iris_attachements set is_deleted = 'Y' where att_id ='$attId'");
if($stmt->execute())
{
    header("Location: reservationEdit.php?act=edit&&res=$resId");
}
                          



?>