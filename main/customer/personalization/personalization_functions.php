<?php


function settingFetch($token){
    require('../../config/connection.php');
        $fetchSetting = "SELECT * FROM accounts_customer WHERE md5(user_id) = '$token'";
        $result = $con->query($fetchSetting);
        if($result->num_rows > 0){
            while($rows = $result->fetch_assoc()){
                $fetched_setting_id = $rows['customer_setting_id'];
                $fetched_user_id = $rows['user_id'];
                $fetched_first_name = $rows['first_name'];
                $fetched_last_name = $rows['last_name'];
                $fetched_phone_number = $rows['phone_number'];
                $fetched_address = $rows['address'];
                $fetched_gender = $rows['gender'];
            }
        return [
        'customer_setting_id' => $fetched_setting_id,
        'user_id' => $fetched_user_id,
        'first_name' => $fetched_first_name,
        'last_name' => $fetched_last_name,
        'phone_number' => $fetched_phone_number,
        'address' => $fetched_address,
        'gender' => $fetched_gender,
        ];
        }else{
            header("Location: ../customer.php?form=home&page=home");
            die();
            }
        }

/*
function settingEdit($edit_user_id, $edited_first_name, $edited_last_name, $edited_phone_number, $edited_address, $edited_gender, $profile_image = null){
    require('../../config/connection.php');
    $settingEditQuery =$con->prepare("UPDATE accounts_customer SET first_name = ?, last_name = ?, phone_number = ?,  address = ?, gender = ? WHERE user_id = ?");
    $settingEditQuery->bind_param("ssissi", $edited_first_name, $edited_last_name, $edited_phone_number,  $edited_address, $edited_gender, $edit_user_id);
        if($settingEditQuery->execute()){
            //echo "Values edited sucessfully.";
           // header("Location: customer.php?form=home&page=home");
           // die();
           return true;
        }else{
            //echo "Failed.";
            return false;
            }
        }
*/

function settingEdit($edit_user_id, $edited_first_name, $edited_last_name, $edited_phone_number, $edited_address, $edited_gender, $profile_image = null) {
    require('../../config/connection.php');

    // Start transaction
    $con->begin_transaction();
    $errors = []; // Initialize errors array

    try {
        // Update base user details
        $settingEditQuery = $con->prepare("
            UPDATE accounts_customer
            SET first_name = ?, last_name = ?, phone_number = ?, address = ?, gender = ?
            WHERE user_id = ?
        ");
        $settingEditQuery->bind_param("ssissi", $edited_first_name, $edited_last_name, $edited_phone_number, $edited_address, $edited_gender, $edit_user_id);

        if (!$settingEditQuery->execute()) {
            $errors[] = "Failed to update user details.";
            throw new Exception(end($errors));
        }

        // Handle profile image upload if provided (file name already passed from the UI)
        if ($profile_image) {
            // Update the profile image name in the database
            $updateImageQuery = $con->prepare("
                UPDATE accounts_customer
                SET profile_image_name = ?
                WHERE user_id = ?
            ");
            $updateImageQuery->bind_param("si", $profile_image, $edit_user_id);

            if (!$updateImageQuery->execute()) {
                $errors[] = "Failed to update profile image in the database.";
                throw new Exception(end($errors));
            }
        }

        // Commit transaction if everything is successful
        $con->commit();
        return ['success' => true, 'errors' => $errors];

    } catch (Exception $e) {
        // Rollback transaction on error
        $con->rollback();
        $errors[] = "Error: " . $e->getMessage();
        error_log(end($errors)); // Log the error for debugging
        return ['success' => false, 'errors' => $errors];
    }
}





?>


