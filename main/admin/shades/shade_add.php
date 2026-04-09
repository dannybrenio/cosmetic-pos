<?php 
include('shade_functions.php');



if(isset($_POST['shade_add'])){
    $shade_name = $_POST['shade_add_name'];
    addShade($shade_name);
}

if(isset($_POST['shade_product_return'])){
    header('Location: admin.php?page=shade');
    die();
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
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
            <h2>Add Shade</h2>
            
            <?php if (isset($_SESSION['shade_add_errors'])): ?>
              <?php foreach ($_SESSION['shade_add_errors'] as $errors): ?>
                <div class="d-flex justify-content-center">
                  <div class="status alert alert-danger mt-3"><?=$errors; ?></div>
                </div>
              <?php endforeach; ?>
              <?php unset($_SESSION['shade_add_errors']); ?>
            <?php endif; ?>
            
    <form method="post">
    <label>Shade Name:</label>
     <input type="text" name="shade_add_name">
     <div class="button-container">
    <button type="submit" class="button" name="shade_add">Add</button>
    <button type="submit" class="button" name="shade_product_return">Return</button>
    </div>
    </form>
    </div>
    </div>
</body>
</html>