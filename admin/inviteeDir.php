<?php
include('config/db_config.php');
include('config/info.php');
session_start();

$pageName = "Invitees";
$pageTitle = $appName.' | '.$pageName;


if(!isset($_SESSION['id']))
{
    header('location: ../');
}

$loggedInRole = $_SESSION['usrRole'];
$grpId = $_SESSION['grpId'];
$searchMobile = null;
$searchName = null;
$searchInviter = null;

if(isset($_POST['submit']))
{
    header('location: reservationNew.php');
}

elseif (isset($_POST['search']))
{
    $searchMobile = $_POST['searchMobile'];
    $searchName =  $_POST['searchName'];
    $searchInviter =  $_POST['searchInviter'];
}
if(isset($_POST['checkin']))
{
    $invId = $_POST['invId'];
    if(isset($_POST['actualGuests']))
        {$actualGuests = $_POST['actualGuests'];}
    else {$actualGuests = 0;}
    $loggedInUser=$_SESSION['id'];

    $stmt = $conn->prepare("update invitees set inv_actual_pax = ?,checkedin_by = ?,checkedin_on = now() where inv_id = ? ");
    $stmt->bindParam(1, $actualGuests);
    $stmt->bindParam(2, $loggedInUser);
    $stmt->bindParam(3, $invId);
    // $stmt->bindParam(3, $chekedInOn);
    

    if($stmt->execute())
    {
        $stmt = $conn->prepare("SELECT inv_id, inv_fullname_en, inv_mobile,title FROM invitees
                                where inv_id = $invId");
		$stmt->execute();
			while ($row = $stmt->fetch()) 
				{
                    $guestNameEn =$row['inv_fullname_en'];
                    $guestMobile = $row['inv_mobile'];
                    $guestTitle = $row['title'];
                }

        $url = 'https://smssmartegypt.com/sms//api/json';

        //Initiate cURL.
        $ch = curl_init($url);

        //The JSON data.
        $jsonData = array(
            'username' =>'mohamed.yousri@iris-eg.com',
            'password' =>'Ahmedhanan995@',
            'sendername' =>"Hyatt Cairo",
            'mobiles'=> $guestMobile,
            'message'=> $smsWelcome
        );

        //Encode the array into JSON.
        $jsonDataEncoded = json_encode($jsonData);

        //Tell cURL that we want to send a POST request.
        curl_setopt($ch, CURLOPT_POST, 1);

        //Attach our encoded JSON string to the POST fields.
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDataEncoded);

        //Set the content type to application/json
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json')); 

        //Execute the request
        $result = curl_exec($ch);

    
                    $url = 'https://api.chat-api.com/instance370039/sendMessage?token=ajt8ewdn2tkawzfj';

                    //Initiate cURL.
                    $ch = curl_init($url);

                    if($guestMobile == 0 or empty($guestMobile))
                    {
                       //The JSON data.
                        $jsonData = array(
                            'phone'=> '201277665500',
                            'body'=> $guestTitle.' '.$guestNameEn.' checked in with NO MOBILE'
                    ); 
                    }
                    
                    else
                    {
                        //The JSON data.
                    $jsonData = array(
                        'phone'=> '201277665500',
                        'body'=> $guestTitle.' '.$guestNameEn.' has been checked in with mobile:'.$guestMobile
                    );
                    }
                    

                    //Encode the array into JSON.
                    $jsonDataEncoded = json_encode($jsonData);

                    //Tell cURL that we want to send a POST request.
                    curl_setopt($ch, CURLOPT_POST, 1);

                    //Attach our encoded JSON string to the POST fields.
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDataEncoded);

                    //Set the content type to application/json
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json')); 

                    //Execute the request
                    $result = curl_exec($ch);


                    $url = 'https://api.chat-api.com/instance370039/sendMessage?token=ajt8ewdn2tkawzfj';

                    //Initiate cURL.
                    $ch = curl_init($url);

                    if($guestMobile == 0 or empty($guestMobile))
                    {
                       //The JSON data.
                        $jsonData = array(
                            'phone'=> '201027949490',
                            'body'=> $guestTitle.' '.$guestNameEn.' checked in with NO MOBILE'
                    ); 
                    }

                    else 
                    {
                        //The JSON data.
                    $jsonData = array(
                        'phone'=> '201027949490',
                        'body'=> $guestTitle.' '.$guestNameEn.' has been checked in with mobile:'.$guestMobile
                    );
                    }

                    

                    //Encode the array into JSON.
                    $jsonDataEncoded = json_encode($jsonData);

                    //Tell cURL that we want to send a POST request.
                    curl_setopt($ch, CURLOPT_POST, 1);

                    //Attach our encoded JSON string to the POST fields.
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDataEncoded);

                    //Set the content type to application/json
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json')); 

                    //Execute the request
                    $result = curl_exec($ch);

                    $url = 'https://api.chat-api.com/instance370039/sendMessage?token=ajt8ewdn2tkawzfj';

                    //Initiate cURL.
                    $ch = curl_init($url);

                    if($guestMobile == 0 or empty($guestMobile))
                    {
                       //The JSON data.
                        $jsonData = array(
                            'phone'=> '201000099232',
                            'body'=> $guestTitle.' '.$guestNameEn.' checked in with NO MOBILE'
                    ); 
                    }

                    else
                    {
                    //The JSON data.
                    $jsonData = array(
                        'phone'=> '201000099232',
                        'body'=> $guestTitle.' '.$guestNameEn.' has been checked in with mobile:'.$guestMobile
                    );
                    }


                    //Encode the array into JSON.
                    $jsonDataEncoded = json_encode($jsonData);

                    //Tell cURL that we want to send a POST request.
                    curl_setopt($ch, CURLOPT_POST, 1);

                    //Attach our encoded JSON string to the POST fields.
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDataEncoded);

                    //Set the content type to application/json
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json')); 

                    //Execute the request
                    $result = curl_exec($ch);



        unset($_POST);
        header("Location: http://invitees.barrancocairo.com/admin/inviteesDir.php");
    }
    
}

