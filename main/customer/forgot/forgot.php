

<!--breadcrumbs area start-->
<div class="breadcrumbs_area">
      <div class="container">
          <div class="row">
              <div class="col-12">
                  <div class="breadcrumb_content">
                      <ul>
                          <li><a href='customer.php?form=home&page=home'>home</a></li>
                          <li>Forgot Password</li>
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
                
              <?php

              $errors = array();
              $success = false;
              include("forgot_functions.php");

              if(isset($_POST['forgot_btn'])){

              $email = $_POST['email'];

              $errors = checkUsername($email);
                if(!is_array($errors) && $errors){
                  $success = true;
                  $emailmd5 = md5($email);
                  header("Location: customer.php?form=verify&page=verify&email=$emailmd5");
                  exit;

                  //die();
                  }
              }


              //$token = $_SESSION['token'];
              //$settings_fetch = settingFetch($token);



              ?>

              <?php if(is_array($errors) && count($errors)>0):?>
              <?php foreach ($errors as $error):?>
                <div class="status alert alert-danger mt-3"><?=$error?></div>
              <?php endforeach;?>
            <?php endif;?>
            <?php if($success):?>
              <div class="status alert alert-success" style="" id="successMessage">Message sent successfully</div>

            <?php endif;?>
               
                <div class="account_form">
                  <br>
                  <h2 style="color: white;">Forgot Password</h2>
                    <form method="post">
                    <input type="hidden" name="formHid" value="forgot">
                        <p>
                            <label>Email<span>*</span></label>
                            <input type="text" name="email">
                        </p>

                        <div class="login_submit">

                            <a href="?form=login&page=login">Already have an account?</a>
                            <br>
                            <a href="?form=register&page=login">Create an account?</a>

                            <button type="submit" name="forgot_btn">Reset Password</button><br>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</center>
<!-- customer login end -->
