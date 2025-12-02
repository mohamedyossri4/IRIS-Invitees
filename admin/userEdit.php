<?php
include('config/db_config.php');
include("config/info.php");
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if(!isset($_SESSION['id']))
{
    header('location: ../');
}
$pageName = "Edit User";
$pageTitle = $appName.' | '.$pageName;
$loggedInUserId = $_SESSION['id'];
$currentTime = date('dd/mm/yyyy');

if(isset($_GET['usr']))
{   
    $usrId = $_GET['usr'];
    $stmt = $conn->prepare("SELECT usr_id, usr_fullname, usr_role, usr_username, usr_status ,usr_password,usr_role,grp.grp_name,grp.grp_id
                            FROM iris_users usr, inviter_group grp WHERE usr.grp_id = grp.grp_id and usr_id = ?");
                                $stmt->bindParam(1, $usrId);
                                $stmt->execute();
                                        while ($row = $stmt->fetch()) 
                                            {
                                                $userFullname = $row['usr_fullname'];
                                                $userRole = $row['usr_role'];
                                                $username = $row['usr_username'];
                                                $userStatus = $row['usr_status'];
                                                $userPassword = $row['usr_password'];
                                                $grpId = $row['grp_id'];
                                                $grpName = $row['grp_name'];
                                                
                                            }                                
    
}

if(isset($_POST['updateUser']))
{
    $url =$_POST['url'];
    $userFullname = $_POST['userFullname'];
    $userRole = $_POST['userRole'];
    $username = $_POST['username'];
    $userPassword = $_POST['userPassword'];
    $userStatus = $_POST['userStatus'];
    $userGrp = $_POST['userGrp'];


        $stmt = $conn->prepare("update iris_users set usr_fullname=?, usr_role=?, usr_username=?, usr_status=?,usr_password=?,updated_by=?,updated_on=?,grp_id = ? where usr_id = ?");
		$stmt->bindParam(1, $userFullname); 
        $stmt->bindParam(2, $userRole);
        $stmt->bindParam(3, $username);
        $stmt->bindParam(4, $userStatus);
        $stmt->bindParam(5, $userPassword);
        $stmt->bindParam(6, $loggedInUserId);
        $stmt->bindParam(7, $currentTime);
        $stmt->bindParam(8, $userGrp);
        $stmt->bindParam(9, $usrId);
		if($stmt->execute())
                {
                    unset($_POST);
                    header("Location: $url");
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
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
                <div class="col-sm-12"> <form method="POST" class="form-horizontal" autocomplete="off"><button type="submit" class="btn btn-success" style="float:right" name="updateUser" >Update User</button>
                    <h2><?php echo $pageName;?></h2> 
                    <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-info">
                            <div class="panel-heading"></div>
                            <div class="panel-wrapper collapse in" aria-expanded="true">
                                <div class="panel-body">
                                    <form class="form-horizontal" >
                                        <div class="form-body">
                                            <div id="shipperInfoDiv">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">Status <span style="color:red"> *</span></label>
                                                        <div class="col-md-9">
                                                            <select class="form-control" name="userStatus" required>
                                                                <option value="" disabled selected hidden>-- Select --</option>
                                                                <option value="1" <?php if($userStatus =='1'){echo 'selected';}?>>Active</option>
                                                                <option value="0" <?php if($userStatus =='0'){echo 'selected';}?>>Disable</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">Invitees Group<span style="color:red"> *</span></label>
                                                        <div class="col-md-9">
                                                            <select class="form-control" name="userGrp" required>
                                                                     <?php $stmt = $conn->prepare(" select grp_id,grp_name FROM inviter_group");
                                                                     $stmt->bindParam(1, $grpId); 
                                                                     $stmt->execute();
                                                                     
                                                                             while ($row = $stmt->fetch()) 
                                                                                 {
                                                                                     $selected = ($row['grp_id'] == $grpId) ? 'selected' : '';
                                                                                    echo "<option value='" . htmlspecialchars($row['grp_id']) . "' $selected>" . htmlspecialchars($row['grp_name']) . "</option>";
                                                                                 }; ?>                              
                                                                
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--/span-->
                                            </div>    
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">User Full Name<span style="color:red"> *</span></label>
                                                        <div class="col-sm-9">
                                                            <div class="input-group">
                                                                <div class="input-group-addon"><i class="fa fa-user"></i></div>
                                                                <input type="text" class="form-control" id="userFullname" name="userFullname" value= "<?php if(!empty($userFullname)){echo $userFullname;}?>" required> 
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">Role <span style="color:red"> *</span></label>
                                                        <div class="col-md-9">
                                                            <select class="form-control" name="userRole" required>
                                                                <option value="" disabled selected hidden>-- Select --</option>
                                                                <option value="ADMIN" <?php if($userRole =='ADMIN'){echo 'selected';}?>>Admin</option>
                                                                <option value="DIRECTOR" <?php if($userRole =='DIRECTOR'){echo 'selected';}?>>Director</option>
                                                                <option value="ORGANIZER" <?php if($userRole =='ORGANIZER'){echo 'selected';}?>>Organizer</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--/span-->
                                            </div>
                                            <!--/row-->
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">Username <span style="color:red"> *</span></label>
                                                        <div class="col-sm-9">
                                                            <div class="input-group">
                                                                <div class="input-group-addon"><i class="fa fa-user"></i></div>
                                                                <input type="text" class="form-control"  name="username" value= "<?php if(!empty($username)){echo $username;}?>" required> 
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">Password <span style="color:red"> *</span></label>
                                                        <div class="col-sm-9">
                                                            <div class="input-group">
                                                                <div class="input-group-addon"><i class="fa fa-lock"></i></div>
                                                                <input type="password" class="form-control"  name="userPassword"  value= "<?php if(!empty($userPassword)){echo $userPassword;}?>" required>
                                                                <input type="hidden" name="url" value="<?php echo basename($_SERVER['HTTP_REFERER']); ?>"/>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--/span-->
                                            </div>
                                            <!--/row-->
                                            </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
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

    <!--Style Switcher -->
    <script src="../plugins/components/styleswitcher/jQuery.style.switcher.js"></script>
</body>

</html>