if(isset($_POST['newCheckin']))
{

    $newGuestName = $_POST['newGuestName'];
    $loggedInUser=$_SESSION['id'];

    if(isset($_POST['newGuestMobile']))
        {$newGuestMobile = $_POST['newGuestMobile'];}
    else {$newGuestMobile = 0;}
    


    $stmt = $conn->prepare("insert into invitees (inv_fullname_en,inv_mobile,walkin_yn,created_by,created_on,checkedin_on,checkedin_by) values(?,?,'Y',?,now(),now(),?)");
    $stmt->bindParam(1, $newGuestName);
    $stmt->bindParam(2, $newGuestMobile);
    $stmt->bindParam(3, $loggedInUser);
    $stmt->bindParam(4, $loggedInUser);
  

    if($stmt->execute())
    {
        // $url = 'https://smssmartegypt.com/sms//api/json';

        // //Initiate cURL.
        // $ch = curl_init($url);

        // //The JSON data.
        // $jsonData = array(
        //     'username' =>'mohamed.yousri@iris-eg.com',
        //     'password' =>'Ahmedhanan995@',
        //     'sendername' =>"Hyatt Cairo",
        //     'mobiles'=> $newGuestMobile,
        //     'message'=>'Welcome '.$guestNameEn.' to Hyatt Regency Cairo West'
        // );

        // //Encode the array into JSON.
        // $jsonDataEncoded = json_encode($jsonData);

        // //Tell cURL that we want to send a POST request.
        // curl_setopt($ch, CURLOPT_POST, 1);

        // //Attach our encoded JSON string to the POST fields.
        // curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDataEncoded);

        // //Set the content type to application/json
        // curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json')); 

        // //Execute the request
        // $result = curl_exec($ch);

    
                    $url = 'https://api.chat-api.com/instance370039/sendMessage?token=ajt8ewdn2tkawzfj';

                    //Initiate cURL.
                    $ch = curl_init($url);

                    if($newGuestMobile == 0 or empty($newGuestMobile))
                    {
                       //The JSON data.
                        $jsonData = array(
                            'phone'=> '201277665500',
                            'body'=> $newGuestName.' checked in with NO MOBILE'
                    ); 
                    }
                    
                    else
                    {
                        //The JSON data.
                    $jsonData = array(
                        'phone'=> '201277665500',
                        'body'=> $newGuestName.' has been checked in with mobile: '.$newGuestMobile
                    );
                    }
                    

                    //Encode the array into JSON.
                    $jsonDataEncoded = json_encode($jsonData);

                    //Tell cURL that we want to send a POST request.
                    curl_setopt($ch, CURLOPT_POST, 1);

                    //Attach our encoded JSON string to the POST fields.
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDataEncoded);

                    //Set the content type to application/json
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json')); 

                    //Execute the request
                    $result = curl_exec($ch);


                    $url = 'https://api.chat-api.com/instance370039/sendMessage?token=ajt8ewdn2tkawzfj';

                    //Initiate cURL.
                    $ch = curl_init($url);

                    if($newGuestMobile == 0 or empty($newGuestMobile))
                    {
                       //The JSON data.
                        $jsonData = array(
                            'phone'=> '201027949490',
                            'body'=> $newGuestName.' checked in with NO MOBILE'
                    ); 
                    }

                    else 
                    {
                        //The JSON data.
                    $jsonData = array(
                        'phone'=> '201027949490',
                        'body'=> $newGuestName.' has been checked in with mobile: '.$newGuestMobile
                    );
                    }

                    

                    //Encode the array into JSON.
                    $jsonDataEncoded = json_encode($jsonData);

                    //Tell cURL that we want to send a POST request.
                    curl_setopt($ch, CURLOPT_POST, 1);

                    //Attach our encoded JSON string to the POST fields.
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDataEncoded);

                    //Set the content type to application/json
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json')); 

                    //Execute the request
                    $result = curl_exec($ch);

                    $url = 'https://api.chat-api.com/instance370039/sendMessage?token=ajt8ewdn2tkawzfj';

                    //Initiate cURL.
                    $ch = curl_init($url);

                    if($newGuestMobile == 0 or empty($newGuestMobile))
                    {
                       //The JSON data.
                        $jsonData = array(
                            'phone'=> '201000099232',
                            'body'=>$newGuestName.' checked in with NO MOBILE'
                    ); 
                    }

                    else
                    {
                    //The JSON data.
                    $jsonData = array(
                        'phone'=> '201000099232',
                        'body'=>$newGuestName.' has been checked in with mobile: '.$newGuestMobile
                    );
                    }


                    //Encode the array into JSON.
                    $jsonDataEncoded = json_encode($jsonData);

                    //Tell cURL that we want to send a POST request.
                    curl_setopt($ch, CURLOPT_POST, 1);

                    //Attach our encoded JSON string to the POST fields.
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDataEncoded);

                    //Set the content type to application/json
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json')); 

                    //Execute the request
                    $result = curl_exec($ch);



        unset($_POST);
        header("Location: inviteesDir.php");
    }
    
}

