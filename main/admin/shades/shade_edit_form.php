<?php
//session_start();
include('shade_functions.php');
$edit_shade_id = $_SESSION['edit_shade_id'];
$edit_shade_name = $_SESSION['edit_shade_name'];


if (isset($_POST['form_edit_btn'])) {
    // // Check if required POST variables exist and are not empty
    // if (!empty($_POST['edit_shade_id']) && !empty($_POST['edit_shade_name'])) {
    //    // Sanitize input
    //    $shadeid = filter_var($_POST['edit_shade_id'], FILTER_SANITIZE_NUMBER_INT); // Assuming it's an integer ID
    //    $shadename = filter_var($_POST['edit_shade_name'], FILTER_SANITIZE_STRING);
    //
    //    // Additional validation (optional)
    //    if ($shadeid > 0 && !empty($shadename)) { // Ensure $shadeid is a positive integer
    //       shadeEdit($shadeid, $shadename); // Call the function with sanitized values
    //        exit;
    //    } else {
    //        echo "Invalid input.";
    //    }
    // } else {
    //    echo "All fields are required.";
    // }
    
    $shadeid = $_POST['edit_shade_id'];
    $shadename = $_POST['edit_shade_name'];
    shadeEdit($shadeid, $shadename); // Call the function with sanitized values
    
}


if(isset($_POST['form_edit_return'])){
    header("Location: admin.php?page=shade");
    die();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: 'Sans-serif', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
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
            position: relative;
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

        input[type="text"] {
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
            margin-top: 20px;
            
        }

        .button {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            background-color: #D52121;
            color: white;
            font-size: 16px;
            cursor: pointer;
            text-align: center;
            width: 45%;
        }

        .button:hover {
            background-color: #a31616;
        }
    </style>
</head>
<body>
    <div id="modal-overlay">
      <div id="modal">
        <h2>Edit Shade</h2>
        
        <?php if (isset($_SESSION['shade_edit_errors'])): ?>
          <?php foreach ($_SESSION['shade_edit_errors'] as $errors): ?>
            <div class="d-flex justify-content-center">
              <div class="status alert alert-danger mt-3"><?=$errors; ?></div>
            </div>
          <?php endforeach; ?>
          <?php unset($_SESSION['shade_edit_errors']); ?>
        <?php endif; ?>
        
     <form action="" method ="post">


        <input type="hidden" name="edit_shade_id" value ="<?php echo $edit_shade_id; ?> ">

        <label>Shade Name:</label>
        <input type="text" name="edit_shade_name" value ="<?php echo $edit_shade_name;  ?>">

        <div class="button-container">
        <button type="submit" class="button" name="form_edit_btn">Edit</button>
        <button type="submit" class="button" name="form_edit_return">Return</button>
        </div>
    </form>
</body>
</html>
