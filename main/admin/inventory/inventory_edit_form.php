<?php
//include("../../config/connection.php");

include('inventory_functions.php');

echo $edit_inventory_id = $_SESSION['edit_product_id'];
 //$edit_inventory_id = $_GET['product_id'];
//$edit_inventory_id = $_GET['product_id'];




if(isset($_POST['form_inv_edit_btn'])){
  //include("../../config/connection.php");
    $edit_item_id = $_POST['edit_item_id'];
    $edit_category = $_POST['edit_category'];
    $edited_item_name = $_POST["edit_item_name"];
    $edited_item_unit = $_POST["edit_item_unit"];
    $edited_item_quantity = $_POST["edit_item_quantity"];
    $edited_item_description = $_POST["edit_item_description"];

    editItem($edit_item_id, $edit_category, $edited_item_name, $edited_item_unit , $edited_item_quantity, $edited_item_description);

     }

if(isset($_POST['form_inv_return_btn'])){
   // header("Location: ../admin.php?page=inventory");
    header("Location: ../admin.php?page=inventory");
    die();
    }

    if(isset($_POST['form_inv_edit_shades'])){
        // header("Location: ../admin.php?page=shade_product");
         header("Location: ../admin.php?page=shade_product");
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

    input.form-control,
    select.form-select {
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
    <div class="form-header">Edit Product</div>
    
    <?php if (isset($_SESSION['edit_inv_errors'])): ?>
      <?php foreach ($_SESSION['edit_inv_errors'] as $errors): ?>
        <div class="d-flex justify-content-center">
          <div class="status alert alert-danger mt-3"><?=$errors; ?></div>
        </div>
      <?php endforeach; ?>
      <?php unset($_SESSION['edit_inv_errors']); ?>
    <?php endif; ?>
    
    <?php
    $fetchedd = productFetch($edit_inventory_id);
    ?>
    <form action="inventory/inventory_edit_form.php" method="post">

        <input type="hidden" name="edit_item_id" value="<?php echo trim($fetchedd['product_id']); ?>">

        <div class="form-container">
            <div class="form-group">
            <label>Category</label>
            <select class="form-select" name="edit_category">
                <?php
                //include("../../config/connection.php");
                $stmt = "SELECT sub_category_id, category_name FROM categories_sub";
                $result = $con->query($stmt);

                if($result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                        echo '<option value="' .$row['sub_category_id']. '" ' . ($row['sub_category_id'] == $fetchedd['sub_category'] ? 'selected' : '') . '>'
                             . htmlspecialchars($row['category_name']) .
                             '</option>';
                    }
                } else {
                    echo '<option value="">No Categories Found</option>';
                }
                ?>
            </select>

            </div>

            <div class="form-group">
                <label for="edit_item_name">Item Name</label>
                <input type="text" id="edit_item_name" class="form-control" name="edit_item_name" value="<?php echo trim($fetchedd['product_name']); ?>">
            </div>

            <div class="form-group">
                <label for="edit_item_unit">Unit</label>
                <select id="edit_item_unit" class="form-select" name="edit_item_unit">
                    <option value="ml" <?php echo $fetchedd['product_unit'] === 'ml' ? 'selected' : ''; ?>>Milliliter</option>
                    <option value="g" <?php echo $fetchedd['product_unit'] === 'g' ? 'selected' : ''; ?>>Grams</option>
                    <option value="kg" <?php echo $fetchedd['product_unit'] === 'kg' ? 'selected' : ''; ?>>Kilograms</option>
                    <option value="l" <?php echo $fetchedd['product_unit'] === 'l' ? 'selected' : ''; ?>>Liters</option>
                </select>
            </div>

            <div class="form-group">
                <label for="edit_item_quantity">Volume</label>
                <input type="number" id="edit_item_quantity" class="form-control" name="edit_item_quantity" value="<?php echo trim($fetchedd['product_quantity']); ?>">
            </div>

            <div class="form-group">
                <label for="edit_item_description">Description</label>
                <textarea id="edit_item_description" class="form-control" name="edit_item_description" rows="3"><?php echo trim($fetchedd['product_description']); ?></textarea>
            </div>

            <div class="btn-container">
                <button type="submit" class="btn-edit" name="form_inv_edit_btn">Save</button>
                <button type="submit" class="btn-edit" name="form_inv_edit_shades">Create Shades</button>
                <button type="submit" class="btn-cancel" name="form_inv_return_btn">Return</button>
            </div>
        </div>
    </form>
</div>
</body>
</html>
