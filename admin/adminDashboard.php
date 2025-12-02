<?php
include('config/db_config.php');
include("config/info.php");
session_start();

$pageName = "Dashboard";
$pageTitle = $appName.' | '.$pageName;

$date = date('Y-m-d');
$currentMonth = date('Y-m');

if(!isset($_SESSION['id']))
{
    header('location: ../');
}


$totalWalkIn = $totalDueIn = $totalCheckedIn = $totalInvitees = 0;
$stmt = $conn->prepare("select 
                        (SELECT count(*) FROM invitees) as totalInvitees,
                        (select count(*) FROM invitees where checkedin_by is not null) as totalCheckedIn,
                        (select count(*) FROM invitees where checkedin_by is null) as totalDueIn,
                        (select count(*) FROM invitees where checkedin_by is not null and walkin_yn = 'Y') as totalWalkIn
                        from dual;");
$stmt->execute();
	while ($row = $stmt->fetch()) 
		{
            $totalInvitees = $row['totalInvitees'];
            $totalCheckedIn = $row['totalCheckedIn'];
            $totalDueIn = $row['totalDueIn'];
            $totalWalkIn =$row['totalWalkIn'];
        }

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" sizes="16x16" href="plugins/images/favicon.png">
    <title><?php echo $pageTitle;?></title>
    <!-- ===== Bootstrap CSS ===== -->
    <link href="bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- ===== Plugin CSS ===== -->
    <link href="plugins/components/chartist-js/dist/chartist.min.css" rel="stylesheet">
    <link href="plugins/components/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css" rel="stylesheet">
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
    <!-- ===== Main-Wrapper ===== -->
    <div id="wrapper">
        <!-- <div class="preloader">
            <div class="cssload-speeding-wheel"></div>
        </div> -->
        <!-- ===== Top-Navigation ===== -->
        <?php include('elements/header.php');?>
        <!-- ===== Top-Navigation-End ===== -->
        <!-- ===== Left-Sidebar ===== -->
        <?php include('elements/sideBarCont.php');?>
        <!-- ===== Left-Sidebar-End ===== -->
        <!-- ===== Page-Content ===== -->
        <div class="page-wrapper">
            <div class="row m-0">
                <div class="col-md-3 col-sm-6 info-box">
                    <div class="media">
                        <div class="media-left">
                            <span class="icoleaf bg-primary text-white"><i class="mdi mdi-checkbox-marked-circle-outline"></i></span>
                        </div>
                        <div class="media-body">
                            <h3 class="info-count text-blue"><?php echo $totalInvitees?></h3>
                            <p class="info-text font-12">Total Invitees</p>
                            <span class="hr-line"></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 info-box">
                    <div class="media">
                        <div class="media-left">
                            <span class="icoleaf bg-primary text-white"><i class="mdi mdi-comment-text-outline"></i></span>
                        </div>
                        <div class="media-body">
                            <h3 class="info-count text-blue"><?php echo $totalCheckedIn?> </h3>
                            <p class="info-text font-12">Total Checked IN</p>
                            <span class="hr-line"></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 info-box">
                    <div class="media">
                        <div class="media-left">
                            <span class="icoleaf bg-primary text-white"><i class="mdi mdi-coin"></i></span>
                        </div>
                        <div class="media-body">
                            <h3 class="info-count text-blue"><?php echo $totalDueIn?></h3>
                            <p class="info-text font-12">Total Due In</p>
                            <span class="hr-line"></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 info-box">
                    <div class="media">
                        <div class="media-left">
                            <span class="icoleaf bg-primary text-white"><i class="mdi mdi-coin"></i></span>
                        </div>
                        <div class="media-body">
                            <h3 class="info-count text-blue"><?php echo $totalWalkIn?></h3>
                            <p class="info-text font-12">Total Walk In</p>
                            <span class="hr-line"></span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ===== Page-Container ===== -->

            <!-- ===== Page-Container-End ===== -->
            <?php include('elements/footer.php');?>
        </div>
        <!-- ===== Page-Content-End ===== -->
    </div>
    <!-- ===== Main-Wrapper-End ===== -->
    <!-- ==============================
        Required JS Files
    =============================== -->
    <!-- ===== jQuery ===== -->
    <script src="plugins/components/jquery/dist/jquery.min.js"></script>
    <!-- ===== Bootstrap JavaScript ===== -->
    <script src="bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- ===== Slimscroll JavaScript ===== -->
    <script src="js/jquery.slimscroll.js"></script>
    <!-- ===== Wave Effects JavaScript ===== -->
    <script src="js/waves.js"></script>
    <!-- ===== Menu Plugin JavaScript ===== -->
    <script src="js/sidebarmenu.js"></script>
    <!-- ===== Custom JavaScript ===== -->
    <script src="js/custom.js"></script>
    <!-- ===== Plugin JS ===== -->
    <script src="plugins/components/chartist-js/dist/chartist.min.js"></script>
    <script src="plugins/components/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.min.js"></script>
    <script src="plugins/components/sparkline/jquery.sparkline.min.js"></script>
    <script src="plugins/components/sparkline/jquery.charts-sparkline.js"></script>
    <script src="plugins/components/knob/jquery.knob.js"></script>
    <script src="plugins/components/easypiechart/dist/jquery.easypiechart.min.js"></script>
    <script src="js/db1.js"></script>
    <!-- ===== Style Switcher JS ===== -->
    <script src="plugins/components/styleswitcher/jQuery.style.switcher.js"></script>
</body>

</html>
