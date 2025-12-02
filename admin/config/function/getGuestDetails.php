<?php
include('../db_config.php');
$mysqli = new mysqli($servername, $dbUser , $dbPass, $dbname);
if($mysqli->connect_error) {
    exit('Could not connect');
}
mysqli_query($mysqli, "SET NAMES 'utf8';");
$sql = "select pro_id,gst_phone,gst_email,gst_fullname,gst_dof,gst_membership,gst_gender from iris_profiles where gst_phone = ? ";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $_GET['q']);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($proId,$guestMobile,$guestEmail,$guestFullName,$guestDof,$guestMembership,$guestGender);
$stmt->fetch();
$stmt->close();

$guestMobile = $_GET['q'];

if(!empty($guestMobile))
{
echo "<div id='shipperInfoDiv'>
<h3 class='box-title'>Guest Info</h3>
<hr class='m-t-0 m-b-40'>
<div class='row'>
    <div class='col-md-6'>
        <div class='form-group'>
            <label class='control-label col-md-3'>Guest Mobile<span style='color:red'> *</span></label>
            <div class='col-sm-9'>
                <div class='input-group'>
                    <div class='input-group-addon'><i class='fa fa-phone'></i></div>
                    <input type='text' class='form-control' id='guestMobile' name='guestMobile' onchange='showGuestDetails(this.value)' value='".$guestMobile."' required> 
                </div>
            </div>
        </div>
    </div>
    <!--/span-->
    <div class='col-md-6'>
        <div class='form-group'>
            <label class='control-label col-md-3'>E-Mail</label>
            <div class='col-sm-9'>
                <div class='input-group'>
                    <div class='input-group-addon'><i class='ti-email'></i></div>
                    <input type='email' class='form-control' placeholder='name@example.com' name='guestEmail' value='".$guestEmail."'> 
                </div>
            </div>
        </div>
    </div>
    <!--/span-->
</div>
<!--/row-->
<div class='row'>
    <div class='col-md-6'>
        <div class='form-group'>
            <label class='control-label col-md-3'>Guest Full Name <span style='color:red'> *</span></label>
            <div class='col-sm-9'>
                <div class='input-group'>
                    <div class='input-group-addon'><i class='fa fa-user'></i></div>
                    <input type='text' class='form-control' placeholder='John Mark' name='guestFullName' value='".$guestFullName."' required> 
                </div>
            </div>
        </div>
    </div>
    <!--/span-->
    <div class='col-md-6'>
        <div class='form-group'>
            <label class='control-label col-md-3'>Date of Birth</label>
            <div class='col-sm-9'>
                <div class='input-group'>
                    <div class='input-group-addon'><i class='fa fa-calendar'></i></div>
                    <input type='date' class='form-control' placeholder='dd/mm/yyyy' name='guestDof' value='".$guestDof."'>
                </div>
            </div>
        </div>
    </div>
    <!--/span-->
</div>
<!--/row-->
<div class='row'>
    <div class='col-md-6'>
        <div class='form-group'>
            <label class='control-label col-md-3'>Gender <span style='color:red'> *</span></label>
            <div class='col-sm-9'>
                <div class='input-group'>
                    <div class='input-group-addon'><i class='fa fa-users'></i></div>
                    <select class='form-control' name='guestGender' required>
                        <option value='' hidden disable >-- Select From Menu --</option>
                        <option value='Male' ";if($guestGender =='Male'){echo 'selected';} echo">Male</option>
                        <option value='Female'";if($guestGender =='Female'){echo 'selected';} echo">Female</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <!--/span-->
    <div class='col-md-6'>
        <div class='form-group'>
            <label class='control-label col-md-3'>Membership No.</label>
            <div class='col-sm-9'>
                <div class='input-group'>
                    <div class='input-group-addon'><i class='fa fa-ticket'></i></div>
                    <input type='text' class='form-control' placeholder='123456789XXXXX' name='guestMembership' value='".$guestMembership."'>
                </div>
            </div>
        </div>
    </div>
    <!--/span-->
</div>
</div>";
}

if(!empty($guestMobile))
{
    echo "<div id='shipperInfoDiv'>
    <h3 class='box-title'>Guest Info</h3>
    <hr class='m-t-0 m-b-40'>
    <div class='row'>
        <div class='col-md-6'>
            <div class='form-group'>
                <label class='control-label col-md-3'>Guest Mobile<span style='color:red'> *</span></label>
                <div class='col-sm-9'>
                    <div class='input-group'>
                        <div class='input-group-addon'><i class='fa fa-phone'></i></div>
                        <input type='text' class='form-control' id='guestMobile' name='guestMobile' onchange='showGuestDetails(this.value)' value='".$guestMobile."' required> 
                    </div>
                </div>
            </div>
        </div>
        <!--/span-->
        <div class='col-md-6'>
            <div class='form-group'>
                <label class='control-label col-md-3'>E-Mail</label>
                <div class='col-sm-9'>
                    <div class='input-group'>
                        <div class='input-group-addon'><i class='ti-email'></i></div>
                        <input type='email' class='form-control' placeholder='name@example.com' name='guestEmail' value='".$guestEmail."'> 
                    </div>
                </div>
            </div>
        </div>
        <!--/span-->
    </div>
    <!--/row-->
    <div class='row'>
        <div class='col-md-6'>
            <div class='form-group'>
                <label class='control-label col-md-3'>Guest Full Name <span style='color:red'> *</span></label>
                <div class='col-sm-9'>
                    <div class='input-group'>
                        <div class='input-group-addon'><i class='fa fa-user'></i></div>
                        <input type='text' class='form-control' placeholder='John Mark' name='guestFullName' value='".$guestFullName."' required> 
                    </div>
                </div>
            </div>
        </div>
        <!--/span-->
        <div class='col-md-6'>
            <div class='form-group'>
                <label class='control-label col-md-3'>Date of Birth</label>
                <div class='col-sm-9'>
                    <div class='input-group'>
                        <div class='input-group-addon'><i class='fa fa-calendar'></i></div>
                        <input type='date' class='form-control' placeholder='dd/mm/yyyy' name='guestDof' value='".$guestDof."'>
                    </div>
                </div>
            </div>
        </div>
        <!--/span-->
    </div>
    <!--/row-->
    <div class='row'>
        <div class='col-md-6'>
            <div class='form-group'>
                <label class='control-label col-md-3'>Gender <span style='color:red'> *</span></label>
                <div class='col-sm-9'>
                    <div class='input-group'>
                        <div class='input-group-addon'><i class='fa fa-users'></i></div>
                        <select class='form-control' name='guestGender' required>
                            <option value='' hidden disable >-- Select From Menu --</option>
                            <option value='Male' ";if($guestGender =='Male'){echo 'selected';} echo">Male</option>
                            <option value='Female'";if($guestGender =='Female'){echo 'selected';} echo">Female</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <!--/span-->
        <div class='col-md-6'>
            <div class='form-group'>
                <label class='control-label col-md-3'>Membership No.</label>
                <div class='col-sm-9'>
                    <div class='input-group'>
                        <div class='input-group-addon'><i class='fa fa-ticket'></i></div>
                        <input type='text' class='form-control' placeholder='123456789XXXXX' name='guestMembership' value='".$guestMembership."'>
                    </div>
                </div>
            </div>
        </div>
        <!--/span-->
    </div>
    </div>";   
}



?>
