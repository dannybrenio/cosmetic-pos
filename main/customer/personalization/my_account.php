


<body>

  <!--breadcrumbs area start-->
  <div class="breadcrumbs_area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                        <ul>
                        <li><a href='customer.php?form=home&page=home'>home</a></li>
                        <li>My account</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--breadcrumbs area end-->

    <!-- my account start  -->
    <section class="main_content_area">
        <div class="container">
            <div class="account_dashboard">
                <div class="row">
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <!-- Nav tabs -->
                        <div class="dashboard_tab_button">
                            <ul role="tablist" class="nav flex-column dashboard-list">
                                <li><a href="#dashboard" data-bs-toggle="tab" class="nav-link active">Dashboard</a></li>
                                <li><a href="#account-details" data-bs-toggle="tab" class="nav-link">Account details</a></li>
                                <li> <a href="#orders" data-bs-toggle="tab" class="nav-link">Orders</a></li>
                                <li> <a href="#privacy" data-bs-toggle="tab" class="nav-link">Privacy Settings</a></li>
                                <!--
                                <li><a href="#address" data-bs-toggle="tab" class="nav-link">Addresses</a></li>
                                -->

                                <!--
                                <li><a href="../authentication/authentication_logout.php" class="nav-link no-bootstrap-tab">Logout</a></li>
                                -->
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-9 col-lg-9">
                        <!-- Tab panes -->
                        <div class="tab-content dashboard_content">
                            <div class="tab-pane fade show active" id="dashboard">
                                <h3>Dashboard </h3>
                                <p>From your account dashboard. you can easily check &amp; view your <a href="#">recent
                                        orders</a>, manage your <a href="#">shipping and billing addresses</a> and <a
                                        href="#">Edit your password and account details.</a></p>
                            </div>
                            <div class="tab-pane fade" id="orders">
                                <h3>Orders</h3>
                                <div class="table-responsive">
                                   <!-- table -->

                                  <?php include("orders/order_table.php"); ?>

                                <!-- table -->
                                </div>
                            </div>
                            <div class="tab-pane" id="address">
                                <p>The following addresses will be used on the checkout page by default.</p>
                                <h4 class="billing-address">Billing address</h4>
                                <a href="#" class="view">Edit</a>
                                <p><strong>Full Name: Jasmin Dalisay</strong></p>
                                <address>
                                    <span><strong>Phone Number:</strong> 09.......</span>,
                                    <br>
                                    <span><strong>City:</strong> Caloocan</span>,
                                    <br>
                                    <span><strong>Region:</strong> Metro Manila</span>,
                                    <br>
                                    <span><strong>Barangay:</strong> 111</span>,
                                    <br>
                                    <span><strong>ZIP:</strong> 1403</span>,
                                    <br>
                                    <span><strong>Country:</strong> PH</span>
                                </address>
                            </div>
                            <div class="tab-pane fade" id="account-details">
                                <h3>Account details </h3>
                                <div class="login">
                                    <div class="login_form_container">
                                        <div class="account_login_form">



                                          <?php
                                            include("personalization_functions.php");
                                            $acc_errors = array();
                                            $acc_success = false;

                                            if (isset($_POST['customer_settings_set_btn'])) {
                                                    // Get the form data
                                                    $edit_user_id = $_POST['edit_user_id'];
                                                    $edited_first_name = $_POST['edit_first_name'];
                                                    $edited_last_name = $_POST['edit_last_name'];
                                                    $edited_phone_number = $_POST['edit_phone_number'];
                                                    $edited_address = "";  // Assuming you want to leave the address empty
                                                    $edited_gender = $_POST['gender'];

                                                    // Profile image file data
                                                    $profile_image = $_FILES['profile_image']['name'] ?? null;
                                                    $upload_success = false;

                                                    // Validation logic
                                                    if (empty($edited_first_name)) {
                                                      $acc_errors[] = "First Name is required.";
                                                    }
                                                    if (empty($edited_last_name)) {
                                                      $acc_errors[] = "Last Name is required.";
                                                    }
                                                    if (empty($edited_phone_number) || !preg_match('/^[0-9]{11}$/', $edited_phone_number)) {
                                                      $acc_errors[] = "A valid Phone Number is required (11 digits).";
                                                    }
                                                    //More validation
                                                    if (!preg_match("/^[a-zA-Z\s'-]+$/", $edited_first_name) 
                                                        || !preg_match("/^[a-zA-Z\s'-]+$/", $edited_last_name) ) {
                                                        $acc_errors[] = "Names can only contain letters, spaces, hyphens, and apostrophes.";
                                                    }
                                                    if (strlen($edited_first_name) < 2 || strlen($edited_first_name) > 50
                                                        || strlen($edited_last_name) < 2 || strlen($edited_last_name) > 50 ) {
                                                        $acc_errors[] = "Names must be between 2 and 50 characters.";
                                                    }

                                                    // Profile image validation
                                                    if (!empty($profile_image)) {
                                                          // Define the upload directory
                                                          $targetDir = $_SERVER['DOCUMENT_ROOT'] . '/beautyshop/images/';
                                                          $targetFilePath = $targetDir . basename($profile_image);

                                                          // Check the file extension
                                                          $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
                                                          $allowedTypes = ['jpg', 'jpeg', 'png'];

                                                          if (!in_array(strtolower($fileType), $allowedTypes)) {
                                                              $acc_errors[] = "Only JPG, JPEG, and PNG files are allowed.";
                                                          }

                                                          // Check the file size (5MB limit)
                                                          if ($_FILES['profile_image']['size'] > 5 * 1024 * 1024) {
                                                              $acc_errors[] = "File size exceeds the limit of 5MB.";
                                                          }

                                                          // Check if the file is a valid image
                                                          if (!getimagesize($_FILES['profile_image']['tmp_name'])) {
                                                              $acc_errors[] = "The uploaded file is not a valid image.";
                                                          }

                                                            // If no errors, move the file to the target directory
                                                            if (empty($acc_errors)) {
                                                                // Create a unique file name to avoid overwriting
                                                                $sanitizedFileName = preg_replace('/[^a-zA-Z0-9\-\_\.]/', '', basename($profile_image)); // Sanitizing file name
                                                                $uniqueFileName = time() . "_" . uniqid() . "." . $fileType;  // Add timestamp and random ID to the filename
                                                                $targetFilePath = $targetDir . $uniqueFileName;  // Unique file path with the new name

                                                                if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetFilePath)) {
                                                                    $upload_success = true;
                                                                    $profile_image = $uniqueFileName;  // Update the profile image with the unique file name
                                                                } else {
                                                                    $acc_errors[] = "Failed to upload the profile picture.";
                                                                }
                                                            }
                                                    }

                                                    // If no validation errors, proceed to update user details
                                                    if (empty($acc_errors)) {
                                                      $isSuccess = settingEdit(
                                                          $edit_user_id,
                                                          $edited_first_name,
                                                          $edited_last_name,
                                                          $edited_phone_number,
                                                          $edited_address,
                                                          $edited_gender,
                                                          $upload_success ? $profile_image : null  // Pass the file name if uploaded
                                                      );

                                                      // Handle the result of the update
                                                      if ($isSuccess['success']) {
                                                          $acc_success = true;
                                                      } else {
                                                          $acc_errors = array_merge($acc_errors, $isSuccess['errors']);
                                                      }
                                                    }
                                            }



                                                $token = $_SESSION['token'];
                                                $settings_fetch = settingFetch($token);

                                                ?>

                                                <!-- Display error or success messages -->
                                                <?php if (is_array($acc_errors) && count($acc_errors) > 0): ?>
                                                    <?php foreach ($acc_errors as $error): ?>
                                                        <div class="status alert alert-danger"><?= $error ?></div>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                                <?php if ($acc_success): ?>
                                                    <div class="status alert alert-success" id="successMessage">Account details updated successfully</div>
                                                <?php endif; ?>
                                        <form method="post" enctype="multipart/form-data">

                                                <div class="input-radio">
                                                    <span class="custom-radio"><input type="radio" name="gender" value="male"
                                                    <?php echo (isset($settings_fetch['gender']) && $settings_fetch['gender'] == 'male') ? 'checked' : ''; ?>> Mr.</span>
                                                    <span class="custom-radio"><input type="radio" name="gender" value="female"
                                                    <?php echo (isset($settings_fetch['gender']) && $settings_fetch['gender'] == 'female') ? 'checked' : ''; ?>> Ms./Mrs.</span>
                                                </div> <br>

                                                <input type="hidden" name="edit_user_id" value ="<?php echo trim($settings_fetch['user_id']) ?>"><br>
                                                <label>First Name</label>
                                                <input type="text" name="edit_first_name" value ="<?php echo trim($settings_fetch['first_name']) ?>"><br>
                                                <label>Last Name</label>
                                                <input type="text" name="edit_last_name" value ="<?php echo trim($settings_fetch['last_name']) ?>"><br>
                                                <label>Phone Number</label>
                                                <input type="text" name="edit_phone_number" value ="<?php echo trim($settings_fetch['phone_number']) ?>"><br>
                                                <label for="profile_image">Upload Profile Picture</label>
                                                <input type="file" name="profile_image" id="profile_image" accept="image/*">
                                                <!-- <label>Email</label>
                                                <input type="text" name="email-name">
                                                < <label>Password</label>
                                                <input type="password" name="user-password">-->

                                                <!-- <label>Birthdate</label> -->
                                                <!-- <input type="text" placeholder="MM/DD/YYYY" value="" name="birthday"> -->
                                                <!-- <span class="example">  -->
                                                 <!--    (E.g.: 05/31/1970) -->
                                                <!-- </span> -->
                                                <br>
                                                <div class="save_button primary_btn default_button">
                                                    <button type="submit" name="customer_settings_set_btn">Save</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="tab-pane fade" id="privacy">
                                <h3>Change Password</h3>
                                <div class="login">
                                    <div class="login_form_container">
                                        <div class="account_login_form">



                                                <?php

                                                $errors = array();
                                                $success = false;
                                                include("privacy_functions.php");
                                                if(isset($_POST['password_set_btn'])){

                                                    $current_password = $_POST['current_password'];
                                                    $new_pass = $_POST['new_pass'];
                                                    $confirm_pass = $_POST['confirm_pass'];


                                                    $fetch_pass = fetchPassword($token);
                                                    //echo $fetch_pass;

                                                    // Password validation
                                                    if (empty($new_pass) || empty($confirm_pass) || empty($current_password)) {
                                                        $errors[] = "Password fields are required.";
                                                    } elseif (md5($current_password) !== $fetch_pass) {
                                                        $errors[] = "Incorrect Password.";
                                                    } elseif ($new_pass !== $confirm_pass) {
                                                        $errors[] = "New Password and Confirm do not match.";
                                                    } elseif (md5($new_pass) == $fetch_pass) {
                                                        $errors[] = "New password must be different from the current one.";
                                                    } elseif (strlen($new_pass) < 8) {
                                                        $errors[] = "Password must be at least 8 characters long.";
                                                    } else {
                                                        passwordEdit($token, $new_pass);
                                                        $success = true;
                                                        //$errors[] = "";
                                                    }


                                                }

                                                ?>

                                                <?php if(is_array($errors) && count($errors)>0):?>
                                                <?php foreach ($errors as $error):?>
                                                  <div class="status alert alert-danger" style=""><?=$error?></div>
                                                <?php endforeach;?>
                                              <?php endif;?>
                                              <?php if($success):?>
                                                <div class="status alert alert-success" style="" id="successMessage">Password changed successfully</div>

                                              <?php endif;?>
                                        <form method="post" enctype="multipart/form-data">




                                                <label>Current Password</label>
                                                <input type="password" name="current_password" ><br>
                                                <label>New Password</label>
                                                <input type="password" name="new_pass" ><br>
                                                <label>Confirm Password</label>
                                                <input type="password" name="confirm_pass" ><br>
                                                <!-- <label>Email</label>
                                                <input type="text" name="email-name">
                                                < <label>Password</label>
                                                <input type="password" name="user-password">-->

                                                <!-- <label>Birthdate</label> -->
                                                <!-- <input type="text" placeholder="MM/DD/YYYY" value="" name="birthday"> -->
                                                <!-- <span class="example">  -->
                                                 <!--    (E.g.: 05/31/1970) -->
                                                <!-- </span> -->
                                                <br>
                                                <div class="save_button primary_btn default_button">
                                                    <button type="submit" name="password_set_btn">Save Password</button>
                                                </div>
                                            </form>





                                        </div>
                                    </div>
                                </div>
                            </div>



                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- my account end   -->


    <!-- JS
