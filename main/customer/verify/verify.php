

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
              include("verify_functions.php");
              // Get email from GET request
              if (isset($_GET['email'])) {
                  $emailmd5 = $_GET['email'];
              } else {
                  $errors[] = "Email not provided. Please check the link.";
              }


              if (isset($_POST['verify_btn'])) {
                  $code = $_POST['code'];
                    
                  if (!empty($emailmd5)) {
                      //echo '<br> before code: sad' . '<br>';
                      //var_dump($emailmd5, $code);
                      //echo $emailmd5;
                      $errors = verifyCode($emailmd5, $code);
                        //echo '<br> after errors code: ' . $code ;
                        //print_r($errors);
                      if (!is_array($errors) && $errors === true) {
                          $success = true;
                          // Optionally redirect or display success message
                           header("Location: customer.php?form=changepass&page=changepass&email=$emailmd5&forgotcode=$code");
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
                            <label>Code<span>*</span></label>
                            <input type="text" name="code">
                        </p>

                        <div class="login_submit">

                            <a href="?form=login&page=login">Already have an account?</a>
                            <br>
                            <a href="?form=register&page=login">Create an account?</a>

                            <button type="submit" name="verify_btn">Submit</button><br>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</center>    
<!-- customer login end -->
