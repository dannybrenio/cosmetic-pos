<?php
include("personalization_functions.php");



if(isset($_POST['customer_settings_set_btn'])){
$edit_user_id = $_POST['edit_user_id'];
$edited_first_name = $_POST['edit_first_name'];
$edited_last_name = $_POST['edit_last_name'];
$edited_phone_number = $_POST['edit_phone_number'];
$edited_address = $_POST['edit_address'];
//settingEdit($edit_user_id, $edited_first_name, $edited_last_name, $edited_phone_number, $edited_address);
}


$token = $_SESSION['token'];

$settings_fetch = settingFetch($token);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings</title>
</head>
<body>
        <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="edit_user_id" value ="<?php echo trim($settings_fetch['user_id']) ?>"><br>
        <label>First Name</label>
        <input type="text" name="edit_first_name" value ="<?php echo trim($settings_fetch['first_name']) ?>"><br>
        <label>Last Name</label>
        <input type="text" name="edit_last_name" value ="<?php echo trim($settings_fetch['last_name']) ?>"><br>
        <label>Phone Number</label>
        <input type="text" name="edit_phone_number" value ="<?php echo trim($settings_fetch['phone_number']) ?>"><br>
        <label>Address</label>
        <input type="text" name="edit_address" value ="<?php echo trim($settings_fetch['address']) ?>"><br>
        <label>Gender</label>
        <select id="gender"  name="gender">
            <option value="m">Male</option>
            <option value="f">Female</option>
            <option value="o">Others</option>
          </select><br>
        <button type="submit" name="customer_settings_set_btn">Change Info</button>
        <button type="submit" name="customer_settings_return_btn">Return</button>
        </form>
</body>
</html>