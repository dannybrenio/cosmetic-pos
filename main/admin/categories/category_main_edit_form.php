<?php
include("category_functions.php");

$main_id = $_SESSION['main_id'];
$item_names = $_SESSION['item_name'];


if(isset($_POST['post_category_main'])){
    $category_main_name = $_POST["main_category_name"];
    //echo $item_names; die;
    editMainCategory($main_id, $category_main_name);
    }

if(isset($_POST['returnAdmin'])){
    header("Location: admin.php?page=category_main");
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
            <h2>EDIT ITEM</h2>
            
            <?php if (isset($_SESSION['category_main_edit_errors'])): ?>
              <?php foreach ($_SESSION['category_main_edit_errors'] as $errors): ?>
                <div class="d-flex justify-content-center">
                  <div class="status alert alert-danger mt-3"><?=$errors; ?></div>
                </div>
              <?php endforeach; ?>
              <?php unset($_SESSION['category_main_edit_errors']); ?>
            <?php endif; ?>
            
        <form action="" method="post" enctype="multipart/form-data" autocomplete="off">
            <label>Main Category Name:</label>
            <input type="text" name="main_category_name" value ="<?php echo $item_names;  ?>">
            <div class="button-container">
            <input type="submit" class="button" name="post_category_main" value="Save">
            <input type="submit" class="button" name="returnAdmin" value="Return" >
            </div>
        </form>
        </div>
    </div>
</body>
</html>
