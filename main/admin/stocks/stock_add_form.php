<?php
include("stock_functions.php");

$id = $_SESSION['stk_product_id'];

if(isset($_POST['submitBtn'])){
    session_start();
   $id = $_SESSION['stk_product_id'];
   $price = $_POST['add_stk_price'];
   $stock = $_POST['add_stk_stock'];
    addStock($id, $price, $stock);
    }

if(isset($_POST['returnBtn'])){
    header("Location: ../admin.php?page=stock");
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
            
            <?php if (isset($_SESSION['stock_errors'])): ?>
            <?php foreach ($_SESSION['stock_errors'] as $errors): ?>
              <div class="d-flex justify-content-center">
                <div class="status alert alert-danger mt-3"><?=$errors; ?></div>
              </div>
            <?php endforeach; ?>
            <?php unset($_SESSION['stock_errors']); ?>
          <?php endif; ?>
          
    <form action="stocks/stock_add_form.php" method="post">
        <label>Price</label>
        <input type ="text" name="add_stk_price">

        <label>Stocks</label>
        <input type="text" name="add_stk_stock">
        <div class="button-container">
        <button type="submit" class="button" name="submitBtn">Add</button>
        <button type="submit" class="button" name="returnBtn">Return</button>
        </div>
    </form>
    </div>
     </div>
</body>
</html>


