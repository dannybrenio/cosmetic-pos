<?php

        function fetchPassword($user_id) {
            require('../../config/connection.php');

            // Use parameterized query to prevent SQL injection
            $fetchPasswordQuery = $con->prepare("SELECT password FROM users WHERE md5(user_id) = ?");
            $fetchPasswordQuery->bind_param("s", $user_id);
            // Set charset to ensure compatibility
    $con->set_charset("utf8mb4");
            $fetchPasswordQuery->execute();
            $result = $fetchPasswordQuery->get_result();

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                return $row['password']; // Return only the password
            } else {
                // Redirect if no matching user found
                header("Location: ../customer.php?form=home&page=home");
                die();
            }
        }


function passwordEdit($user_id, $edited_password){
    require('../../config/connection.php');
    $password = md5($edited_password);
    $settingEditQuery =$con->prepare("UPDATE users SET password = ? WHERE md5(user_id) = ?");
    $settingEditQuery->bind_param("ss", $password, $user_id);
    // Set charset to ensure compatibility
    $con->set_charset("utf8mb4");
        if($settingEditQuery->execute()){
            //echo "Password edited sucessfully.";
           // header("Location: customer.php?form=home&page=home");
           // die();
        }else{
            echo "Failed.";
            }
        }

?>