if(isset($_POST['approve']))
{
    $id =  $_POST['id'];
    $invId =  $_POST['invId'];
    $loggedInUser=$_SESSION['id'];
  
    $stmt = $conn->prepare("update events_invitees set inv_status = 'Approve' where id = ?");
    $stmt->bindParam(1, $id); 

    if($stmt->execute())
    {
        $logCode = 'DIRECTOR_APPROVE';
        $logDesc = 'Director Approve invitee id: '.$invId;
        $stmt = $conn->prepare("insert into sys_log(log_code,log_desc,inv_id,created_by) values (?,?,?,?)");
        $stmt->bindParam(1, $logCode);
        $stmt->bindParam(2, $logDesc); 
        $stmt->bindParam(3, $invId); 
        $stmt->bindParam(4, $loggedInUser);
        if($stmt->execute())
        {
            unset($_POST);
            header("Location: inviteeDir.php");
        }
    }
}
if(isset($_POST['reject']))
{
    $id =  $_POST['id'];
    $invId =  $_POST['invId'];
    $loggedInUser=$_SESSION['id'];
  
    $stmt = $conn->prepare("update events_invitees set inv_status = 'Reject' where id = ?");
    $stmt->bindParam(1, $id); 

    if($stmt->execute())
    {
        $logCode = 'DIRECTOR_REJECT';
        $logDesc = 'Director Reject invitee id: '.$invId;
        $stmt = $conn->prepare("insert into sys_log(log_code,log_desc,inv_id,created_by) values (?,?,?,?)");
        $stmt->bindParam(1, $logCode);
        $stmt->bindParam(2, $logDesc); 
        $stmt->bindParam(3, $invId); 
        $stmt->bindParam(4, $loggedInUser);
        if($stmt->execute())
        {
            unset($_POST);
            header("Location: inviteeDir.php");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="../plugins/images/favicon.png">
    <title><?php echo $pageTitle;?></title>
    <!-- ===== Bootstrap CSS ===== -->
    <link href="bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- ===== Plugin CSS ===== -->
    <link href="../plugins/components/datatables/jquery.dataTables.min.css" rel="stylesheet" type="text/css" />
    <link href="https://cdn.datatables.net/buttons/1.2.2/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css" />
    <!-- ===== Animation CSS ===== -->
    <link href="css/animate.css" rel="stylesheet">
    <!-- ===== Custom CSS ===== -->
    <link href="css/style.css" rel="stylesheet">
    <!-- ===== Color CSS ===== -->
    <link href="<?php echo $themeColor;?>" id="theme" rel="stylesheet">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<body class="mini-sidebar fix-header fix-sidebar">
    <!-- Preloader -->
    <!-- <div class="preloader">
        <div class="cssload-speeding-wheel"></div>
    </div> -->
    <div id="wrapper">
        <!-- ===== Top-Navigation ===== -->
        <?php include('elements/header.php');?>
        <!-- ===== Top-Navigation-End ===== -->
        <!-- ===== Left-Sidebar ===== -->
        <?php include('elements/sideBarCont.php');?>
        <!-- ===== Left-Sidebar-End ===== -->
        <!-- Page Content -->
        <div class="page-wrapper">
            <div class="container-fluid">
                <!-- .row -->
                <div class="row">
                <div class="col-sm-12"> <a href="inviteesNew.php" class="btn btn-warning" style="float:right">New Invitee</a>
                    <h2><?php echo $pageName.' '.$searchInviter;?></h2> 
                    <div class="row">
                        
                     
                     <div class="white-box">
                     <form class="form-horizontal" method="POST">
                                     <div class="form-body">
                                         <div id="shipperInfoDiv">
                                         <div class="row">
                                             <div class="col-md-3">
                                                 <div class="form-group">
                                                     <label class="control-label col-md-3">Name</label>
                                                     <div class="col-sm-9">
                                                         <div class="input-group">
                                                             <div class="input-group-addon"><i class="fa fa-user"></i></div>
                                                             <input type="text" class="form-control" id="searchName" name="searchName" value="<?php if(!empty($searchName)) {echo $searchName;}?>">
                                                         </div>
                                                     </div>
                                                 </div>
                                             </div>
                                             <!--/span-->
                                             <div class="col-md-3">
                                                 <div class="form-group">
                                                     <label class="control-label col-md-3">Mobile</label>
                                                     <div class="col-sm-9">
                                                         <div class="input-group">
                                                             <div class="input-group-addon"><i class="fa fa-phone"></i></div>
                                                             <input type="number" class="form-control" name="searchMobile" value="<?php if(!empty($searchMobile)) {echo $searchMobile;}?>"> 
                                                         </div>
                                                     </div>
                                                 </div>
                                             </div>
                                             <?php 
                                             if($loggedInRole !== 'USER')
                                             echo'
                                             <div class="col-md-3"> 
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">Inviter</label>
                                                        <div class="col-sm-9">
                                                            <div class="input-group">
                                                                <div class="input-group-addon"><i class="fa fa-user"></i></div>
                                                                    <select  class="form-control" name="searchInviter">';
                                                                $stmt = $conn->prepare("select distinct(aa.invited_by) as invited_by 
                                                                                        FROM invitees aa, inviter_group_detail bb 
                                                                                        where aa.invited_by = bb.inviter_name and bb.grp_id = ?
                                                                                        union
                                                                                        SELECT DISTINCT
                                                                                            (bb.inviter_name) AS invited_by
                                                                                        FROM
                                                                                            inviter_group aa,
                                                                                            inviter_group_detail bb
                                                                                        WHERE
                                                                                            aa.grp_id = bb.grp_id AND aa.grp_id = ?");
                                                                $stmt->bindParam(1, $grpId);
                                                                $stmt->bindParam(2, $grpId);
                                                                $stmt->execute();
                                                                             while ($row = $stmt->fetch()) 
                                                                                 {
                                                                                    if($searchInviter == $row['invited_by'])
                                                                                    {
                                                                                        echo "<option value='".$row['invited_by']."' selected >".$row['invited_by'].'</option>';
                                                                                    }
                                                                                    else
                                                                                    {
                                                                                        echo "<option value='".$row['invited_by']."'>".$row['invited_by'].'</option>';
                                                                                    }
                                                                                 }                                
                                                                echo '</select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                             
                                             
                                             ';
                                             
                                             
                                             ?>
                                             <div class="col-md-3">
                                                 <div class="form-group">
                                                     <div class="col-sm-9">
                                                         <div class="input-group">
                                                             <button type="submit" class="btn btn-success" name="search" >Search</button> 
                                                         </div>
                                                     </div>
                                                 </div>
                                             </div>
                                             
                                             <!--/span-->
                                         </div>


                                         </div>
                                 </form>
                     </div>

             </div>
                        <div class="white-box">
                            <div class="table-responsive">
                                <table id="myTable" class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Event Name</th>
                                            <th>Guest Name (EN)</th>
                                            <th>Position</th>
                                            <th>Category</th>
                                            <th>Invited by</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php		if(!empty($searchInviter))
                                                {
                                                    $stmt = $conn->prepare("SELECT aa.inv_id, inv_fullname_en, inv_mobile, inv_email, inv_pax, inv_actual_pax, inv_category, invited_by, 
                                                                        aa.checkedin_by, checkedin_on, aa.created_by, aa.created_on, notes,Position,cc.id,dd.evt_name FROM invitees aa, inviter_group_detail bb,events_invitees cc,events dd
                                                                        where aa.invited_by = bb.inviter_name and bb.grp_id = $grpId
                                                                        and checkedin_on is null
                                                                        and inv_fullname_en like '%$searchName%'
                                                                        and inv_mobile like '%$searchMobile%'
                                                                        and invited_by = '$searchInviter'
                                                                        and aa.inv_id = cc.inv_id
                                                                        and cc.evt_id = dd.evt_id
                                                                        and dd.evt_status = 'Active'
                                                                        and cc.inv_status= 'Wating For Approval'");
												$stmt->execute();
														while ($row = $stmt->fetch()) 
														{
															echo "
                                                            <tr>
                                                                <td>".$row['evt_name']."</td>
																<td><a href='inviteesEdit.php?inv=".$row['inv_id']."'>".$row['inv_fullname_en']."</a></td>
                                                                <td>".$row['Position']."</td>
                                                                <td>".$row['inv_category']."</td>
                                                                <td>".$row['invited_by']."</td>
                                                                    <td><a href='#' class='btn btn-success btn-outline btn-rounded m-r-20 openModalApprove' data-toggle='modal' data-target='#approveModal' data-id='".$row['id']."'>Approve</a>
                                                                    <td><a href='#' class='btn btn-danger btn-outline btn-rounded m-r-20 openModalReject' data-toggle='modal' data-target='#rejectModal' data-id='".$row['id']."'>Reject</a>
                                                                </td>
															</tr>";
														}
                                                }
                                                else
                                                {
                                                    $stmt = $conn->prepare("SELECT aa.inv_id, inv_fullname_en, inv_mobile, inv_email, inv_pax, inv_actual_pax, inv_category, invited_by, 
                                                                        aa.checkedin_by, checkedin_on, aa.created_by, aa.created_on, notes,Position,cc.id,dd.evt_name FROM invitees aa, inviter_group_detail bb,events_invitees cc,events dd
                                                                        where aa.invited_by = bb.inviter_name and bb.grp_id = $grpId
                                                                        and checkedin_on is null
                                                                        and aa.inv_id = cc.inv_id
                                                                        and cc.evt_id = dd.evt_id
                                                                        and dd.evt_status = 'Active'
                                                                        and cc.inv_status= 'Wating For Approval'");
												$stmt->execute();
														while ($row = $stmt->fetch()) 
														{
															echo "
                                                            <tr>
                                                                <td>".$row['evt_name']."</td>
																<td><a href='inviteesEdit.php?inv=".$row['inv_id']."'>".$row['inv_fullname_en']."</a></td>
                                                                <td>".$row['Position']."</td>
                                                                <td>".$row['inv_category']."</td>
                                                                <td>".$row['invited_by']."</td>
                                                                    <td><a href='#' class='btn btn-success btn-outline btn-rounded m-r-20 openModalApprove' data-toggle='modal' data-target='#approveModal' data-id='".$row['id']."'>Approve</a>
                                                                    <td><a href='#' class='btn btn-danger btn-outline btn-rounded m-r-20 openModalReject' data-toggle='modal' data-target='#rejectModal' data-id='".$row['id']."'>Reject</a>
                                                                </td>
															</tr>";
														}
                                                }								
																													
									?>                                    
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container-fluid -->
                <?php include('elements/footer.php');?>
        </div>
        <!-- /#page-wrapper -->
    </div>
                            <div id="checkinModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-info waves-effect" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>
                            <div id="cancelModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-info waves-effect" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>
                            <div id="newcheckinModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-info waves-effect" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>
                            <div id="cancelModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-info waves-effect" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>
                            <div id="approveModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-info waves-effect" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>   
                            <div id="rejectModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-info waves-effect" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>                         

    <script src="../plugins/components/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- Menu Plugin JavaScript -->
    <script src="js/sidebarmenu.js"></script>
    <!--slimscroll JavaScript -->
    <script src="js/jquery.slimscroll.js"></script>
    <!--Wave Effects -->
    <script src="js/waves.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="js/custom.js"></script>
    <script src="../plugins/components/datatables/jquery.dataTables.min.js"></script>
    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
    <script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
    <script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->
    <script>
    $(function() {
        $('#myTable').DataTable();

        var table = $('#example').DataTable({
            "columnDefs": [{
                "visible": false,
                "targets": 2
            }],
            "order": [
                [2, 'asc']
            ],
            "displayLength": 25,
            "drawCallback": function(settings) {
                var api = this.api();
                var rows = api.rows({
                    page: 'current'
                }).nodes();
                var last = null;
                api.column(2, {
                    page: 'current'
                }).data().each(function(group, i) {
                    if (last !== group) {
                        $(rows).eq(i).before('<tr class="group"><td colspan="5">' + group + '</td></tr>');
                        last = group;
                    }
                });
            }
        });
        // Order by the grouping
        $('#example tbody').on('click', 'tr.group', function() {
            var currentOrder = table.order()[0];
            if (currentOrder[0] === 2 && currentOrder[1] === 'asc') {
                table.order([2, 'asc']).draw();
            } else {
                table.order([2, 'desc']).draw();
            }
        });
    });
    $('#example23').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
    });
    </script>
        <script>
        $('.openModalCheckin').click(function(){
            var id = $(this).attr('data-id');
            $.ajax({url:"reservationHandel.php?a=checkin&&r="+id,cache:false,success:function(result){
                $(".modal-content").html(result);
            }});
        });
        $('.openModalnewCheckin').click(function(){
            var id = $(this).attr('data-id');
            $.ajax({url:"reservationHandel.php?a=newcheckin&&r="+id,cache:false,success:function(result){
                $(".modal-content").html(result);
            }});
        });
        $('.openModalCancel').click(function(){
            var id = $(this).attr('data-id');
            $.ajax({url:"reservationHandel.php?a=cancel&&r="+id,cache:false,success:function(result){
                $(".modal-content").html(result);
            }});
        });
        $('.openModalApprove').click(function(){
            var id = $(this).attr('data-id');
            $.ajax({url:"requestHandel.php?a=approve&&r="+id,cache:false,success:function(result){
                $(".modal-content").html(result);
            }});
        });
        $('.openModalReject').click(function(){
            var id = $(this).attr('data-id');
            $.ajax({url:"requestHandel.php?a=reject&&r="+id,cache:false,success:function(result){
                $(".modal-content").html(result);
            }});
        });
    </script>
    <!--Style Switcher -->
    <script src="../plugins/components/styleswitcher/jQuery.style.switcher.js"></script>
</body>

</html>
