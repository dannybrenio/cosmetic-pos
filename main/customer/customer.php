<?php
ob_start();
session_start();

$user = "";
include("../../config/connection.php");
include("../payment/config.php");
include("cart/cart_function.php");
include("wishlist/wishlist_function.php");
include("redirect.php");
//print_r($_SESSION);
if(isset($_SESSION['loggedin'])){
  //echo " log";
    $id = $_SESSION['token'];
  $stmt = "SELECT user_id, user_name, access FROM users WHERE md5(user_id) = '$id'";
  if($result = $con->query($stmt)){
    if($result->num_rows > 0){
      while($rows = $result->fetch_assoc()){
        $access = $rows['access'];
        $user =  $rows['user_name'];
        $user_id =  $rows['user_id'];
        $_SESSION['user'] = $user;
        $_SESSION['user_id'] = $user_id;
        switch($access){
          case 'admin':
          header("Location: ../admin/admin.php?page=dashboard");
          die();
          break;
          case 'staff':
          header("Location: ../staff/staff.php?page=dashboard");
          die();
          break;
        }
      }
    }else{
      header('Location: ../authentication/authentication_logout.php');
      die();
  }
}
}
/*
 else {
    // Prevent infinite redirection
    if (
        !(isset($_GET['form']) && $_GET['form'] === 'login') ||
        !(isset($_GET['page']) && $_GET['page'] === 'login')
    ) {
        // Redirect only if not already on the login page
        header('Location: ../customer/customer.php?form=login&page=login');
        die();
    }
}
*/
//


if(isset($_GET['form']) && $_GET['form'] === 'home'){
  $form = 'home';

}else{
  $form = 'shop';

}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>MJ Beauty - Beauty & Cosmetic </title>

    <link rel="shortcut icon" type="image/x-icon" href="../../assets/img/favicon.ico">

    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--logo-->





    <!-- CSS
    ========================= -->

    <!--bootstrap min css-->
    <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    <!--owl carousel min css-->
    <link rel="stylesheet" href="../../assets/css/owl.carousel.min.css">
    <!--slick min css-->
    <link rel="stylesheet" href="../../assets/css/slick.css">
    <!--magnific popup min css-->
    <link rel="stylesheet" href="../../assets/css/magnific-popup.css">
    <!--font awesome css-->
    <link rel="stylesheet" href="../../assets/css/font.awesome.css">

    <!--ionicons css-->
    <link rel="stylesheet" href="../../assets/css/ionicons.min.css">
    <!--simple line icons css-->
    <link rel="stylesheet" href="../../assets/css/simple-line-icons.css">
    <!--animate css-->
    <link rel="stylesheet" href="../../assets/css/animate.css">
    <!--jquery ui min css-->
    <link rel="stylesheet" href="../../assets/css/jquery-ui.min.css">
    <!--slinky menu css-->
    <link rel="stylesheet" href="../../assets/css/slinky.menu.css">
    <!--plugins css-->
    <link rel="stylesheet" href="../../assets/css/plugins.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Main Style CSS -->
    <link rel="stylesheet" href="../../assets/css/style.css">

    <!-- Modal CSS -->
    <link rel="stylesheet" href="../../assets/css/modal_swal.css">

    <!--modernizr min js here-->
    <script src="../../assets/js/vendor/modernizr-3.7.1.min.js"></script>


</head>

     <!--mobile menu area start-->
     <div class="off_canvars_overlay">

