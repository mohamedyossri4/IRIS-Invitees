<?php
include('admin/config/db_config.php');
include("admin/config/info.php");
session_start();
unset($_SESSION['id']);
$_SESSION = array();



$pageName = "Sign in";
$pageTitle = $appName.' | '.$pageName;



if(isset($_POST['username']) && isset($_POST['password']))
{
        $username = $_POST['username'];
		$userPassword = $_POST['password'];

		$stmt = $conn->prepare("SELECT 
									usr_id,
                                    usr_fullname,
                                    usr_role,
                                    grp_id
								FROM
									iris_users
								WHERE 
                                    usr_username = ?
								AND usr_password = ?
                                AND usr_status = 1;");
		$stmt->bindParam(1, $username); 
		$stmt->bindParam(2, $userPassword);
		$stmt->execute();
		if($row = $stmt->fetch())
			{
                //session_start();
                $_SESSION['id'] = $row['usr_id'];
                $_SESSION['usrFullName'] = $row['usr_fullname'];
                $_SESSION['usrRole'] = $row['usr_role'];
                $_SESSION['grpId'] = $row['grp_id'];

                if($_SESSION['usrRole'] =='ADMIN')
                {
                    header('location: admin/invitees.php');
                }
                
                else if($_SESSION['usrRole'] =='ORGANIZER')
                {
                    header('location: admin/invitees.php');
                }
                
                else if($_SESSION['usrRole'] =='DIRECTOR')
                {
                    header('location: admin/inviteeDir.php');
                }
			
			}
			
		else
			{
				echo"Invalid username or password!";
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
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo $favIcon;?>">
    <title><?php echo $pageTitle;?></title>
    <!-- ===== Bootstrap CSS ===== -->
    <link href="admin/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- ===== Plugin CSS ===== -->
    <!-- ===== Animation CSS ===== -->
    <link href="admin/css/animate.css" rel="stylesheet">
    <!-- ===== Custom CSS ===== -->
    <link href="admin/css/style.css" rel="stylesheet">
    <!-- ===== Color CSS ===== -->
    <link href="admin/css/colors/green-dark.css" id="theme" rel="stylesheet">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<body class="mini-sidebar">
    <!-- Preloader -->
    <div class="preloader">
        <div class="cssload-speeding-wheel"></div>
    </div>
    <section id="wrapper" class="login-register">
        <div class="login-box">
            <div class="white-box">
                <form class="form-horizontal form-material" id="loginform" method='POST'>
                    <h3 class="box-title m-b-20">Login In</h3>
                    <div class="form-group ">
                        <div class="col-xs-12">
                            <input class="form-control" type="text" required="" placeholder="Username" name="username">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-xs-12">
                            <input class="form-control" type="password" required="" placeholder="Password" name="password">
                        </div>
                    </div>
                    <div class="form-group text-center m-t-20">
                        <div class="col-xs-12">
                            <button class="btn btn-info btn-lg btn-block text-uppercase waves-effect waves-light" type="submit">Log In</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <!-- jQuery -->
    <script src="admin/plugins/components/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="admin/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- Menu Plugin JavaScript -->
    <script src="admin/js/sidebarmenu.js"></script>
    <!--slimscroll JavaScript -->
    <script src="admin/js/jquery.slimscroll.js"></script>
    <!--Wave Effects -->
    <script src="admin/js/waves.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="admin/js/custom.js"></script>
    <!--Style Switcher -->
    <script src="../plugins/components/styleswitcher/jQuery.style.switcher.js"></script>
</body>

</html>
