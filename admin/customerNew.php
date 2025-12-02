<?php
include('config/db_config.php');
include("config/info.php");
session_start();

$pageName = "New Customer";
$pageTitle = $appName.' | '.$pageName;

$proId = $guestMobile = $guestEmail = $guestFullName = $guestDof = $guestGender = $guestMembership = null;


if(!isset($_SESSION['id']))
{
    header('location: ../');
}

if(isset($_POST['newReservation']))
{
        $oltId = 1;
        $usrId = $_SESSION['id'];
        $guestMobile = $_POST['guestMobile'];
        $guestEmail = $_POST['guestEmail'];
        $guestFullName = $_POST['guestFullName'];
        $guestDof = $_POST['guestDof'];
        $guestGender = $_POST['guestGender'];
        $guestMembership = $_POST['guestMembership'];
        $noGuests = $_POST['noGuests'];
        $resDate = $_POST['resDate'];
        $resTime = $_POST['resTime'];
        $spComments = $_POST['spComments'];

        $stmt = $conn->prepare("call createReservation(?,?,?,?,?,?,?,?,?,?,?,?);");
		$stmt->bindParam(1, $oltId); 
		$stmt->bindParam(2, $guestFullName ); 
        $stmt->bindParam(3, $guestMobile); 
		$stmt->bindParam(4, $guestEmail ); 
        $stmt->bindParam(5, $guestDof); 
		$stmt->bindParam(6, $guestGender); 
        $stmt->bindParam(7, $guestMembership); 
		$stmt->bindParam(8, $noGuests ); 
        $stmt->bindParam(9, $resDate); 
		$stmt->bindParam(10, $resTime ); 
        $stmt->bindParam(11, $spComments); 
		$stmt->bindParam(12, $usrId); 
		$stmt->execute();
		unset($_POST);
		header("Location: reservationsAll.php");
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
                <div class="col-sm-12"> <form method="POST" class="form-horizontal" ><button type="submit" class="btn btn-success" style="float:right" name="newReservation" >Save Reservation</button>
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
                                            <h3 class="box-title">Guest Info</h3>
                                            <hr class="m-t-0 m-b-40">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">Guest Mobile</label>
                                                        <div class="col-md-9">
                                                            <input type="text" class="form-control" id="guestMobile" name="guestMobile" onchange="showGuestDetails(this.value)" value="<?php echo $guestMobile;?>"> 
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">E-Mail</label>
                                                        <div class="col-md-9">
                                                            <input type="text" class="form-control" placeholder="name@example.com" name="guestEmail" value="<?php echo $guestEmail;?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--/span-->
                                            </div>
                                            <!--/row-->
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">Guest Full Name</label>
                                                        <div class="col-md-9">
                                                            <input type="text" class="form-control" placeholder="John Mark" name="guestFullName" value="<?php echo $guestFullName;?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">Date of Birth</label>
                                                        <div class="col-md-9">
                                                            <input type="text" class="form-control" placeholder="dd/mm/yyyy" name="guestDof" value="<?php echo $guestDof;?>"> 
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--/span-->
                                            </div>
                                            <!--/row-->
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">Gender</label>
                                                        <div class="col-md-9">
                                                            <select class="form-control" name="guestGender">
                                                                <option value="" hidden disable >-- Select From Menu --</option>
                                                                <option value="Male">Male</option>
                                                                <option value="Female">Female</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--/span-->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">Membership No.</label>
                                                        <div class="col-md-9">
                                                            <input type="text" class="form-control" placeholder="123456789XXXXX" name="guestMembership" value="<?php echo $guestMembership;?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--/span-->
                                            </div>
                                            </div>
                                            <h3 class="box-title">Reservation Info</h3>
                                            <hr class="m-t-0 m-b-40">
                                            <!--/row-->
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">Reservation Date</label>
                                                        <div class="col-md-9">
                                                            <input type="date" class="form-control" name="resDate"> </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">Time</label>
                                                        <div class="col-md-9">
                                                            <select class="form-control" name="resTime">
                                                                <option value="" disabled selected hidden>-- Select From Menu --</option>
                                                                <option value="06:00 PM - 09.00 PM">06:00 PM - 09.00 PM</option>
                                                                <option value="09:00 PM - 12.00 AM">09:00 PM - 12.00 AM</option>
                                                            </select> 
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">                            
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">No Of Persons</label>
                                                        <div class="col-md-9">
                                                            <select class="form-control" name="noGuests">
                                                                <option value="" disabled selected hidden>-- Select From Menu --</option>
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                                <option value="4">4</option>
                                                                <option value="5">5</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">Special Comments</label>
                                                        <div class="col-md-9">
                                                            <input type="text" class="form-control" name="spComments"> </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <!-- <div class="form-actions">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="row">
                                                        <div class="col-md-offset-3 col-md-9">
                                                            <button type="submit" name="newReservation" class="btn btn-success">Submit</button>
                                                            <button type="button" class="btn btn-default">Cancel</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6"> </div>
                                            </div>
                                        </div> -->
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
