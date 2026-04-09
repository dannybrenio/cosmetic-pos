<?php
include("category_functions.php");
//session_start();
$sub_category_id = $_SESSION['sub_id'];
$main_id = $_SESSION['main_id'];
$item_name = $_SESSION['item_name'];


if(isset($_POST['post_category_sub_edit'])){
    $main_category_id = $_POST["main_category_id"];
    $category_sub_name = $_POST["sub_category_name"];
    //echo $sub_cat_id;die;

    editSubCategory($sub_category_id, $main_category_id, $category_sub_name);
    }

if(isset($_POST['returntoAdmin'])){
    header("Location: admin.php?page=category_sub");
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

    input[type="text"], select {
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
            <h2>EDIT SUB CATEGORY</h2>
            
            <?php if (isset($_SESSION['category_sub_edit_errors'])): ?>
              <?php foreach ($_SESSION['category_sub_edit_errors'] as $errors): ?>
                <div class="d-flex justify-content-center">
                  <div class="status alert alert-danger mt-3"><?=$errors; ?></div>
                </div>
              <?php endforeach; ?>
              <?php unset($_SESSION['category_sub_edit_errors']); ?>
            <?php endif; ?>
            
        <form action="" method="post" enctype="multipart/form-data" autocomplete="off">
            <label>Sub Category Name:</label>
            <input type="text" name="sub_category_name" value ="<?php echo $item_name;  ?>">
            <label>Main Category Name:</label><select name="main_category_id">

        <?php

                //include("functions\connection.php");
                $stmt = "SELECT main_category_id, category_name
                FROM categories_main";
                $result = $con->query($stmt);

                if($result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                echo '<option value="' .$row['main_category_id']. '"> ' .htmlspecialchars($row['category_name']). '</option>';
                    }
                } else {
                echo '<option value="">No Categories Found</option>';
                    }

            ?>

            </select>
            <div class="button-container">
            <input type="submit" class="button" name="post_category_sub_edit" value="Save">
            <input type="submit" class="button" name="returntoAdmin" value="Return" >
            </div>
        </form>
        </div>
    </div>
</body>
</html>

<!--



 $itemQuery = "SELECT products.*, products_image.product_image_name, products_price.stock_id,  products_price.product_price, products_price.product_stock
        FROM products
        LEFT JOIN products_image
        ON products.product_id = products_image.product_id
        LEFT JOIN products_price
        ON products.product_id = products_price.product_id
        WHERE products_price.product_stock > 0 && products.product_status != 0
        GROUP BY product_id


                -->
