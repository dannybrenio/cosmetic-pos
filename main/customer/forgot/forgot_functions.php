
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
      $mail->Body = "Your verification code is: $verification_code";
      $mail->AltBody = "Your verification code is: $verification_code";

      // Send email
      $mail->send();
      return true;
  } catch (Exception $e) {
      error_log('PHPMailer Error: ' . $mail->ErrorInfo); // Log the error for debugging
      return false;
  }
}

function sendMessage($to, $message,$subject) {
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
      $mail->Subject = "$subject";
      $mail->Body = "$message";
      $mail->AltBody = "$message";

      // Send email
      $mail->send();
      return true;
  } catch (Exception $e) {
      error_log('PHPMailer Error: ' . $mail->ErrorInfo); // Log the error for debugging
      return false;
  }
}
?>


<?php
function checkUsername($email)
{
    $error = array();
    require('../../config/connection.php');

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error[] = "Please enter a valid email";
        return $error;
    }

    // Check if the email exists in the database
    $stmt1 = $con->prepare("SELECT * FROM users WHERE email = ?");
    $stmt1->bind_param("s", $email);
    $stmt1->execute();
    $result1 = $stmt1->get_result();

    if ($result1->num_rows > 0) {
        // Email exists, generate a verification code
        $forgotcode = rand(100000, 999999);

        // Use UPDATE instead of INSERT
        $stmt2 = $con->prepare("UPDATE users SET forgotcode = ? WHERE email = ?");
        $stmt2->bind_param("ss", $forgotcode, $email);

        try {
            $stmt2->execute();

            // Send the verification email
            if (sendVerificationEmail($email, $forgotcode)) {
                return true; // Success

            } else {
                $error[] = "Failed to send email. Please try again later.";
                return $error;
            }
        } catch (mysqli_sql_exception $e) {
            $error[] = "An error occurred while updating the code: " . $e->getMessage();
            return $error;
        }
    } else {
        $error[] = "No email found";
        return $error;
    }

    return $error;
}



?>
