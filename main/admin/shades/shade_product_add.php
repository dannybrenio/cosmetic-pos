<?php

include('shade_functions.php');

$product_id = $_SESSION['edit_product_id'];

if(isset($_POST['shade_product_add'])){
    $shade_id= $_POST['add_product_shade'];
    addProductShade($shade_id, $product_id);
}


if(isset($_POST['shade_product_return'])){
   header('Location: admin.php?page=shade_product');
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
            margin-bottom: 20px;
            font-weight: bold;
            text-align: center;
            
        }

        .toggle {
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
    <form method="post">
    <label>Shades</label>
    <select id="unit"  class="toggle" name="add_product_shade">
          <?php

                include("../../../config/connection.php");
                $stmt = "SELECT shade_id, shade_name FROM shades";
                $result = $con->query($stmt);

                if($result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                echo '<option value="'.$row['shade_id'].'"> ' .htmlspecialchars($row['shade_name']). '</option>';
                    }
                } else {
                echo '<option value="">No ShadesFound</option>';
                    }

                ?>
  </select><br>
  <div class="button-container">
    <button type="submit" class="button" name="shade_product_add">Add Shade</button>
    <button type="submit" class="button" name="shade_product_return">Return</button>
    </div>
    </form>
    </div>
    </div>
</body>
</html>