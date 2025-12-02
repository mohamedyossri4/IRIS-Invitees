<?php
       ini_set("display_errors",1);
       error_reporting(E_ALL);
include('config/db_config.php');
include("config/info.php");
session_start();

if(!isset($_SESSION['id']))
{
    header('location: ../');
}
$loggedInUserId = $_SESSION['id'];

$pageName = "New User";
$pageTitle = $appName.' | '.$pageName;


if(isset($_POST['newUser']))
{
    
    $userFullName = $_POST['userFullName'];
    $userRole = $_POST['userRole'];
    $username = $_POST['username'];
    $userPassword = $_POST['userPassword'];
    $userStatus = 1;
    $grp = $_POST['userGrp'];

        $stmt = $conn->prepare("INSERT INTO iris_users(usr_fullname, usr_role, usr_username, usr_password, usr_status, created_by, created_on, updated_by, updated_on,grp_id) values (?,?,?,?,?,?,now(),?,now(),?);");
		$stmt->bindParam(1, $userFullName ); 
        $stmt->bindParam(2, $userRole); 
		$stmt->bindParam(3, $username ); 
        $stmt->bindParam(4, $userPassword); 
		$stmt->bindParam(5, $userStatus); 
        $stmt->bindParam(6, $loggedInUserId); 
        $stmt->bindParam(7, $loggedInUserId); 
        $stmt->bindParam(8, $grp); 

		if($stmt->execute())
        {
            unset($_POST);
            header("Location: usersAll.php");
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
                <div class="col-sm-12"> <form method="POST" class="form-horizontal" ><button type="submit" class="btn btn-success" style="float:right" name="newUser" >Save New User</button>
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
                                                        <label class="control-label col-md-3">User Full Name<span style="color:red"> *</span></label>
                                                        <div class="col-sm-9">
                                                            <div class="input-group">
                                                                <div class="input-group-addon"><i class="fa fa-user"></i></div>
                                                                <input type="text" class="form-control" id="userFullName" name="userFullName" value= "<?php if(!empty($userFullName)){echo $userFullName;}?>" required> 
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">Role<span style="color:red"> *</span></label>
                                                        <div class="col-md-9">
                                                            <select class="form-control" name="userRole" required>
                                                                <option value="" disabled selected hidden>-- Select --</option>
                                                                <option value="ADMIN">Admin</option>
                                                                <option value="DIRECTOR">Director</option>
                                                                <option value="ORGANIZER">Organizer</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">Invitees Group<span style="color:red"> *</span></label>
                                                        <div class="col-md-9">
                                                            <select class="form-control" name="userGrp" required>
                                                                     <?php $stmt = $conn->prepare(" select grp_id,grp_name FROM inviter_group ");
                                                                     $stmt->execute();
                                                                             while ($row = $stmt->fetch()) 
                                                                                 {
                                                                                        echo "<option value='".$row['grp_id']."'>".$row['grp_name'].'</option>';
                                                                                 }; ?>                              
                                                                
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
                                                                <input type="text" class="form-control" placeholder="John Mark" name="username" required> 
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
                                                                <input type="password" class="form-control"  name="userPassword" required>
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
    <script>
        function showGuestDetails(str) {
            var xhttp;
            if (str == "") {
                document.getElementById("guestMobile").innerHTML = "";
                return;
            }
            xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById("shipperInfoDiv").innerHTML = this.responseText;
                }
            };
            xhttp.open("GET", "config/function/getGuestDetails.php?q="+str, true);
            xhttp.send();
        }
    </script>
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
                table.order([2, 'desc']).draw();
            } else {
                table.order([2, 'asc']).draw();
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
    <!--Style Switcher -->
    <script src="../plugins/components/styleswitcher/jQuery.style.switcher.js"></script>
</body>

</html>
