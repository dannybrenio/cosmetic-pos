<?php
include("inventory_functions.php");


if(isset($_POST['add_item_btn'])){
    $sub_category = $_POST["add_sub_category"];
    $item_name = $_POST["add_item_name"];
    $unit = $_POST["add_item_unit"];
    $quantity = $_POST["add_item_quantity"];
    $stock = $_POST["add_item_stock"];
    $image = $_FILES['imageR']['name'];
    $imageAlt = $_FILES['imageRAlt']['name'];
    $imageColor = $_FILES['imageRColor']['name'];
    $price = $_POST["add_item_price"];
    $description = $_POST["add_item_description"];

    $targetDir = "../../../images/";
    $fileNameMain = basename($_FILES["imageR"]["name"]);
    $fileNameAlt = basename($_FILES["imageRAlt"]["name"]);
    $fileNameColor = basename($_FILES["imageRColor"]["name"]);

    $target_file_path_main = $targetDir . $fileNameMain;
    $target_file_path_alt = $targetDir . $fileNameAlt;
    $target_file_path_color = $targetDir . $fileNameColor;

    $fileType = pathinfo($target_file_path_main, PATHINFO_EXTENSION);

    $allowedTypes = array('jpg', 'png', 'jpeg');
    if (in_array($fileType, $allowedTypes)) {

    $upload_checker = 1;
        if (file_exists($target_file_path_main)) {
            echo "Sorry, file already exists.<br>";
            $upload_checker = 0;
            die();
        }

        $maxFileSize = 5 * 1024 * 1024; // 3MB in bytes
        $fileSize = $_FILES['imageR']['size'];

        if($fileSize > $maxFileSize){
            echo "Sorry, file is too large<br>";
            $upload_checker = 0;
            die();
        }

        // Upload file to server
        if ($upload_checker == 1) {
            addItem($sub_category, $item_name, $unit, $quantity, $stock, $image, $description, $price, $target_file_path_main, $target_file_path_alt, $target_file_path_color, $imageAlt, $imageColor);
        } else {
            echo "Sorry, there was an error uploading your file.";
            die();
        }
    } else {
        echo "Only JPG, JPEG, PNG";
        die();
    }
}



if(isset($_POST['add_return_btn'])){
    header("Location: ../admin.php?page=inventory");
    die();
  }

?>

<style>
  .content-addprod {
      font-family: 'Work Sans', sans-serif;
      background-color: #f8f9fa;
      padding: 20px;
    }

    .form-header {
      font-size: 30px;
      margin-bottom: 20px;
      color: #D52121;
    }

    .form-container {
      display: flex;
      justify-content: space-between;
      gap: 20px;
      margin: 20px auto;
      margin-top: 50px;
      font-size: 16px;
      flex-wrap: nowrap;
    }

    .form-box {
      flex: 1;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      max-width: 58%;
    }


    input.form-control,
    textarea.form-control,
    select.form-select {
      background-color: #f9f9fc;
    }

    .btn-container {
      display: flex;
      justify-content: flex-start;
      gap: 10px;
      margin-left: 20px;
    }



    .btn-add {
      background-color: #D52121;
      color: white;
      width: 105px;
      height: 40px;
      padding: 10px;
      border: none;
      justify-content: center;
      border-radius: 8px;
      font-size: 16px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .btn-add:hover {
      background-color: #b71b1b;
    }

    .btn-cancel {
      width: 105px;
      height: 40px;
      padding: 10px;
      background: white;
      border: 1px solid black;
      border-radius: 8px;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 8px;
      font-size: 15px;
      color: #333333;
      font-weight: 500;
      text-decoration: none;
    }

    .btn-cancel:hover {
      background: #f0f0f0;
    }

    @media (max-width: 768px) {
      .form-container {
        flex-direction: column;
      }
    }
</style>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="bg-light">
<div class="content-addprod">
    <div class="form-header">Add Product</div>

    <!-- Form tag wrapping the form elements -->
     <form action="inventory/inventory_add_form.php" method="post" enctype="multipart/form-data" autocomplete="off">
      <div class="form-container">

        <div class="form-box">
          <h5>General Information</h5>
          <div class="form-group mb-3">
            <label>Category:</label>  <select id="category" class="form-select" name="add_sub_category">

        <?php

        include("../../config/connection.php");
        $stmt = "SELECT sub_category_id, category_name FROM categories_sub";
        $result = $con->query($stmt);

        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
        echo '<option value="' .$row['sub_category_id']. '">' .htmlspecialchars($row['category_name']). '</option>';
             }
        } else {
        echo '<option value="">No Categories Found</option>';
            }


        ?>
        </div>
         <div class="form-group mb-3">
            <label for="itemName">Item Name</label>
            <input type="text" id="itemName" class="form-control" name="add_item_name" placeholder="Enter item name">
          </div>
          <div class="form-group mb-3">
            <label for="description">Description</label>
            <textarea id="description" class="form-control" name="add_item_description" rows="3" placeholder="Enter description"></textarea>
          </div>
          <div class="form-group">
            <label for="photo">Image</label>
            <input type="file" id="photo" class="form-control" name="imageR">
             <label for="photo">Image Alt</label>
            <input type="file" id="photo" class="form-control" name="imageRAlt">
          </div>
        </div>

        <div class="form-box">

        <h5>Inventory</h5>
        <div class="form-group mb-3">
          <label for="unit">Unit</label>
          <select id="unit" class="form-select" name="add_item_unit">
            <option value="ml">Milliliter</option>
            <option value="g">Grams</option>
            <option value="kg">Kilograms</option>
            <option value="l">Liters</option>
          </select>
        </div>


        <div class="form-group mb-3">
          <label for="quantity">Volume</label>
          <input type="number" id="quantity" class="form-control" name="add_item_quantity" placeholder="Enter volume">
        </div>
        <div class="form-group mb-3">
          <label for="stock">Stock</label>
          <input type="number" id="stock" class="form-control" name="add_item_stock" placeholder="Enter stock level">
        </div>
        <div class="form-group mb-3">
          <label for="price">Price</label>
          <input type="number" id="price" class="form-control" name="add_item_price" placeholder="Enter price">
        </div>
        <div class="form-group">
          <label for="photo">Image Shades/Colors</label>
          <input type="file" id="photo" name="imageRColor" class="form-control">
        </div>
      </div>
        </div>
      </div>

      <div class="btn-container">
        <button type="submit" class="btn btn-add" name="add_item_btn">
          <i class="fas fa-check"></i> Add
        </button name="add_returndad_btn">
        <a href="../admin/admin.php?page=inventory" class="btn-cancel">
          <i class="fas fa-times"></i> Cancel
        </a>
      </div>
    </form>
  </div>
</body>
</html>
