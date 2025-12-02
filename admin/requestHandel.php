<?php
include('config/db_config.php');
include("config/info.php");

if($_GET['a'] == 'approve' )
{
    $r = $_GET['r'];

    $mysqli = new mysqli($servername, $dbUser , $dbPass, $dbname);
    if($mysqli->connect_error) {
        exit('Could not connect');
    }
    mysqli_query($mysqli, "SET NAMES 'utf8';");
    $sql = "select aa.id,aa.inv_status,cc.inv_fullname_en,bb.evt_name,cc.inv_id from events_invitees aa,events bb, invitees cc
            where aa.evt_id = bb.evt_id
            and aa.inv_id = cc.inv_id
            and aa.id = ?";

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("s",$r);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id,$invStatus,$inviteeFullName,$eventName,$invId);
    $stmt->fetch();
    $stmt->close();

    echo'
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h4 class="modal-title" id="myModalLabel">Approval for '.$inviteeFullName.$id.'</h4> 
    </div>
    <div class="modal-body">
        <h4>Invitee Name: <strong>'.$inviteeFullName.'</strong></h4>
        <h4>Event: <strong>'.$eventName.'</strong></h4>
    </div>
    <div class="modal-footer">
        <form action="inviteeDir.php" method="POST">
            <input type="hidden" name="id" value='.$id.'>
            <input type="hidden" name="invId" value='.$invId.'>
            <button type="submit" class="btn btn-success btn-outline btn-rounded m-r-20" name="approve">Approve</button>
        </form>
    </div>';

}
if($_GET['a'] == 'reject' )
{
    $r = $_GET['r'];

    $mysqli = new mysqli($servername, $dbUser , $dbPass, $dbname);
    if($mysqli->connect_error) {
        exit('Could not connect');
    }
    mysqli_query($mysqli, "SET NAMES 'utf8';");
    $sql = "select aa.id,aa.inv_status,cc.inv_fullname_en,bb.evt_name,cc.inv_id from events_invitees aa,events bb, invitees cc
            where aa.evt_id = bb.evt_id
            and aa.inv_id = cc.inv_id
            and aa.id = ?";

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("s",$r);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id,$invStatus,$inviteeFullName,$eventName,$invId);
    $stmt->fetch();
    $stmt->close();

    echo'
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h4 class="modal-title" id="myModalLabel">Reject for '.$inviteeFullName.$id.'</h4> 
    </div>
    <div class="modal-body">
        <h4>Invitee Name: <strong>'.$inviteeFullName.'</strong></h4>
        <h4>Event: <strong>'.$eventName.'</strong></h4>
    </div>
    <div class="modal-footer">
        <form action="inviteeDir.php" method="POST">
            <input type="hidden" name="id" value='.$id.'>
            <input type="hidden" name="invId" value='.$invId.'>
            <button type="submit" class="btn btn-danger btn-outline btn-rounded m-r-20" name="reject">Reject</button>
        </form>
    </div>';

}

?>

