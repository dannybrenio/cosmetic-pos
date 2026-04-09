<?php 

function accountEdit($edited_user_id, $edited_access, $edited_username, $edited_password, $edited_email){
    require('../../../config/connection.php');
        if (empty($edited_password)) {
            $passwordQuery = "";
        } else {
            $passwordEnc = md5($edited_password);
            $passwordQuery = ", password = '$passwordEnc'";
        }
    
        if (empty($edited_access)) {
            $accessQuery = "";
        } else {
            $accessQuery = ", access = '$edited_access'";
        }
        
        $accEditQuery = $con->prepare("UPDATE users SET user_name = ? $accessQuery $passwordQuery, email = ? WHERE user_id = ?");
        $accEditQuery->bind_param("ssi", $edited_username,  $edited_email, $edited_user_id);
            if($accEditQuery->execute()){
                echo "Values edited successfully";
                header("Location: ../admin.php?page=accounts");
            }else{
                echo "Failed.";
                }
    }
?>

