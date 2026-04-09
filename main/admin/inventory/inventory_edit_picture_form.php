<?php
//include("../../config/connection.php");

include('inventory_functions.php');

echo $edit_inventory_id = $_SESSION['edit_product_id'];
 //$edit_inventory_id = $_GET['product_id'];
//$edit_inventory_id = $_GET['product_id'];




if(isset($_POST['form_inv_edit_btn'])){
  //include("../../config/connection.php");
    $edit_item_id = $_POST['edit_item_id'];
    $edit_item_image = $_FILES['edit_item_image']['name'] ?? null;
    $edit_item_image_alt = $_FILES["edit_item_image_alt"]['name'] ?? null;
    $edit_item_image_color = $_FILES["edit_item_image_color"]['name'] ?? null;
    //$image = $_FILES['imageR']['name'];

    $targetDir = "../../../images/";
    $fileNameMain = basename($_FILES["edit_item_image"]["name"]);
    $fileNameAlt = basename($_FILES["edit_item_image_alt"]["name"]);
    $fileNameColor = basename($_FILES["edit_item_image_color"]["name"]);

    // Handle main image upload
    if (!empty($edit_item_image)) {
        $fileNameMain = basename($edit_item_image);
        $target_file_path_main = $targetDir . $fileNameMain;
        $fileType = pathinfo($target_file_path_main, PATHINFO_EXTENSION);

        if (in_array($fileType, ['jpg', 'png', 'jpeg'])) {
            if (move_uploaded_file($_FILES["edit_item_image"]["tmp_name"], $target_file_path_main)) {
                echo "Main image uploaded successfully.<br>";
                // Update the database with the new main image
                //updateImageInDatabase($edit_item_id, 'main_image', $fileNameMain);
            } else {
                echo "Failed to upload main image.<br>";
            }
        } else {
            echo "Invalid file type for main image.<br>";
        }
    }

    // Handle alt image upload
    if (!empty($edit_item_image_alt)) {
        $fileNameAlt = basename($edit_item_image_alt);
        $target_file_path_alt = $targetDir . $fileNameAlt;
        if (move_uploaded_file($_FILES["edit_item_image_alt"]["tmp_name"], $target_file_path_alt)) {
            echo "Alt image uploaded successfully.<br>";
            // Update the database with the new alt image
            //updateImageInDatabase($edit_item_id, 'alt_image', $fileNameAlt);
        } else {
            echo "Failed to upload alt image.<br>";
        }
    }

    // Handle color image upload
    if (!empty($edit_item_image_color)) {
        $fileNameColor = basename($edit_item_image_color);
        $target_file_path_color = $targetDir . $fileNameColor;
        if (move_uploaded_file($_FILES["edit_item_image_color"]["tmp_name"], $target_file_path_color)) {
            echo "Color image uploaded successfully.<br>";
            // Update the database with the new color image
            //updateImageInDatabase($edit_item_id, 'color_image', $fileNameColor);
        } else {
            echo "Failed to upload color image.<br>";
        }
    }



    editItemImage($edit_item_id, $edit_item_image, $edit_item_image_alt, $edit_item_image_color);

     }

if(isset($_POST['form_inv_return_btn'])){
   // header("Location: ../admin.php?page=inventory");
    header("Location: ../admin.php?page=inventory");
    die();
    }



?>

<style>
   .content-editprod {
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
        flex-direction: column;
        gap: 20px;
        margin: 20px auto;
        max-width: 600px;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .form-group {
        margin-bottom: 15px;
    }

    label {
        font-weight: bold;
        margin-bottom: 5px;
        display: block;
    }

    input.form-control {
        background-color: #f9f9fc;
        width: 100%;
        padding: 10px;
        border: 1px solid #ced4da;
        border-radius: 5px;
    }

    .btn-container {
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .btn-edit {
        background-color: #D52121;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
    }

    .btn-edit:hover {
        background-color: #b71b1b;
    }

    .btn-cancel {
        padding: 10px 20px;
        background: white;
        border: 1px solid black;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
    }

    .btn-cancel:hover {
        background: #f0f0f0;
    }
</style>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ITEMS</title>
</head>
<body class="bg-light">
<div class="content-editprod">
    <div class="form-header">Edit Product Images</div>
    <?php
    $fetcheddd = productFetchbyId($edit_inventory_id);
    ?>
    <form action="inventory/inventory_edit_picture_form.php" method="post" enctype="multipart/form-data">

        <input type="hidden" name="edit_item_id" value="<?php echo trim($fetcheddd['product_id']); ?>">

        <div class="form-container">

            <div class="form-group">
                <label>Item Name :<?php echo trim($fetcheddd['product_name']); ?></label>
            </div>

            <div class="form-group">
                <label for="edit_item_image">Main Image</label>
                <input type="file" id="edit_item_image" class="form-control" name="edit_item_image">
            </div>

            <div class="form-group">
                <label for="edit_item_image_alt">Image Alt</label>
                <input type="file" id="edit_item_image_alt" class="form-control" name="edit_item_image_alt">
            </div>

            <div class="form-group">
                <label for="edit_item_image_color">Shade Color</label>
                <input type="file" id="edit_item_image_color" class="form-control" name="edit_item_image_color">
            </div>

            <div class="btn-container">
                <button type="submit" class="btn-edit" name="form_inv_edit_btn">Save</button>
                <button type="submit" class="btn-cancel" name="form_inv_return_btn">Return</button>
            </div>
        </div>
    </form>
</div>
</body>
</html>
