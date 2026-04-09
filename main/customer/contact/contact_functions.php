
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
      // HTML Email Body with Red & White Theme
       $mail->Body = "
                       <html>
                           <head>
                               <style>
                                   body { font-family: Arial, sans-serif; color: #fff; background-color: #f2f2f2; margin: 0; padding: 0; }
                                   .email-container { background-color: #ffffff; margin: 20px auto; padding: 20px; border: 1px solid #ddd; width: 90%; max-width: 600px; border-radius: 8px; }
                                   .header { background-color: #b71c1c; color: #ffffff; text-align: center; padding: 10px 0; font-size: 24px; font-weight: bold; }
                                   .content { color: #333333; font-size: 16px; line-height: 1.5; margin: 20px 0; }
                                   .message { color: #b71c1c; font-size: 16px; font-weight: bold; }
                                   .footer { text-align: center; font-size: 12px; color: #888888; margin-top: 20px; }
                               </style>
                           </head>
                           <body>
                               <div class='email-container'>
                                   <div class='header'>MJ BEAUTY</div>
                                   <div class='content'>
                                       <p>Thank you for contacting <strong>MJ BEAUTY</strong>. We have received your message and will respond as soon as possible.</p>
                                       <p class='message'><strong>Your Message:</strong></p>
                                       <p class='message'>$message</p>
                                       <p>We appreciate your inquiry!</p>
                                   </div>
                                   <div class='footer'>
                                       <p>&copy; " . date('Y') . " MJ BEAUTY. All rights reserved.</p>
                                   </div>
                               </div>
                           </body>
                       </html>
                   ";

      $mail->AltBody = "Thank you for contacting MJ BEAUTY. We have received your message: $message.";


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
    $error = "";
    function insertContact($name, $email, $subject, $sub, $message)
    	{
    		$error = array();
    		require('../../config/connection.php');
    		$name 	= ucwords($_POST['name']);
    		$email 	= $_POST['email'];
    		$sub = $_POST['subject'];
    		$message = $_POST['message'];
    		//$datenow  = date("Y-m-d H:i:s");

    		if(!preg_match("/^[a-zA-Z ]+$/", trim($name)))
    		{
    			$error[] .= "Only letters and spaces allowed in name";
    		}

    		if(!preg_match("/^[a-zA-Z ]+$/", trim($subject)))
    		{
    			$error[] .= "Only letters and spaces allowed in subject";
    		}

    		if(!filter_var($email,FILTER_VALIDATE_EMAIL))
    		{
    			$error[] .= "Please enter a valid email";
    		}

    		if(empty($message))
    		{
    			$error[] .= "Please enter a valid message";
    		}

        // Check if the email exists in the database
        $emailCheckQuery = "SELECT * FROM users WHERE email = ?";
        $stmt = $con->prepare($emailCheckQuery);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            $error[] = "This email does not exist in our records. Please register first.";
        }

      		if(count($error) == 0){
            /*
            $query = "INSERT INTO contact_us (name,email,subject,message,datenow) VALUES ('$name', '$email', '$sub', '$message', NOW())";
                try{mysqli_query($con, $query);
            */
                    // Send verification email

                      //$verification_code = rand(100000,999999);
                      if (sendMessage($email, $message, $sub)) {
                          return true;
                      } else {
                          $error[] .= "Failed to send email. Please try again later.";

                      }
            /*
                    //return true;
                }catch(mysqli_sql_exception){
                    echo "Registration Failed.";
                    die();
                }
              */


      		}

    		return $error;

    	}
?>