</div>
<div class="offcanvas_menu">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="canvas_open">
                    <a href="javascript:void(0)"><i class="icon-menu"></i></a>
                </div>
                <div class="offcanvas_menu_wrapper">
                    <div class="canvas_close">
                        <a href="javascript:void(0)"><i class="ion-android-close"></i></a>
                    </div>
                    <div class="language_currency top">
                        <ul>
                          <li class="language"><a href="#"><img src="../../assets/img/icon/language.png" alt="">
                                  English <i class="icon-right ion-ios-arrow-down"></i></a>
                              <ul class="dropdown_language">
                                  <li><a href="#">English</a></li>
                              </ul>
                          </li>
                          <li class="currency"><a href="#"> ₱ <i
                                      class="icon-right ion-ios-arrow-down"></i></a>
                              <ul class="dropdown_currency">
                                  <li><a href="#">₱ Peso</a></li>
                              </ul>
                          </li>
                            <li><a href="tel:0123456789">0123456789</a></li>

                        </ul>
                    </div>
                    <div class="language_currency bottom">
                        <ul>
                            <li><span>Mon - Fri: 8:00 - 18:00</span></li>
                                <?php if (isset($_SESSION['token']) && !empty($_SESSION['token']) ):  ?>
                                    <li><a href="../authentication/authentication_logout.php">Logout</a></li>
                                <?php else: ?>
                                    <li><a href="customer.php?form=login&page=login">Login</a></li>
                                <?php endif; ?>
                            <li><a href='customer.php?form=wishlist&page=wishlist' id="wishlistCountValueMob"></a></li>
                        </ul>
                    </div>
                    <div class="header_account_area">
                        <div class="header_account_list search_list">
                            <a href="javascript:void(0)"><i class="icon-magnifier icons"></i></a>
                            <div class="dropdown_search">
                                <form action="#" method="get">
                                          <input type="hidden" name="form" value="shop">
                                          <input type="hidden" name="page" value="shop">
                                          <input placeholder="Search entire store here ..." type="text" name="search"
                                          value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                                          <button type="submit"><i class="icon-magnifier icons"></i></button>
                                      </form>
                                </form>
                            </div>
                        </div>
                        <div class="header_account_list  mini_cart_wrapper">
                              <a href="customer.php?form=cart&page=cart"><i class="icon-bag icons"></i>
                                        <span class="cart_itemtext">Cart:</span>
                                        <span class="cart_itemtotal" id="priceValueMob"></span>
                                        <span class="item_count" id="countValueMob"> </span>
                                    </a>
                              </div>
                    </div>

                    <div id="menu" class="text-left ">
                        <ul class="offcanvas_main_menu">
                            <li class="menu-item-has-children active">
                                <a href="customer.php?form=home&page=home">Home</a>
                            </li>
                            <li class="menu-item-has-children">
                                <a href="customer.php?form=shop&page=shop">Shop</a>
                            </li>
                            <li class="menu-item-has-children">
                                <a href="#">pages </a>
                                <ul class="sub-menu">
                                    <li><a href='customer.php?form=wishlist&page=wishlist'>Wishlist</a></li>
                                    <li><a href='customer.php?form=contact&page=contact'>Contact Us</a></li>
                                    <li><a href='customer.php?form=login&page=login'>Log In</a></li>
                                    <li><a href='customer.php?form=register&page=login'>Sign Up</a></li>
                                    <li><a href='customer.php?form=profile&page=personalization'>Orders</a></li>
                                </ul>
                            </li>
                            <li class="menu-item-has-children">
                                <a href="customer.php?form=profile&page=personalization">my account</a>
                            </li>
                            <li class="menu-item-has-children">
                                <a href="customer.php?form=contact&page=contact"> Contact Us</a>
                            </li>
                            <li class="menu-item-has-children">
                                <a href="customer.php?form=login&page=login"> Log In</a>
                            </li>
                        </ul>
                    </div>
                    <div class="offcanvas_footer">
                        <span><a href="#"><i class="fa fa-envelope-o"></i> mjbeautyadmin@cs-devops.com</a></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--mobile menu area end-->

