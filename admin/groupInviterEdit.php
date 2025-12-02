<?php
include( 'config/db_config.php' );
include( 'config/info.php' );
session_start();

header( 'Cache-Control: no-store, no-cache, must-revalidate, max-age=0' );
header( 'Cache-Control: post-check=0, pre-check=0', false );
header( 'Pragma: no-cache' );

if ( !isset( $_SESSION[ 'id' ] ) )
 {
    header( 'location: ../' );
}
$pageName = 'Inviter Group';
$pageTitle = $appName.' | '.$pageName;
$loggedInUserId = $_SESSION[ 'id' ];
$currentTime = date( 'dd/mm/yyyy' );

if ( isset( $_GET[ 'grp' ] ) )
 {

    $grpId = $_GET[ 'grp' ];
    $stmt = $conn->prepare( 'SELECT grp_id,grp_name from inviter_group WHERE grp_id = ?' );
    $stmt->bindParam( 1, $grpId );
    $stmt->execute();
    while ( $row = $stmt->fetch() ) 
    {
        $grpId = $row[ 'grp_id' ];
        $grpName = $row[ 'grp_name' ];
    }

}

if ( isset( $_POST[ 'addInviter' ] ) )
 {
    $url = $_POST[ 'url' ];
    $grpId = $_GET[ 'grp' ];
    $inviterName = $_POST[ 'inviterName' ];


    $stmt = $conn->prepare( 'insert into inviter_group_detail (grp_id,inviter_name,created_by) values (?,?,?)' );
    $stmt->bindParam( 1, $grpId );
    $stmt->bindParam( 2, $inviterName );
    $stmt->bindParam( 3, $loggedInUserId );
    if ( $stmt->execute() )
        {
            unset( $_POST );
            $inviterName = "";
        }

}

if(isset($_GET['del']))
{   
    $grpId = $_GET[ 'grp' ];
    $delId = $_GET['del'];
    $stmt = $conn->prepare("delete from inviter_group_detail where id = ?");
    $stmt->bindParam(1,  $delId);
    if ( $stmt->execute() )
        {
            header('location: groupInviterEdit.php?grp='.$grpId);
        }
}

?>

<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta name='keywords' content=''>
    <meta name='description' content=''>
    <meta name='author' content=''>
    <link rel='icon' type='image/png' sizes='16x16' href='../plugins/images/favicon.png'>
    <title><?php echo $pageTitle;
?></title>
    <!-- ===  == Bootstrap CSS ===  == -->
    <link href='bootstrap/dist/css/bootstrap.min.css' rel='stylesheet'>
    <!-- ===  == Plugin CSS ===  == -->
    <link href='../plugins/components/datatables/jquery.dataTables.min.css' rel='stylesheet' type='text/css' />
    <link href='https://cdn.datatables.net/buttons/1.2.2/css/buttons.dataTables.min.css' rel='stylesheet'
        type='text/css' />
    <!-- ===  == Animation CSS ===  == -->
    <link href='css/animate.css' rel='stylesheet'>
    <!-- ===  == Custom CSS ===  == -->
    <link href='css/style.css' rel='stylesheet'>
    <!-- ===  == Color CSS ===  == -->
    <link href="<?php echo $themeColor;?>" id='theme' rel='stylesheet'>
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
                        <form method="POST" class="form-horizontal" autocomplete="off"><button type="submit"
                                class="btn btn-success" style="float:right" name="addInviter">Add Inviter</button>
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
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label class="control-label col-md-3">Inviter
                                                                            Group Name</label>
                                                                        <div class="col-sm-9">
                                                                            <div class="input-group">
                                                                                <div class="input-group-addon"><i
                                                                                        class="fa fa-user"></i></div>
                                                                                <input type="text" class="form-control"
                                                                                    id="userFullname"
                                                                                    value="<?php if(!empty($grpName)){echo $grpName;}?>"
                                                                                    readonly>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="control-label col-md-3">Inviter<span style="color:red"> *</span></label>
                                                        <div class="col-md-9">
                                                            <select class="form-control" name="inviterName" required>
                                                            <?php 
                                                                     $stmt = $conn->prepare(" select distinct(invited_by) as invited_by FROM invitees where invited_by not in (select distinct(inviter_name) from inviter_group_detail)
                                                                                              union
                                                                                              select distinct(inviter_name) as invited_by from inviters invs where inviter_name not in (select distinct(inviter_name) from inviter_group_detail) ");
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
                                                                                 };
                                                            
                                                            
                                                            ?>
                                                            </select>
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
                    <div class="white-box">
                            <div class="table-responsive">
                                <table id="myTable" class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Inviter Name</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php		
                                                    $stmt = $conn->prepare("select id,inviter_name FROM inviter_group_detail where grp_id = ?");
												    $stmt->bindParam(1, $grpId ); 
                                                    $stmt->execute();
														while ($row = $stmt->fetch()) 
														{
															echo "
                                                            <tr>
																<td><a href='inviteesEdit.php?inv=".$row['id']."'>".$row['inviter_name']."</a></td>
                                                                <td><a href='groupInviterEdit.php?del=".$row['id']."&grp=".$grpId."' class='btn btn-warning btn-outline btn-rounded m-r-20' >Delete</a>
                                                                </td>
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
        <?php include('elements/footer.php' );
?>
    </div>
    <!-- /#page-wrapper -->
    </div>
    <script src='../plugins/components/jquery/dist/jquery.min.js'></script>
    <!-- Bootstrap Core JavaScript -->
    <script src='bootstrap/dist/js/bootstrap.min.js'></script>
    <!-- Menu Plugin JavaScript -->
    <script src='js/sidebarmenu.js'></script>
    <!--slimscroll JavaScript -->
    <script src='js/jquery.slimscroll.js'></script>
    <!--Wave Effects -->
    <script src='js/waves.js'></script>
    <!-- Custom Theme JavaScript -->
    <script src='js/custom.js'></script>
    <script src='../plugins/components/datatables/jquery.dataTables.min.js'></script>
    <!-- start - This is for export functionality only -->
    <script src='https://cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js'></script>
    <script src='https://cdn.datatables.net/buttons/1.2.2/js/buttons.flash.min.js'></script>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js'></script>
    <script src='https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js'></script>
    <script src='https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js'></script>
    <script src='https://cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js'></script>
    <script src='https://cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js'></script>
    <!-- end - This is for export functionality only -->

    <!--Style Switcher -->
    <script src='../plugins/components/styleswitcher/jQuery.style.switcher.js'></script>
</body>

</html>