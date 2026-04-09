<?php
$error = "";
    function addItem($sub_category, $item_name, $unit, $quantity, $stock, $image, $description, $price, $target_file_path_main, $target_file_path_alt, $target_file_path_color,  $imageAlt, $imageColor){
        require('../../../config/connection.php');

        if(empty($item_name)&&empty($unit)&&empty($quantity)&&empty($stock)&&empty($image)&&empty($description)&&empty($price)){
                echo "<br> Fields should not be empty";
                header("Location: ../admin.php?page=add");
                die();
            }else{


            $ckquery = "SELECT product_name FROM products WHERE product_name = '$item_name'";
            $ckstmt = $con->query($ckquery);
            if($ckstmt->num_rows > 0){
                header("Location: ../admin.php?page=inventory");

                die();
            }else{

            $stmt = $con->prepare("INSERT INTO products (sub_category, product_name, product_unit, product_quantity, product_description, product_status, created_at) VALUES ( ?, ?, ?, ?, ?, 1, NOW())");
            $stmt->bind_param("sssss", $sub_category, $item_name, $unit, $quantity, $description);
            if($stmt->execute()){

                $last_id = $con->insert_id;


                //optimization 3 pics dry method
                move_uploaded_file($_FILES["imageR"]["tmp_name"], $target_file_path_main);
                move_uploaded_file($_FILES["imageRAlt"]["tmp_name"], $target_file_path_alt);
                move_uploaded_file($_FILES["imageRColor"]["tmp_name"], $target_file_path_color);

                $stmt1 = $con->prepare("INSERT INTO products_image(product_id, product_image_name, product_image_name_alt, product_image_name_color) VALUES (?, ?, ?, ?)");
                $stmt1->bind_param("isss", $last_id, $image, $imageAlt, $imageColor);

                $stmt2 = $con->prepare("INSERT INTO products_price(product_id, product_price, product_stock, price_status, created_at) VALUES (?, ?, ?, 1, NOW())");
                $stmt2->bind_param("iii", $last_id, $price, $stock);
                if ($stmt1->execute() && $stmt2->execute()){
                    header("Location: ../admin.php?page=inventory");
                    die();
               }else{
                    header("Location: ../admin.php?page=inventory");
                    die();
                   }
            }else{
                die();
                    }
                }
            }
        }



function editItem($idEdit, $idCategory, $item_name, $unit, $quantity, $description){
    require('../../../config/connection.php');
    
    session_start();
    $error = [];

    // Input Validation
    if (empty($item_name)) {
        $error[] = "Item name is required.";
    } elseif (empty($description)) {
        $error[] = "Description is required.";
    } elseif ($quantity <= 0) {
        $error[] = "Invalid quantity.";
    }

    if (!empty($error)) {
        $_SESSION['edit_inv_errors'] = $error;
        header("Location: ../admin.php?page=edit");
        exit();
    }
    
    $itemEditQuery =$con->prepare("UPDATE products SET product_name = ?, product_unit = ?, product_quantity = ?,  product_description = ?, sub_category = ? WHERE product_id = ?");
    $itemEditQuery->bind_param("ssisii", $item_name, $unit, $quantity,  $description, $idCategory, $idEdit);
        if($itemEditQuery->execute()){
            echo "Values edited sucessfully.";
            header("Location: ../admin.php?page=inventory");
            die();
        }else{
            echo "Failed.";
            }
}

function editItemImage($itemId, $mainImage = null, $altImage = null, $colorImage = null){
    require('../../../config/connection.php');


    // Build the SQL query dynamically
    $updateFields = [];
    if ($mainImage) {
        $updateFields[] = "product_image_name = '$mainImage'";
    }
    if ($altImage) {
        $updateFields[] = "product_image_name_alt = '$altImage'";
    }
    if ($colorImage) {
        $updateFields[] = "product_image_name_color = '$colorImage'";
    }

    if (!empty($updateFields)) {
        $updateQuery = "UPDATE products_image SET " . implode(', ', $updateFields) . " WHERE product_id = '$itemId'";
        if (mysqli_query($con, $updateQuery)) {
          header("Location: ../admin.php?page=inventory");
          die();
        } else {
            echo "Error updating product: " . mysqli_error($conn);
        }
    } else {
        echo "No updates made.";
        header("Location: ../admin.php?page=inventory");
        die();
    }

    /*
    $itemEditQuery =$con->prepare("UPDATE products_image SET product_image_name = ?, product_image_name_alt = ?, product_image_name_color = ? WHERE product_id = ?");
    $itemEditQuery->bind_param("sssi", $imageMain, $imageAlt, $imageShade, $idEdit);
        if($itemEditQuery->execute()){
            echo "Values edited sucessfully.";
            header("Location: ../admin.php?page=inventory");
            die();
        }else{
            echo "Failed.";
            }
    */

}



function productFetch($edit_inventory_id){
    require('../../config/connection.php');

$fetchProduct = "SELECT * FROM products WHERE product_id = '$edit_inventory_id'";
$result = $con->query($fetchProduct);
if($result->num_rows > 0){
    while($rows = $result->fetch_assoc()){
        $fetched_item_id = $rows['product_id'];
        $fetched_sub_category = $rows['sub_category'];
        $fetched_item_name = $rows['product_name'];
        $fetched_item_unit = $rows['product_unit'];
        $fetched_item_quantity = $rows['product_quantity'];
        $fetched_item_description = $rows['product_description'];
    }

    return [
     'product_id' => $fetched_item_id,
     'sub_category' => $fetched_sub_category,
     'product_name' => $fetched_item_name,
     'product_unit' => $fetched_item_unit,
     'product_quantity' => $fetched_item_quantity,
     'product_description' => $fetched_item_description,
    ];
}else{
    header("Location: ../admin.php?page=inventory");
    die();
}

}


