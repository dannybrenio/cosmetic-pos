<?php

include('account_functions.php');

 $user_id = $_POST['tbl_user_id'];
 $access = $_POST['tbl_access'];
 $username = $_POST['tbl_username'];
 $email = $_POST['tbl_email'];


if(isset($_POST['form_edit_btn'])){
$edited_user_id = $_POST['edit_user_id'];
$edited_access = $_POST['edit_access'];
$edited_username = $_POST['edit_username'];
$edited_password = $_POST['edit_password'];
$edited_email = $_POST['edit_email'];
accountEdit($edited_user_id, $edited_access, $edited_username, $edited_password, $edited_email);
}

if(isset($_POST['form_edit_return'])){
    header("Location: ../admin.php?page=accounts");
    die();
} 

?>

<style>

body {
        font-family: 'Sans-serif', sans-serif;
    }

    #modal-overlay {
        display: flex;
        justify-content: center;
        align-items: center;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 999;
    }

    #modal {
        background-color: white;
        padding: 20px;
        border-radius: 8px;
        width: 400px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    }

    h2 {
        margin-bottom: 20px;
        font-size: 24px;
        text-align: center;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        text-align: center;
    }

    input.form-control, select {
        display: block;
        width: 80%;
        margin: 0 auto 20px auto;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    .button-container {
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .button {
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        background-color: #D52121;
        color: white;
        font-size: 16px;
        cursor: pointer;
    }

    .button:hover {
        background-color: #a31616;
    }
</style>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div id="modal-overlay">
        <div id="modal">
    <form action ="accounts\account_edit_form.php" method ="post">
        <label>Access: <?php echo $access; ?></label>
        <select id="access" name="edit_access"><br>
            <option value="">Change Access</option>
            <option value="customer">Customer</option>
            <option value="staff">Staff</option>
            <option value="admin">Admin</option>
            <option value="deactivated">Deactivate</option>
        </select>
        <input type="hidden" name="edit_user_id" value ="<?php echo $user_id; ?> ">

        <label>Username:</label>
        <input type="text" class="form-control" name="edit_username" value ="<?php echo $username;  ?>">  

        <label>Password:</label>
        <input type="password" class="form-control" name="edit_password">

        <label>Email:</label>
        <input type="email" class="form-control" name="edit_email" value ="<?php echo $email; ?>">

        <div class="button-container">
        <button type="submit" class="button" name="form_edit_btn">Edit</button>
        <button type="submit" class="button" name="form_edit_return">Return</button>
        </div>
    </form> 
    </div>
    </div>
</body>
</html>