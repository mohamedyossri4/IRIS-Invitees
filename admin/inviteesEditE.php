<?php
include('config/db_config.php');
include("config/info.php");
session_start();

if(!isset($_SESSION['id']))
{
    header('location: ../');
}

$pageName = "Edit Invitee";


$pageTitle = $appName.' | '.$pageName;

$date = date('dd/mm/yyyy');
$dt = new DateTime();

$loggedInUserId = $_SESSION['id'];


if(isset($_GET['inv']))
{   
    $invId = $_GET['inv'];
    $stmt = $conn->prepare("SELECT inv_id, inv_fullname_en, inv_mobile, inv_email, inv_pax, inv_category, invited_by,status,full_address,
                           notes,position,title,inv_mobile2,zone FROM invitees
                            where  inv_id = $invId ");
                                $stmt->execute();
                                        while ($row = $stmt->fetch()) 
                                            {
                                                $invFullname = $row['inv_fullname_en'];
                                                $invMobile = $row['inv_mobile'];
                                                $invMobile2 = $row['inv_mobile2'];
                                                $invEmail = $row['inv_email'];
                                                $invPax = $row['inv_pax'];
                                                $invCategory = $row['inv_category'];
                                                $invitedBy = $row['invited_by'];
                                                $notes = $row['notes'];
                                                $position = $row['position'];
                                                $title = $row['title'];
                                                $status = $row['status'];
                                                $fullAddress = $row['full_address'];
                                                $zone = $row['zone'];
                                            }                                
    
}
if(isset($_POST['updateInvitee']))
{
        $url =$_POST['url'];
        $invId = $_GET['inv'];
        $invFullname = $_POST['invFullname'];
        $invMobile = $_POST['invMobile'];
        $invMobile2 = $_POST['invMobile2'];
        $invEmail = $_POST['invEmail'];
        $invPax = $_POST['invPax'];
        $invCategory = $_POST['invCategory'];
        $invitedBy = $_POST['invitedBy'];
        $notes = $_POST['notes'];
        $position = $_POST['position'];
        $title = $_POST['title'];
        $createdOn = date('dd/mm/yyyy');
        $status = $_POST['status'];
        $fullAddress = $_POST['fullAddress'];
        $zone = $_POST['zone'];

        $stmt = $conn->prepare("update invitees set inv_fullname_en =? ,inv_mobile =? ,inv_mobile2 =?, inv_email =? ,
                                inv_pax =? , inv_category =? , invited_by =? ,notes =?,position =?,title = ?,status =? ,full_address =? ,zone=?
                                where inv_id = ?");
        $stmt->bindParam(1, $invFullname); 
        $stmt->bindParam(2, $invMobile);
        $stmt->bindParam(3, $invMobile2);
        $stmt->bindParam(4, $invEmail);
        $stmt->bindParam(5, $invPax);
        $stmt->bindParam(6, $invCategory);
        $stmt->bindParam(7, $invitedBy);
        $stmt->bindParam(8, $notes);
        $stmt->bindParam(9, $position);
        $stmt->bindParam(10, $title);
        $stmt->bindParam(11, $status);
        $stmt->bindParam(12, $fullAddress);
        $stmt->bindParam(13, $zone);
        $stmt->bindParam(14, $invId);
        if($stmt->execute())
        {
            unset($_POST);
            header("Location: inviteese.php");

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
    <link href="https://cdn.datatables.net/buttons/1.2.2/css/buttons.dataTables.min.css" rel="stylesheet"
        type="text/css" />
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
                    <div class="col-sm-12">
                        <form method="POST" class="form-horizontal">
                            <h2><?php echo $pageName;?></h2>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="panel panel-info">
                                        <div class="panel-heading"></div>
                                        <div class="panel-wrapper collapse in" aria-expanded="true">
                                            <div class="panel-body">
                                                <form class="form-horizontal">
                                                    <div class="form-body">
                                                        <div id="shipperInfoDiv">
                                                            <h3 class="box-title">Invitee Info</h3>
                                                            <hr class="m-t-0 m-b-40">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label
                                                                            class="control-label col-md-3">Status</label>
                                                                        <div class="col-sm-9">
                                                                            <div class="input-group">
                                                                                <div class="input-group-addon"><i
                                                                                        class="fa fa-users"></i></div>
                                                                                <input type="text" class="form-control"
                                                                                    name="status"
                                                                                    value="<?php echo $status;?>">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label
                                                                            class="control-label col-md-3">Inviter</label>
                                                                        <div class="col-sm-9">
                                                                            <div class="input-group">
                                                                                <div class="input-group-addon"><i
                                                                                        class="fa fa-users"></i></div>
                                                                                <input type="text" class="form-control"
                                                                                    name="invitedBy"
                                                                                    value="<?php echo $invitedBy?>">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label
                                                                            class="control-label col-md-3">Category</label>
                                                                        <div class="col-sm-9">
                                                                            <div class="input-group">
                                                                                <div class="input-group-addon"><i
                                                                                        class="fa fa-users"></i></div>
                                                                                <select class="form-control"
                                                                                    name="invCategory">
                                                                                    <option value="" hidden disable>--
                                                                                        Select From Menu --</option>
                                                                                    <option value="Gold"
                                                                                        <?php if($invCategory =='Gold'){echo 'selected';}?>>
                                                                                        Gold</option>
                                                                                    <option value="White"
                                                                                        <?php if($invCategory =='White'){echo 'selected';}?>>
                                                                                        White</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!--/row-->
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label
                                                                            class="control-label col-md-3">Title</label>
                                                                        <div class="col-sm-9">
                                                                            <div class="input-group">
                                                                                <div class="input-group-addon"><i
                                                                                        class="fa fa-user"></i></div>
                                                                                <input type="text" class="form-control"
                                                                                    name="title"
                                                                                    value="<?php echo $title;?>">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!--/span-->
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label
                                                                            class="control-label col-md-3">Position</label>
                                                                        <div class="col-sm-9">
                                                                            <div class="input-group">
                                                                                <div class="input-group-addon"><i
                                                                                        class="ti-email"></i></div>
                                                                                <input type="text" class="form-control"
                                                                                    name="position"
                                                                                    value="<?php echo $position;?>">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!--/span-->
                                                            </div>
                                                            <!--/row-->
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label class="control-label col-md-3">Invitee
                                                                            Name <span style="color:red">
                                                                                *</span></label>
                                                                        <div class="col-sm-9">
                                                                            <div class="input-group">
                                                                                <div class="input-group-addon"><i
                                                                                        class="fa fa-user"></i></div>
                                                                                <input type="text" class="form-control"
                                                                                    placeholder="John Mark"
                                                                                    name="invFullname"
                                                                                    value="<?php echo $invFullname;?>"
                                                                                    required>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!--/span-->
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label
                                                                            class="control-label col-md-3">E-Mail</label>
                                                                        <div class="col-sm-9">
                                                                            <div class="input-group">
                                                                                <div class="input-group-addon"><i
                                                                                        class="ti-email"></i></div>
                                                                                <input type="email" class="form-control"
                                                                                    placeholder="name@example.com"
                                                                                    name="invEmail"
                                                                                    value="<?php echo $invEmail;?>">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!--/span-->
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label
                                                                            class="control-label col-md-3">Mobile(1)</label>
                                                                        <div class="col-sm-9">
                                                                            <div class="input-group">
                                                                                <div class="input-group-addon"><i
                                                                                        class="fa fa-phone"></i></div>
                                                                                <input type="text" class="form-control"
                                                                                    id="invMobile" name="invMobile"
                                                                                    value="<?php echo $invMobile;?>">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!--/span-->
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label
                                                                            class="control-label col-md-3">Mobile(2)</label>
                                                                        <div class="col-sm-9">
                                                                            <div class="input-group">
                                                                                <div class="input-group-addon"><i
                                                                                        class="fa fa-phone"></i></div>
                                                                                <input type="text" class="form-control"
                                                                                    id="invMobile2" name="invMobile2"
                                                                                    value="<?php echo $invMobile2;?>">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!--/span-->
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label
                                                                            class="control-label col-md-3">Address</label>
                                                                        <div class="col-sm-9">
                                                                            <div class="input-group">
                                                                                <div class="input-group-addon"><i
                                                                                        class="fa fa-map"></i></div>
                                                                                <input type="text" class="form-control"
                                                                                    id="fullAddress" name="fullAddress"
                                                                                    value="<?php echo $fullAddress;?>">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!--/span-->
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label class="control-label col-md-3">No.
                                                                            Pax</label>
                                                                        <div class="col-sm-9">
                                                                            <div class="input-group">
                                                                                <div class="input-group-addon"><i
                                                                                        class="fa fa-user"></i></div>
                                                                                <input type="number"
                                                                                    class="form-control" id="invPax"
                                                                                    name="invPax"
                                                                                    value="<?php echo $invPax;?>">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!--/span-->
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label
                                                                            class="control-label col-md-3">Notes</label>
                                                                        <div class="col-sm-9">
                                                                            <div class="input-group">
                                                                                <div class="input-group-addon"><i
                                                                                        class="fa fa-phone"></i></div>
                                                                                <input type="text" class="form-control"
                                                                                    id="notes" name="notes"
                                                                                    value="<?php echo $notes;?>">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label
                                                                            class="control-label col-md-3">Zone</label>
                                                                        <div class="col-sm-9">
                                                                            <div class="input-group">
                                                                                <div class="input-group-addon"><i
                                                                                        class="fa fa-phone"></i></div>
                                                                                <input type="text" class="form-control"
                                                                                    id="zone" name="zone"
                                                                                    value="<?php echo $zone;?>">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="row">
                                                            <input type="hidden" name="url"
                                                                value="<?php echo basename($_SERVER['HTTP_REFERER']); ?>" />
                                                            <button type="submit" class="btn btn-warning"
                                                                style="float:right" name="updateInvitee">Update
                                                                Invitee</button>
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
                        $(rows).eq(i).before('<tr class="group"><td colspan="5">' + group +
                            '</td></tr>');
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