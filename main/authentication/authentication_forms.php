<?php
$errors = array();
$success = false;

?>

<?php
//include("../../config/connection.php");
include("authentication_functions.php");

if(isset($_SESSION['token'])){
  $id = $_SESSION['token'];
  $stmt = "SELECT access FROM users WHERE md5(user_id) = '$id'";
  if($result = $con->query($stmt)){
    if($result->num_rows > 0){
      while($rows = $result->fetch_assoc()){
        $access = $rows['access'];
        switch($access){
          case 'admin':
            header("Location: ../admin/admin.php");
          die();
          break;
          case 'staff':
            header("Location: ../staff/staff.php");
          die();
          break;
          case 'customer':
            header("Location: ../customer/customer.php?form=home&page=home");
            die();
            break;
        }
      }
    }
  }
}

if(isset($_GET['form']) && $_GET['form'] === 'register'){
  $form = 'register';
 // header('Location: customer.php?form=register&page=login');
}else{
  $form = 'login';
 // header('Location: customer.php?form=login&page=login');
}



if($_SERVER['REQUEST_METHOD'] === 'POST'){
  if(isset($_POST['formHid']) && $_POST['formHid'] === 'login'){
    $username = addslashes($_POST['usernameTb']);
    $password = addslashes($_POST['passwordTb']);
    login($username, $password);
  }elseif(isset($_POST['formHid']) && $_POST['formHid'] === 'register'){
    $username = addslashes($_POST['usernameTb']);
    $password = addslashes($_POST['passwordTb']);
    $email = addslashes($_POST['emailTb']);

    $errors = register($username, $password, $email);
    if(!is_array($errors) && $errors){
      $success = true;
      //die();
      }
    //validate otp
  }
}

 ?>


    <?php if($form === 'login'): ?>

  <!--breadcrumbs area start-->
  <div class="breadcrumbs_area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                        <ul>
                            <li><a href='customer.php?form=home&page=home'>home</a></li>
                            <li>Login</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--breadcrumbs area end-->

    <!-- customer login start -->
    <center>
    <div class="customer_login">
        
        <div class="container">
                <!--login area start-->
                <div class="col-lg-6 col-md-6">
                     
                  <?php if (isset($_SESSION['login_errors'])): ?>
                    <?php foreach ($_SESSION['login_errors'] as $errors): ?>
                        <div class="status alert alert-danger mt-3"><?=$errors; ?></div>
                    <?php endforeach; ?>
                    <?php unset($_SESSION['login_errors']); ?>
                  <?php endif; ?>
                    <div class="account_form">
                      <br>
                      <h2 style="color: white;">login</h2>
                        <form method="post">
                        <input type="hidden" name="formHid" value="login">
                            <p>
                                <label>Username<span>*</span></label>
                                <input type="text" name="usernameTb">
                            </p>
                            <p>
                                <label>Password <span>*</span></label>
                                <input type="password" name="passwordTb">
                            </p>
                            <div class="login_submit">

                                <a href="?form=forgot&page=forgot">Forgot Password?</a>
                                <br>
                                <a href="?form=register&page=login">Create an account?</a>
                                <!--
                                <label for="remember">
                                  <input id="remember" type="checkbox">
                                    Remember me
                                </label>
                                -->
                                <button type="submit">Login</button>
                                <!--
                                <button type="reset">Reset Input</button><br>
                                -->
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </center>
    <!-- customer login end -->

<?php else: ?>

  <!--breadcrumbs area start-->
  <div class="breadcrumbs_area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                        <ul>
                            <li><a href='Home.php'>home</a></li>
                            <li>Login</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--breadcrumbs area end-->

    <!-- register area start -->
    <center>
    <div class="customer_login">
      
        <div class="container">
                <!--register area start-->
                <div class="col-lg-6 col-md-6">
                    
                  <?php if(is_array($errors) && count($errors)>0):?>
                        <?php foreach ($errors as $error):?>
                          <div class="status alert alert-danger mt-3"><?=$error?></div>
                        <?php endforeach;?>
                  <?php elseif($success): ?>
                    <?php
                    header("Location: ../customer/customer.php?form=login&page=login");
                    die();
                    ?>
                  <?php endif;?>
                    <div class="account_form register">
                      <br>
                      <h2 style="color: white;">Register</h2>
                        <form method="post">
                        <input type="hidden" name="formHid" value="register">
                            <p>
                                <label>Username <span>*</span></label>
                                <input type="text" name="usernameTb">
                            </p>
                            <p>
                                <label>Email address <span>*</span></label>
                                <input type="text" name="emailTb">
                            </p>
                            <p>
                                <label>Password <span>*</span></label>
                                <input type="password" name="passwordTb">
                            </p>

                            <div class="login_submit">
                                <a href="?form=login&page=login">Already have an account?</a>
                                <button  type="submit">Register</button>
                                <!--
                                <button  type="reset">Reset Input</button><br>
                                -->
                            </div>
                        </form>
                    </div>
                </div>
                <!--register area end-->
            </div>
        </div>
    </center>
    <!-- customer login end -->


<?php endif; ?>
