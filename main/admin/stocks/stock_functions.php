<?php
$error = "";
function addStock($id, $price, $stock){
    require('../../../config/connection.php');
    
    session_start();
    $error = [];

    // Input Validation
    if (empty($price || $stock)) {
        $error[] = "All field is required.";
    } elseif ($price <= 0) {
        $error[] = "Price is invalid.";
    } elseif ($stock <= 0) {
        $error[] = "Stock is invalid.";
    }

    if (!empty($error)) {
        $_SESSION['stock_errors'] = $error;
        header("Location: ../admin.php?page=stock_add");
        exit();
    }
    
    $query = $con->prepare("INSERT INTO products_price(product_id, product_price, product_stock, created_at)VALUES(?,?,?,NOW())");
    $query->bind_param("iii", $id, $price, $stock);
        if($query->execute()){
            header("Location: ../admin.php?page=stock");
            die();
        }else{
            mysqli_error($con);
            die();
            }
    }

function restock($id, $stockId){
    require('../../../config/connection.php');
    $stockId = $_POST['stockID'];
    $restockQuery = "UPDATE products_price SET product_stock = product_stock + 1 WHERE product_id = $id && stock_id = $stockId";
    if(mysqli_query($con, $restockQuery)){
        header("Location: ../admin.php?page=stock");
        die();
         }else{
            mysqli_error($con);
        }
}

function destock($id, $stockId){
    require('../../../config/connection.php');
    $destockQuery = "UPDATE products_price SET product_stock = product_stock - 1 WHERE product_id = $id && stock_id = $stockId";
    if(mysqli_query($con, $destockQuery)){
        header("Location: ../admin.php?page=stock");
        die();
        }else{
        mysqli_error($con);
        }
}

function enableStock($id, $stockId){
    require('../../../config/connection.php');
    $enableQuery = "UPDATE products_price SET price_status = 1 WHERE product_id = $id && stock_id = $stockId";
    if(mysqli_query($con, $enableQuery)){
        header("Location: ../admin.php?page=stock");
        die();
     }else{
        mysqli_error($con);
        }
}

function disableStock($id, $stockId){
    require('../../../config/connection.php');
    $disableQuery = "UPDATE products_price SET price_status = 0 WHERE product_id = $id && stock_id = $stockId";
    if(mysqli_query($con, $disableQuery)){
        header("Location: ../admin.php?page=stock");
        die();
         }else{
            mysqli_error($con);
        }
}
?>
