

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
              include("changepass_functions.php");
              // Get email and code from GET request
              if (isset($_GET['email']) && isset($_GET['forgotcode'])) {
                  $emailmd5 = $_GET['email'];
                  $code = $_GET['forgotcode'];
              } else {
                  $errors[] = "Invalid link. Please check the URL.";
              }


              if (isset($_POST['changepass_btn'])) {
                  $new_pass = $_POST['new_pass'];
                  $confirm_pass = $_POST['confirm_pass'];

                  // Password validation
                  if (empty($new_pass) || empty($confirm_pass)) {
                      $errors[] = "Both password fields are required.";
                  } elseif ($new_pass !== $confirm_pass) {
                      $errors[] = "Passwords do not match.";
                  } elseif (strlen($new_pass) < 8) {
                      $errors[] = "Password must be at least 8 characters long.";
                  } else {
                      // Call function to change password
                      $errors = changePass($emailmd5, $code, $new_pass);
                      if (!is_array($errors) && $errors === true) {
                          $success = true;
                          // Optionally redirect
                          header("Location: customer.php?form=login&page=login");
                          exit;
                      }
                  }
              }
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
                  <h2 style="color: white;">Code Verification</h2>
                    <form method="post">
                    <input type="hidden" name="formHid" value="verify">
                        <p>
                            <label>New Password<span>*</span></label>
                            <input type="password" name="new_pass">
                        </p>
                        <p>
                            <label>Confirm New Password<span>*</span></label>
                            <input type="password" name="confirm_pass">
                        </p>
                        <div class="login_submit">

                            <a href="?form=login&page=login">Already have an account?</a>
                            <br>
                            <a href="?form=register&page=login">Create an account?</a>

                            <button type="submit" name="changepass_btn">Submit</button><br>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</center>    
<!-- customer login end -->