<body>
   <?php if($form === 'home'):?>



    <header>
      <div class="main_header">
          <div class="header_top">
              <div class="container">
                  <div class="row align-items-center">
                      <div class="col-lg-4">
                          <div class="language_currency top_left">
                              <ul>
                                  <li class="language"><a href="#"><img src="../../assets/img/icon/language.png" alt="">
                                          English <i class="icon-right ion-ios-arrow-down"></i></a>
                                      <ul class="dropdown_language">
                                          <li><a href="#">English</a></li>
                                      </ul>
                                  </li>
                                  <li class="currency"><a href="#"> ₱ <i
                                              class="icon-right ion-ios-arrow-down"></i></a>
                                      <ul class="dropdown_currency">
                                          <li><a href="#">₱ Peso</a></li>
                                      </ul>
                                  </li>
                                  <li><a href="tel:0123456789">0123456789</a></li>

                              </ul>
                          </div>
                      </div>
                      <div class="col-lg-8 col-md-8">
                          <div class="language_currency text-right">
                              <ul>
                                  <li><span>Mon - Fri: 8:00 - 18:00</span></li>
                                    <?php if (isset($_SESSION['token']) && !empty($_SESSION['token']) ):  ?>
                                        <li><a href="../authentication/authentication_logout.php">Logout</a></li>
                                    <?php else: ?>
                                        <li><a href="customer.php?form=login&page=login">Login</a></li>
                                    <?php endif; ?>
                                  <li><a href='customer.php?form=wishlist&page=wishlist' id="wishlistCountValue"></a></li>
                              </ul>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
          <div class="header_middle header_middle3">
              <div class="container">
                  <div class="row align-items-center">
                      <div class="col-lg-4">
                          <div class="search_box3">
                              <div class="header_account_list search_list">
                                  <a href="javascript:void(0)"><i class="icon-magnifier icons"></i></a>
                                  <div class="dropdown_search">
                                      <form action="#" method="get">
                                          <input type="hidden" name="form" value="shop">
                                          <input type="hidden" name="page" value="shop">
                                          <input placeholder="Search entire store here ..." type="text" name="search"
                                          value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                                          <button type="submit"><i class="icon-magnifier icons"></i></button>
                                      </form>
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-4">
                          <div class="logo">
                              <a href="customer.php?form=shop&page=shop"><img src="../../assets/img/logo/MJlogo.png" alt=""></a>
                          </div>
                      </div>
                      <div class="col-lg-4">
                          <div class="mini_cart_wrapper3">
                              <div class="header_account_list  mini_cart_wrapper">
                              <a href="customer.php?form=cart&page=cart"><i class="icon-bag icons"></i>
                                        <span class="cart_itemtext">Cart:</span>
                                        <span class="cart_itemtotal" id="priceValue"></span>
                                        <span class="item_count" id="countValue"> </span>
                                    </a>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
          <div class="header_bottom header_bottom4 sticky-header">
              <div class="container">
                  <div class="row">
                      <div class="col-lg-10 offset-lg-1">



                       <!--main menu start-->
                       <div class="main_menu menu_three menu_position">
                                 <nav>
                                     <ul>
                                         <li><a class="active" href='customer.php?form=home&page=home'>home</a>
                                         </li>
                                         <li class="mega_items"><a href="customer.php?form=shop&page=shop">shop</a>
                                         </li>

                                         <li><a href="#">pages <i class="fa fa-angle-down"></i></a>
                                             <ul class="sub_menu pages">
                                                 <li><a href='customer.php?form=wishlist&page=wishlist'>Wishlist</a></li>
                                                 <li><a href="customer.php?form=contact&page=contact">Contact Us</a></li>
                                                 <li><a href="customer.php?form=login&page=login">Log In</a></li>
                                                 <li><a href="customer.php?form=register&page=login">Sign Up</a></li>
                                                 <li><a href="customer.php?form=profile&page=personalization">My Account</a></li>
                                                 <li><a href="customer.php?form=orders&page=orders">Orders</a></li>
                                             </ul>
                                         </li>
                                         <li><a href="customer.php?form=contact&page=contact"> Contact Us</a></li>
                                         <li><a href="customer.php?form=profile&page=personalization">My Account</a></li>
                                     </ul>
                                 </nav>
                             </div>
                             <!--main menu end-->
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </header>

  <!--header area end-->
