<?php
include('config/db_config.php');
include('config/info.php');
session_start();

$pageName = "Report Detail- Invitees Going";
$pageTitle = $appName.' | '.$pageName;

$date = date('dd/mm/yyyy');
$dt = new DateTime();

$loggedInUserId = $_SESSION['id'];
$status = '%';
$eventName = '%';
$grpId = '%';

if(!isset($_SESSION['id']))
{
    header('location: ../');
}

$fromDate = $toDate = $outlet = null;

if (isset($_POST['search']))
{
    $status = $_POST['status'];
    $eventName = $_POST['eventName'];
    $grpId = $_POST['grpId'];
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
                <div class="col-sm-12"> 
                    <h2><?php echo $pageName;?></h2> 
                    <div class="row">
                        
                     
                     <div class="white-box">
                     <form class="form-horizontal" method="POST">
                                     <div class="form-body">
                                         <div id="shipperInfoDiv">
                                         <div class="row">
                                             <!-- <div class="col-md-4">
                                                 <div class="form-group">
                                                     <label class="control-label col-md-3">From Date</label>
                                                     <div class="col-sm-9">
                                                         <div class="input-group">
                                                             <div class="input-group-addon"><i class="fa fa-user"></i></div>
                                                             <input type="date" class="form-control" id="fromDate" name="fromDate" value="<?php if(!empty($fromDate)) {echo $fromDate;}?>">
                                                         </div>
                                                     </div>
                                                 </div>
                                             </div> -->
                                             <!--/span-->
                                             <!-- <div class="col-md-4">
                                                 <div class="form-group">
                                                     <label class="control-label col-md-3">To Date</label>
                                                     <div class="col-sm-9">
                                                         <div class="input-group">
                                                             <div class="input-group-addon"><i class="fa fa-phone"></i></div>
                                                             <input type="date" class="form-control" name="toDate" value="<?php if(!empty($toDate)) {echo $toDate;}?>"> 
                                                         </div>
                                                     </div>
                                                 </div>
                                             </div> -->
                                             <div class="col-md-3">
                                                 <div class="form-group">
                                                     <label class="control-label col-md-3">ُEvent</label>
                                                     <div class="col-sm-9">
                                                         <div class="input-group">
                                                             <div class="input-group-addon"><i class="fa fa-building"></i></div>
                                                             <select class="form-control" name="eventName">
                                                                <option value='%' >All</option>
                                                             <?php										
                                                                        $stmt = $conn->prepare("SELECT evt_id,evt_name FROM events;");
                                                                        $stmt->execute();
                                                                                while ($row = $stmt->fetch()) 
                                                                                {
                                                                                    echo "<option value='".$row['evt_id']."' >".$row['evt_name'].'</option>';
                                                                                }
                                                                                                                                        
                                                            ?>
                                                             </select>
                                                             
                                                         </div>
                                                     </div>
                                                 </div>
                                             </div>
                                             <div class="col-md-3">
                                                 <div class="form-group">
                                                     <label class="control-label col-md-3">Group</label>
                                                     <div class="col-sm-9">
                                                         <div class="input-group">
                                                             <div class="input-group-addon"><i class="fa fa-building"></i></div>
                                                             <select class="form-control" name="grpId">
                                                                <option value='%' >All</option>
                                                             <?php										
                                                                        $stmt = $conn->prepare("SELECT grp_id,grp_name FROM inviter_group;");
                                                                        $stmt->execute();
                                                                                while ($row = $stmt->fetch()) 
                                                                                {
                                                                                    echo "<option value='".$row['grp_id']."' >".$row['grp_name'].'</option>';
                                                                                }
                                                                                                                                        
                                                            ?>
                                                             </select>
                                                             
                                                         </div>
                                                     </div>
                                                 </div>
                                             </div>
                                             <div class="col-md-3">
                                                 <div class="form-group">
                                                     <label class="control-label col-md-3">Status</label>
                                                     <div class="col-sm-9">
                                                         <div class="input-group">
                                                             <div class="input-group-addon"><i class="fa fa-building"></i></div>
                                                             <select class="form-control" name="status">
                                                                <option value="%">All</option>
                                                                <option value="Wating For Approval">Wating For Approval</option>
                                                                <option value="Approve">Approved</option>
                                                                <option value="Reject">Rejected</option>
                                                             </select>
                                                             
                                                         </div>
                                                     </div>
                                                 </div>
                                             </div>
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
                                            <th>Invitee Name</th>
                                            <th>Mobile</th>
                                            <th>Position</th>
                                            <th>Inviter</th>
                                            <th>Inviter Group</th>
                                            <th>Status</th>
                                            <th>Status Date</th>
                                            <th>Is Going?</th>
                                            <th>Plus One?</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php		
                                                    $stmt = $conn->prepare("
                                                                           SELECT
                                                                                bb.evt_name,
                                                                                grp.grp_name,
                                                                                aa.inv_status,
                                                                                inv.inv_fullname_en,
                                                                                CASE
                                                                                    WHEN LEFT(
                                                                                        REPLACE(REPLACE(REPLACE(REPLACE(inv.inv_mobile, '+', ''), ' ', ''), '(', ''), ')', ''),
                                                                                        1
                                                                                    ) = '0'
                                                                                    THEN CONCAT(
                                                                                        '20',
                                                                                        SUBSTRING(
                                                                                            REPLACE(REPLACE(REPLACE(REPLACE(inv.inv_mobile, '+', ''), ' ', ''), '(', ''), ')', ''),
                                                                                            2
                                                                                        )
                                                                                    )
                                                                                    ELSE REPLACE(REPLACE(REPLACE(REPLACE(inv.inv_mobile, '+', ''), ' ', ''), '(', ''), ')', '')
                                                                                END AS inv_mobile,
                                                                                inv.invited_by,
                                                                                inv.Position,
                                                                                aa.updated_on as status_date,
                                                                                aa.going,
                                                                                aa.plus_one
                                                                            FROM
                                                                                Hyatt_event.events_invitees aa
                                                                            JOIN Hyatt_event.events bb ON aa.evt_id = bb.evt_id
                                                                            JOIN Hyatt_event.inviter_group grp ON aa.inv_grp = grp.grp_id
                                                                            JOIN Hyatt_event.invitees inv ON aa.inv_id = inv.inv_id

                                                                            where aa.inv_status = 'Approve'
                                                                            and inv.inv_mobile is not null
                                                                            and grp.grp_id like '%$grpId%'
                                                                            and aa.inv_status  like '%$status%'
                                                                            and bb.evt_id  like '%$eventName%';");
                                                    // $stmt->bindParam(1, $status); 
												    $stmt->execute();
														while ($row = $stmt->fetch()) 
														{
															echo "
                                                            <tr>
                                                                <td>".$row['evt_name']."</td>
                                                                <td>".$row['inv_fullname_en']."</td>
                                                                <td>".$row['inv_mobile']."</td>
                                                                <td>".$row['Position']."</td>
                                                                <td>".$row['invited_by']."</td>
                                                                <td>".$row['grp_name']."</td>
                                                                <td>".$row['inv_status']."</td>
                                                                <td>".$row['status_date']."</td>
                                                                <td>".$row['going']."</td>
                                                                <td>".$row['plus_one']."</td>
															</tr>";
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
    $('#myTable').DataTable({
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