============================================ -->


</body>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const activeTab = localStorage.getItem("activeTab") || "#dashboard";
    const activeTabLink = document.querySelector(`a[href="${activeTab}"]`);
    if (activeTabLink) activeTabLink.click();

    document.querySelectorAll(".dashboard_tab_button a").forEach(function(tabLink) {
        tabLink.addEventListener("click", function(e) {
            e.preventDefault();
            localStorage.setItem("activeTab", this.getAttribute("href"));
            // Activate the clicked tab
            document.querySelectorAll(".tab-pane").forEach(pane => {
                pane.classList.remove("show", "active");
            });
            const targetPane = document.querySelector(this.getAttribute("href"));
            if (targetPane) targetPane.classList.add("show", "active");
        });
    });
});

</script>


<!--
<script>
// Load the active tab from local storage
  document.addEventListener("DOMContentLoaded", function() {
      var activeTab = localStorage.getItem("activeTab") || "#dashboard";
      var activeTabLink = document.querySelector(`a[href="${activeTab}"]`);
      if (activeTabLink) {
          activeTabLink.click();
      }
  });

  // Handle tab navigation
  document.querySelectorAll(".dashboard_tab_button a").forEach(function(tabLink) {
      tabLink.addEventListener("click", function(e) {
          e.preventDefault(); // Prevent page reload

          // Remove active class from all tabs
          document.querySelectorAll(".dashboard_tab_button a").forEach(function(link) {
              link.classList.remove("active");
          });

          // Add active class to the clicked tab
          tabLink.classList.add("active");

          // Show the corresponding tab pane
          var target = tabLink.getAttribute("href");
          document.querySelectorAll(".tab-pane").forEach(function(pane) {
              pane.classList.remove("show", "active");
          });
          document.querySelector(target).classList.add("show", "active");

          // Save the active tab to local storage
          localStorage.setItem("activeTab", target);
      });
  });
  </script>
-->
</html>
