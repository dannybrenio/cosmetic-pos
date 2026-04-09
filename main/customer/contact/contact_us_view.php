<!--contact area start-->




  <!--breadcrumbs area start-->
  <div class="breadcrumbs_area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                        <ul>
                        <li><a href='customer.php?form=home&page=home'>home</a></li>
                        <li>Contact Us</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--breadcrumbs area end-->


<div class="contact_area">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <div class="contact_message content">
                        <h3>contact us</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod
                          tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim
                          veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex
                          ea commodo consequat.</p>
                        <ul>
                            <li><i class="fa fa-fax"></i> Address : 123 Eme st. 5th avenue.</li>
                            <li><i class="fa fa-envelope-o"> </i> Email: <a
                                    href="">email@gmail.com </a>
                            </li>
                            <li><i class="fa fa-phone"></i> Phone:<a href="tel: 0123456789"> 0123456789 </a> </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                  <?php

                  $errors = array();
                  $success = false;
                  include("contact_functions.php");

                  if(isset($_POST['contact_us_btn'])){
                  $name = $_POST['name'];
                  $email = $_POST['email'];
                  $subject = $_POST['subject'];
                  $message = $_POST['message'];
                  //$edited_address = $_POST['edit_address'];
                  //$edited_address = "";
                  //$edited_gender = $_POST['gender'];
                  //var_dump($edited_gender);
                  $errors = insertContact($name, $email, $subject, $subject, $message);
                    if(!is_array($errors) && $errors){
                      $success = true;
                      //die();
                      }
                  }


                  //$token = $_SESSION['token'];
                  //$settings_fetch = settingFetch($token);

                  ?>

                  <?php if(is_array($errors) && count($errors)>0):?>
      	    					<?php foreach ($errors as $error):?>
      	    						<div class="status alert alert-danger" style=""><?=$error?></div>
      	    					<?php endforeach;?>
  	    				<?php elseif($success): ?>

  	    					<div class="status alert alert-success" style="" id="successMessage">Message sent successfully</div>

  	    				<?php endif;?>
                    <div class="contact_message form">
                        <h3>For Inquiries</h3>
                        <form  method="POST" >
                            <p>
                                <label> Your Name (required)</label>
                                <input name="name" placeholder="Name *" type="text" value="<?=isset($_POST['name'])? $_POST['name']:''?>" required>
                            </p>
                            <p>
                                <label> Your Email (required)</label>
                                <input name="email" placeholder="Email *" type="email" value="<?=isset($_POST['email'])? $_POST['email']:''?>" required>
                            </p>
                            <p>
                                <label> Subject</label>
                                <input name="subject" placeholder="Subject *" type="text" value="<?=isset($_POST['subject'])? $_POST['subject']:''?>" required>
                            </p>
                            <div class="contact_textarea">
                                <label> Your Message</label>
                                <textarea placeholder="Message *" name="message" class="form-control2" value="<?=isset($_POST['message'])? $_POST['message']:''?>" required></textarea>
                            </div>
                            <button type="submit" name="contact_us_btn"> Send</button>
                            <p class="form-messege"></p>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--contact area end-->
