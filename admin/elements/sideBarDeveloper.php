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
                        <!-- <li>
                            <a class="waves-effect" href="javascript:void(0);" aria-expanded="false"><i class="icon-basket fa-fw"></i> <span class="hide-menu"> eCommerce </span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li> <a href="index4.html">Dashboard</a> </li>
                                <li> <a href="products.html">Products</a> </li>
                                <li> <a href="product-detail.html">Product Detail</a> </li>
                                <li> <a href="product-edit.html">Product Edit</a> </li>
                                <li> <a href="product-orders.html">Product Orders</a> </li>
                                <li> <a href="product-cart.html">Product Cart</a> </li>
                                <li> <a href="product-checkout.html">Product Checkout</a> </li>
                            </ul>
                        </li> -->

                        <li>
                            <a href="adminDashboard.php" aria-expanded="false"><i class="icon-screen-desktop fa-fw"></i> <span class="hide-menu"> Dashboard </span></a>
                        </li>
                        <li>
                            <a href="reservationsAll.php" aria-expanded="false"><i class="icon-folder-alt fa-fw"></i> <span class="hide-menu"> Reservations </span></a>
                        </li>
                        <li>
                            <a href="reservationsCheckedIn.php" aria-expanded="false"><i class="icon-login fa-fw"></i> <span class="hide-menu"> Checked In </span></a>
                        </li>
                        <li>
                            <a href="reservationsCheckedOut.php" aria-expanded="false"><i class="icon-logout fa-fw"></i> <span class="hide-menu"> Checked Out </span></a>
                        </li>
                        <li>
                            <a href="reservationsCancel.php" aria-expanded="false"><i class="icon-close fa-fw"></i> <span class="hide-menu"> Cancelled </span></a>
                        </li>

                        <li>
                            <a href="customersAll.php" aria-expanded="false"><i class="fa fa-users fa-fw"></i> <span class="hide-menu"> Customers </span></a>
                        </li>

                        <li>
                            <a href="usersAll.php" aria-expanded="false"><i class="fa fa-user fa-fw"></i> <span class="hide-menu"> Users </span></a>
                        </li>

                        <li>
                            <a href="#" aria-expanded="false"><i class="icon-settings fa-fw"></i> <span class="hide-menu"> Configurations </span></a>
                        </li>

                    </ul>
                </nav>
            </div>
        </aside>