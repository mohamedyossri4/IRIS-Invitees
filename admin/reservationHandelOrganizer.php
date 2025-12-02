<?php
include('config/db_config.php');
include("config/info.php");

if ($_GET['a'] == 'checkin') {
    $r = $_GET['r'];

    $mysqli = new mysqli($servername, $dbUser, $dbPass, $dbname);
    if ($mysqli->connect_error) {
        exit('Could not connect');
    }
    mysqli_query($mysqli, "SET NAMES 'utf8';");

    // Get invitee info
    $sql = "select aa.inv_id,aa.inv_fullname_en,bb.grp_id 
            from invitees aa,inviter_group_detail bb 
            where aa.invited_by = bb.inviter_name and aa.inv_id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("s", $r);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($invId, $invFullnameEn,$grpId);
    $stmt->fetch();
    $stmt->close();

    echo '
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h4 class="modal-title" id="myModalLabel">Event Assign</h4> 
    </div>
    <div class="modal-body">
        <form method="POST">
            <h4>Invitee Name: <strong>' . htmlspecialchars($invFullnameEn) . '</strong></h4>
            <h4>Event Name:
            <select class="form-control" name="evtId" required>
                <option value="" disabled selected>Select Event Name</option>';

    $eventQuery = "SELECT evt_id, evt_name FROM events where evt_status = 'Active'";
    $result = $mysqli->query($eventQuery);
    while ($row = $result->fetch_assoc()) {
        echo "<option value='" . htmlspecialchars($row['evt_id']) . "'>" . htmlspecialchars($row['evt_name']) . "</option>";
    }
    echo '</select></h4>
            <div class="modal-footer">
                <input type="hidden" name="invId" value="' . htmlspecialchars($invId) . '">
                <input type="hidden" name="grpId" value="' . htmlspecialchars($grpId) . '">
                <button type="submit" class="btn btn-success btn-outline btn-rounded m-r-20" name="submitForApproval">Submit for Approval</button> 
        </form> 
    </div>
    </div>
    ';
    
    
    
    //     echo '
    // <div class="modal-header">
    //     <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
    //     <h4 class="modal-title" id="myModalLabel">Checkin</h4> 
    // </div>
    // <div class="modal-body">
    //     <form method="POST">
    //         <h4>Invitee Name: <strong>' . htmlspecialchars($invFullnameEn) . '</strong></h4>
    //         ';


    // echo '
    //         <div class="modal-footer">
    //             <input type="hidden" name="invId" value="' . htmlspecialchars($invId) . '">
    //             <input type="hidden" name="grpId" value="' . htmlspecialchars($grpId) . '">
    //             <button type="submit" class="btn btn-success btn-outline btn-rounded m-r-20" name="checkIn">Checkin</button> 
    //     </form> 
    // </div>
    // </div>
    // ';

    $mysqli->close();
}


if($_GET['a'] == 'cancel' )
{
    $r = $_GET['r'];

    $mysqli = new mysqli($servername, $dbUser , $dbPass, $dbname);
    if($mysqli->connect_error) {
        exit('Could not connect');
    }
    mysqli_query($mysqli, "SET NAMES 'utf8';");
    $sql = "SELECT inv_id,inv_fullname_en FROM invitees 
            WHERE checkedin_on is not null
            AND inv_id = ?;";

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("s",$r);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($invId,$invFullnameEn);
    $stmt->fetch();
    $stmt->close();

    echo'
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h4 class="modal-title" id="myModalLabel">Cancel for '.$invFullnameEn.'</h4> 
    </div>
    <div class="modal-body">
        <h4>Invitee Name: <strong>'.$invFullnameEn.'</strong></h4>
        <form  method="POST">
            <div class="modal-footer">
            
                    <input type="hidden" name="invId" value='.$invId.'>
                    <button type="submit" class="btn btn-danger btn-outline btn-rounded m-r-20" name="cancel">Cancel</button> 
            </form> 
    </div>
    </div>
';

}

?>

