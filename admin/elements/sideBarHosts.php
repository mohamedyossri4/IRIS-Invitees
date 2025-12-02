<aside class="sidebar" role="navigation">
            <div class="scroll-sidebar">
                <div class="user-profile">
                    <div class="dropdown user-pro-body">
                        <div class="profile-image">
                            <img src="../plugins/images/users/Original.png" alt="user-img" class="img-circle">
                            <a href="javascript:void(0);" class="dropdown-toggle u-dropdown text-blue" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                <span class="badge badge-danger">
                                    <i class="fa fa-angle-down"></i>
                                </span>
                            </a>
                            <ul class="dropdown-menu animated flipInY">
                                <li><a href="javascript:void(0);"><i class="fa fa-user"></i> Change Password</a></li>
                            </ul>
                        </div>
                        <p class="profile-text m-t-15 font-16"><a href="javascript:void(0);"><?php echo $_SESSION['usrFullName'];?></a></p>
                    </div>
                </div>
                <nav class="sidebar-nav">
                    <ul id="side-menu">
 
                        <li>
                            <a href="inviteesu.php" aria-expanded="false"><i class="icon-folder-alt fa-fw"></i> <span class="hide-menu"> Invitees </span></a>
                        </li>
                        <li>
                            <a href="inviteesCheckedIn.php" aria-expanded="false"><i class="icon-folder-alt fa-fw"></i> <span class="hide-menu"> All Checked In </span></a>
                        </li>
                        <li>
                            <a href="adminDashboard.php" aria-expanded="false"><i class="icon-folder-alt fa-fw"></i> <span class="hide-menu"> Dashboard </span></a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>