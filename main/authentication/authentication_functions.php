<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer
require_once "../customer/contact/PHPMailer-master/src/Exception.php";
require_once "../customer/contact//PHPMailer-master/src/PHPMailer.php";
require_once "../customer/contact/PHPMailer-master/src/SMTP.php";
//PHP MAILER
define('SMTP_HOST', 'smtp.hostinger.com');
define('SMTP_USER', 'mjbeautyadmin@cs-devops.com');
define('SMTP_PASS', 'Admin@mjbeauty1');
define('SMTP_PORT', 587);
function sendVerificationEmail($to, $verification_code) {
  $mail = new PHPMailer(true);
  try {
      // SMTP settings
      $mail->isSMTP();
      $mail->Host = SMTP_HOST;
      $mail->SMTPAuth = true;
      $mail->Username = SMTP_USER;
      $mail->Password = SMTP_PASS;
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
      $mail->Port = SMTP_PORT;

      // Email content
      $mail->setFrom(SMTP_USER, 'MJ BEAUTY');
      $mail->addAddress($to);
      $mail->isHTML(true);
      $mail->Subject = 'Email Verification';
      // HTML Body with Red & White Styling
      $mail->Body = "
                      <html>
                          <head>
                              <style>
                                  body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f2f2f2; }
                                  .email-container { background-color: #ffffff; margin: 20px auto; padding: 20px; border: 1px solid #ddd; width: 90%; max-width: 600px; border-radius: 8px; }
                                  .header { background-color: #b71c1c; color: #ffffff; text-align: center; padding: 10px 0; font-size: 24px; font-weight: bold; }
                                  .content { color: #333333; font-size: 16px; line-height: 1.5; margin: 20px 0; text-align: center; }
                                  .verification-code { display: inline-block; background-color: #b71c1c; color: #ffffff; font-size: 20px; font-weight: bold; padding: 10px 20px; border-radius: 5px; margin: 10px 0; }
                                  .footer { text-align: center; font-size: 12px; color: #888888; margin-top: 20px; }
                              </style>
                          </head>
                          <body>
                              <div class='email-container'>
                                  <div class='header'>MJ BEAUTY</div>
                                  <div class='content'>
                                      <p>Your verification code is:</p>
                                      <div class='verification-code'>$verification_code</div>
                                      <p>Please enter this code to verify your email address.</p>
                                  </div>
                                  <div class='footer'>
                                      <p>&copy; " . date('Y') . " MJ BEAUTY. All rights reserved.</p>
                                  </div>
                              </div>
                          </body>
                      </html>
                  ";

        // Plain-text fallback
        $mail->AltBody = "Thank you for choosing MJ BEAUTY. Your verification code is: $verification_code.";

      // Send email
      $mail->send();
      return true;
  } catch (Exception $e) {
      error_log('PHPMailer Error: ' . $mail->ErrorInfo); // Log the error for debugging
      return false;
  }
}

$error = "";
function login($username, $password){
    session_start();
    $error = [];

    require('../../config/connection.php');

    // Input Validation
    if (empty($username)) {
        $error[] = "Username is required.";
    } elseif (!preg_match("/^[a-zA-Z0-9._-]{3,20}$/", $username)) {
        $error[] = "Invalid username format.";
    }

    if (empty($password)) {
        $error[] = "Password is required.";
    }

    if (!empty($error)) {
        $_SESSION['login_errors'] = $error;
        header("Location: ../customer/customer.php?form=login&page=login");
        exit();
    }


    $passCon = md5($password);

    $stmt = $con->prepare("SELECT user_id, password FROM users WHERE user_name = ? AND password = ?");
    $stmt->bind_param("ss", $username, $passCon);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
      $user = $result->fetch_assoc();
      $_SESSION['token'] = md5($user['user_id']);
      $_SESSION['loggedin'] = true;

      // Redirect based on user access
        switch ($user['access']) {
            case 'customer':
                header("Location: ../customer/customer.php?form=home&page=home");
                exit();
            case 'staff':
                header("Location: ../staff/staff.php");
                exit();
            case 'admin':
                header("Location: ../admin/admin.php");
                exit();
            default:
                $_SESSION['login_errors'] = ["Access type unknown."];
                header("Location: ../customer/customer.php?form=login&page=login");
                exit();
          }
    }else{
      // Invalid credentials
        $error[] = "Invalid username or password.";
        $_SESSION['login_errors'] = $error;
        header("Location: ../customer/customer.php?form=login&page=login");
        exit();
    }

}

/*
    $accessQuery = "SELECT user_id, access FROM users WHERE user_name = '$username' AND password = '$passCon'";
    $access = mysqli_query($con, $accessQuery);

    $accessGet = mysqli_fetch_row($access);
    $encryptedToken = md5($accessGet[0]);

    $_SESSION['token'] = $encryptedToken;
    $_SESSION['loggedin'] = true;
    if(mysqli_num_rows($result) > 0){
      if($accessGet){
        switch($accessGet[1]){
          case 'customer':
            header("Location: ../customer/customer.php?form=home&page=home");
            break;
          case 'staff':
            header("Location: ../staff/staff.php");
            break;
          case 'admin':
            header("Location: ../admin/admin.php");
            break;
          default:
            header("Location: ../customer.php?form=login&page=login");
            die();
          break;
          }
       }
    }else{
      // Invalid credentials
        $error[] = "Invalid username or password.";
        }


        // Redirect back with errors
        if (!empty($error)) {
            $_SESSION['login_errors'] = $error;
            header("Location: ../customer/customer.php?form=login&page=login");
            exit();
        }
*/




function register($username, $password, $email) {
    $errors = []; // Array to hold validation errors
    require('../../config/connection.php');

    // Input Validation
    if (empty($email) || !preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email)) {
        $errors[] = "Please enter a valid email.";
    }

    if (empty($username) || !preg_match("/^[a-zA-Z0-9._-]{3,20}$/", $username)) {
        $errors[] = "Please enter a valid username.";
    }

    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    }

    // If there are validation errors, return them
    if (!empty($errors)) {
        return $errors;
    }

    // Hash the password
    $passCon = md5($password); // Consider using `password_hash()` for better security

    // Check if email already exists
    $stmt = $con->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $errors[] = "That email is already in use.";
        return $errors;
    }

    // Check if username already exists
    $stmt = $con->prepare("SELECT * FROM users WHERE user_name = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $errors[] = "That username is already taken.";
        return $errors;
    }

    // Insert new user
    $account_id = mt_rand(100000, 999999);
    $access = 'customer';

    // Use prepared statement for insert
    $stmt = $con->prepare("INSERT INTO users (access, account_id, user_name, password, email, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sisss", $access, $account_id, $username, $passCon, $email);

    try {
        $stmt->execute();
        $last_id = $con->insert_id;

        // Insert into accounts_customer
        $stmt1 = $con->prepare("INSERT INTO accounts_customer (user_id) VALUES (?)");
        $stmt1->bind_param("i", $last_id);
        $stmt1->execute();

        return true;
    } catch (mysqli_sql_exception $e) {
        $errors[] = "Failed to register: " . $e->getMessage();
    }

    return $errors;
}
?>