function productFetchbyId($edit_inventory_id){
    require('../../config/connection.php');

$fetchProduct = "SELECT * FROM products WHERE product_id = '$edit_inventory_id'";
$result = $con->query($fetchProduct);
if($result->num_rows > 0){
    while($rows = $result->fetch_assoc()){
        $fetched_item_id = $rows['product_id'];
        $fetched_sub_category = $rows['sub_category'];
        $fetched_item_name = $rows['product_name'];
        $fetched_item_unit = $rows['product_unit'];
        $fetched_item_quantity = $rows['product_quantity'];
        $fetched_item_description = $rows['product_description'];
    }

    return [
     'product_id' => $fetched_item_id,
     'sub_category' => $fetched_sub_category,
     'product_name' => $fetched_item_name,
     'product_unit' => $fetched_item_unit,
     'product_quantity' => $fetched_item_quantity,
     'product_description' => $fetched_item_description,
    ];
}else{
    header("Location: ../admin.php?page=inventory");
    die();
}

}


function uploadFile($file) {
    $targetDir = "../../uploads/";
    $fileName = basename($file["name"]);
    $targetFilePath = $targetDir . $fileName;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    // Validate file type
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    if (in_array($fileType, $allowedTypes)) {
        // Move the file
        if (move_uploaded_file($file["tmp_name"], $targetFilePath)) {
            return $fileName; // Return the name to store in the database
        } else {
            echo "Error uploading file: " . $fileName;
            return null;
        }
    } else {
        echo "Invalid file type: " . $fileName;
        return null;
    }
}



function disableItem($id){
    require('../../../config/connection.php');
    $idGot = $id;
    $disableQuery = "UPDATE products SET product_status = 0 WHERE product_id = $idGot";
        if(mysqli_query($con, $disableQuery)){
            header("Location: ../admin.php?page=inventory");
            die();
        }else{
            mysqli_error($con);
        }
    }

function enableItem($id){
    require('../../../config/connection.php');
    $idGot = $id;
    $enableQuery = "UPDATE products SET product_status = 1 WHERE product_id = $idGot";
        if(mysqli_query($con, $enableQuery)){
            header("Location: ../admin.php?page=inventory");
            die();
        }else{
            mysqli_error($con);
        }
    }

function deleteItem($id){
    require('../../../config/connection.php');
    $idGot = $id;
    $deleteCartQuery = "DELETE FROM users_cart WHERE product_id = $idGot";
    $deleteCartQuery = "DELETE FROM users_wishlist WHERE product_id = $idGot";
    $deleteShadeQuery = "DELETE FROM products_shade WHERE product_id = $idGot";
    $deletePricesQuery = "DELETE FROM products_price WHERE product_id = $idGot";
    $deleteImagesQuery = "DELETE FROM products_image WHERE product_id = $idGot";
    $deleteFeedbacksQuery = "DELETE FROM feedbacks WHERE product_id = $idGot";
    $deleteOrderDetailsQuery = "DELETE FROM order_details WHERE product_id = $idGot";
    $deleteUsersCartQuery = "DELETE FROM users_cart WHERE product_id = $idGot";
    $deleteUsersWishlistQuery = "DELETE FROM users_wishlist WHERE product_id = $idGot";
    $deleteProductsShadeQuery = "DELETE FROM products_shade WHERE product_id = $idGot";
    $deleteProductsPriceQuery = "DELETE FROM products_price WHERE product_id = $idGot";
    $deleteProductsImageQuery = "DELETE FROM products_image WHERE product_id = $idGot";
    $deleteItemsQuery = "DELETE FROM products WHERE product_id = $idGot";
        if(mysqli_query($con, $deleteCartQuery)   && mysqli_query($con, $deleteShadeQuery)
        && mysqli_query($con, $deleteImagesQuery) && mysqli_query($con, $deletePricesQuery)
        && mysqli_query($con, $deleteImagesQuery) && mysqli_query($con, $deleteImagesQuery)
        && mysqli_query($con, $deleteFeedbacksQuery) && mysqli_query($con, $deleteFeedbacksQuery)
        && mysqli_query($con, $deleteOrderDetailsQuery) && mysqli_query($con, $deleteOrderDetailsQuery)
        && mysqli_query($con, $deleteUsersCartQuery) && mysqli_query($con, $deleteUsersCartQuery)
        && mysqli_query($con, $deleteUsersWishlistQuery) && mysqli_query($con, $deleteUsersWishlistQuery)
        && mysqli_query($con, $deleteProductsShadeQuery) && mysqli_query($con, $deleteProductsShadeQuery)
        && mysqli_query($con, $deleteProductsPriceQuery) && mysqli_query($con, $deleteProductsPriceQuery)
        && mysqli_query($con, $deleteProductsImageQuery) && mysqli_query($con, $deleteProductsImageQuery)){
            if(mysqli_query($con, $deleteItemsQuery)){
                header("Location: ../admin.php?page=inventory");
                die();
            }else{
                mysqli_error($con);
                header("Location: ../admin.php?page=inventory");
                die();
            }
        }else{
            mysqli_error($con);
            header("Location: ../admin.php?page=inventory");
            die();
        }

    }









?>