<?php else:?>
<header>
    <div class="main_header">
        <div class="header_top">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-4">
                        <div class="language_currency top_left">
                            <ul>
                                <li class="language"><a href="#"><img src="../../assets/img/icon/language.png" alt="">
                                        English <i class="icon-right ion-ios-arrow-down"></i></a>
                                    <ul class="dropdown_language">
                                        <li><a href="#">English</a></li>

                                    </ul>
                                </li>
                                <li class="currency"><a href="#"> ₱ <i
                                            class="icon-right ion-ios-arrow-down"></i></a>
                                    <ul class="dropdown_currency">
                                        <li><a href="#">₱ Peso</a></li>
                                    </ul>
                                </li>
                                <li><a href="tel:0123456789">0123456789</a></li>

                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-8">
                        <div class="language_currency text-right">
                            <ul>
                                <li><span>Mon - Fri: 8:00 - 18:00</span></li>

                                        <?php if (isset($_SESSION['token']) && !empty($_SESSION['token']) ):  ?>
                                            <li><a href="../authentication/authentication_logout.php">Logout</a></li>
                                        <?php else: ?>
                                            <li><a href="customer.php?form=login&page=login">Login</a></li>
                                        <?php endif; ?>

                                </li>
                                <li><a href='customer.php?form=wishlist&page=wishlist' id="wishlistCountValue"></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header_middle sticky-header">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-2">
                        <div class="logo">
                            <a href="customer.php?form=home&page=home"><img src="../../assets/img/logo/MJlogo.png" alt=""></a>
                        </div>

                    </div>
                    <div class="col-lg-10">
                        <div class="header_right_info menu_position">
                            <!--main menu start-->
                            <div class="main_menu">
                                <nav>
                                    <ul>
                                        <li><a href="customer.php?form=home&page=home">Home</a>
                                        </li>



                                        <li class="mega_items"><a class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'shop') ? 'active' : ''; ?>" href="customer.php?form=shop&page=shop" href="customer.php?form=shop&page=shop">Shop</a>




                                        </li>
                                        <li><a href="#">pages <i class="fa fa-angle-down"></i></a>
                                            <ul class="sub_menu pages">
                                                <li><a href='customer.php?form=wishlist&page=wishlist'>Wishlist</a></li>
                                                <li><a href="customer.php?form=contact&page=contact">Contact Us</a></li>
                                                <li><a href="customer.php?form=login&page=login">Log In</a></li>
                                                <li><a href="customer.php?form=register&page=login">Sign Up</a></li>
                                                <li><a href="customer.php?form=profile&page=personalization">My Account</a></li>
                                                <li><a href="customer.php?form=orders&page=orders">Orders</a></li>
                                            </ul>
                                        </li>
                                        <li ><a class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'contact') ? 'active' : ''; ?>" href="customer.php?form=contact&page=contact"> Contact Us</a></li>
                                        <li><a class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'personalization') ? 'active' : ''; ?>" href="customer.php?form=profile&page=personalization"> My Account</a></li>
                                    </ul>
                                </nav>
                            </div>
                            <!--main menu end-->
                            <div class="header_account_area">
                                <div class="header_account_list search_list">
                                    <a href="javascript:void(0)"><i class="icon-magnifier icons"></i></a>
                                    <div class="dropdown_search">
                                    <form action="#" method="get">
                                          <input type="hidden" name="form" value="shop">
                                          <input type="hidden" name="page" value="shop">
                                          <input placeholder="Search entire store here ..." type="text" name="search"
                                          value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                                            <button type="submit"><i class="icon-magnifier icons"></i></button>
                                        </form>
                                    </div>
                                </div>
                                <div class="header_account_list  mini_cart_wrapper">
                                   <!--  <a href="javascript:void(0)"><i class="icon-bag icons"></i> -->
                                    <a href="customer.php?form=cart&page=cart"><i class="icon-bag icons"></i>
                                        <span class="cart_itemtext">Cart:</span>
                                        <span class="cart_itemtotal" id="priceValue"></span>
                                        <span class="item_count" id="countValue"> </span>
                                    </a>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!--header area end-->
<?php endif; ?>

<?php

                if(isset($_GET['page'])){
                $page = $_GET['page'];
                switch ($page){
                        case 'home':
                        include("products/product_home.php");
                        break;
                        case 'shop':
                        include("products/product_grid_view.php");
                        break;
                        case 'productView':
                        include("products/product_display_view.php");
                        break;
                        case 'cart':
                        include("cart/cart_table.php");
                        break;
                        case 'wishlist':
                        include("wishlist/wishlist_table.php");
                        break;
                        case 'orders':
                        include("orders/order_table.php");
                        break;
                        case 'orders_detail':
                        include("orders/order_details_table.php");
                        break;
                        case 'checkout':
                        include("orders/checkout.php");
                        break;
                        case 'contact':
                        include("contact/contact_us_view.php");
                        break;
                        case 'personalization':
                        include("personalization/my_account.php");
                        break;
                        case 'forgot':
                        include("forgot/forgot.php");
                        break;
                        case 'verify':
                        include("verify/verify.php");
                        break;
                        case 'changepass':
                        include("changepass/changepass.php");
                        break;
                        case 'login':
                        include("../authentication/authentication_forms.php");
                        break;
                }
            }


            ?>
</body>

<!--footer area start-->
<footer class="footer_widgets">
    <div class="footer_top">
        <div class="container">
            <div class="row">
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="widgets_container widget_menu">
                        <h3>Information</h3>
                        <div class="footer_menu">

                            <ul>
                                <li><a href="#">Delivery</a></li>
                                <li><a href="customer.php?form=contact&page=contact"> Contact Us</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="widgets_container widget_menu">
                        <h3>Shop</h3>
                        <div class="footer_menu">
                            <ul>
                                <li><a href="customer.php?form=login&page=login">Login</a></li>
                                <li><a href="customer.php?form=profile&page=personalization"> My account</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="widgets_container widget_menu">
                        <h3>My Account</h3>
                        <div class="footer_menu">
                            <ul>
                                <li><a href="#">Personal info</a></li>
                                <li><a href="customer.php?form=orders&page=orders">Orders</a></li>
                                <li><a href="#">Addresses</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="widgets_container widget_menu">
                        <h3>Follow us on</h3>
                        <div class="footer_menu">
                            <ul>
                                <li><a href="https://www.facebook.com/dalisaymaryjoyL"><i class="fa fa-facebook" aria-hidden="true"></i> Facebook</a></li>
                                <li><a href="https://www.instagram.com/mjbeauty_main_supplier/"><i class="fa fa-instagram" aria-hidden="true"></i> Instagram</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-8 col-sm-12">
                    <div class="widgets_container widget_newsletter">
                        <h3>Subscribe</h3>
                        <p>You may unsubscribe at any moment. For that purpose, please find our contact info in the
                            legal notice.</p>
                        <div class="subscribe_form">
                            <form id="mc-form" class="mc-form footer-newsletter">
                                <input id="mc-email" type="email" autocomplete="off"
                                    placeholder="Your email address" />
                                <button id="mc-submit"><i class="icon-arrow-right-circle icons"></i></button>
                            </form>
                            <!-- mailchimp-alerts Start -->
                            <div class="mailchimp-alerts text-centre">
                                <div class="mailchimp-submitting"></div><!-- mailchimp-submitting end -->
                                <div class="mailchimp-success"></div><!-- mailchimp-success end -->
                                <div class="mailchimp-error"></div><!-- mailchimp-error end -->
                            </div><!-- mailchimp-alerts end -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer_bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6">
                    <div class="copyright_area">
                        <p class="copyright-text">&copy; 2018 <a href='customer.php?form=home&page=home'>MJ Beauty</a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="footer_payment text-right">
                        <a href="#"><img src="../../assets/img/icon/paypal1.jpg" alt=""></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!--footer area end-->


<!-- JS
============================================ -->
<!-- cart js -->
<script src="../../assets/js/ajax_cart.js"></script>

<!-- wishlist js -->
<script src="../../assets/js/ajax_wishlist.js"></script>
<!-- sweet alert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- jquery min js  conflicts with datatables -->
  <script src="../../assets/js/vendor/jquery-3.4.1.min.js"></script>


<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous"/> -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>

<!--popper min js-->
<script src="../../assets/js/popper.js"></script>
<!--bootstrap min js-->
<script src="../../assets/js/bootstrap.min.js"></script>
<!--owl carousel min js-->
<script src="../../assets/js/owl.carousel.min.js"></script>
<!--slick min js-->
<script src="../../assets/js/slick.min.js"></script>
<!--magnific popup min js-->
<script src="../../assets/js/jquery.magnific-popup.min.js"></script>
<!--counterup min js-->
<script src="../../assets/js/jquery.counterup.min.js"></script>
<!--jquery countdown min js-->
<script src="../../assets/js/jquery.countdown.js"></script>
<!--jquery ui min js-->
<script src="../../assets/js/jquery.ui.js"></script>
<!--jquery elevatezoom min js-->
<script src="../../assets/js/jquery.elevatezoom.js"></script>
<!--isotope packaged min js-->
<script src="../../assets/js/isotope.pkgd.min.js"></script>
<!--slinky menu js-->
<script src="../../assets/js/slinky.menu.js"></script>
<!-- Plugins JS -->
<script src="../../assets/js/plugins.js"></script>

<!-- Main JS -->
<script src="../../assets/js/main.js"></script>

</html>
