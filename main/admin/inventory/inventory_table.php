<?php
include("../../config/connection.php");
include("inventory_functions.php");


if(isset($_POST['stocksBtn'])){
    session_start();
    $product_id = intval($_POST['tbl_product_id']);
    $_SESSION['stk_product_id'] = $product_id;
   header("Location: ../admin.php?page=stock");
}

 if(isset($_POST['enableBtn'])){
    $id = intval($_POST['tbl_product_id']);
    enableItem($id);
}

if(isset($_POST['disableBtn'])){
    $id = intval($_POST['tbl_product_id']);
    disableItem($id);
}

if(isset($_POST['deleteBtn'])){
    $id = intval($_POST['tbl_product_id']);
    deleteItem($id);
}

if(isset($_POST['editBtn'])){
    session_start();
    $product_id = intval($_POST['tbl_product_id']);
    $_SESSION['edit_product_id'] = $product_id;
   // header("Location: ../admin.php?page=edit&product_id=" . md5($product_id));
     header("Location: ../admin.php?page=edit");
}

if(isset($_POST['editPicture'])){
    session_start();
    $product_id = intval($_POST['tbl_product_id']);
    $_SESSION['edit_product_id'] = $product_id;
   // header("Location: ../admin.php?page=edit&product_id=" . md5($product_id));
     header("Location: ../admin.php?page=editPicture");
}

/*---WHERE products.product_status != 0


$itemQuery = "SELECT products.*, products_image.product_image_name
FROM products
LEFT JOIN products_image
ON products.product_id = products_image.product_id

GROUP BY product_id;";


$itemQuery = "SELECT products.*, products_image.product_image_name
FROM products
LEFT JOINpppp
LEFT JOIN products_image
ON products.product_id = products_image.product_id

GROUP BY product_id;";


SELECT
    products.product_id,
    products.product_name,
    products.product_unit,
    products.product_quantity,
    products.product_description,
    categories_main.category_name AS main_category_name,
    categories_sub.category_name AS sub_category_name
FROM
    products
INNER JOIN
    sub_category
ON
    products.sub_category = categories_sub.sub_category_id
INNER JOIN
    main_category
ON
    categories_sub.main_category_id = categories_main.main_category_id
GROUP BY product_id;
SELECT
    products.product_id,
    products.product_name,
    products.product_unit,
    products.product_quantity,
    products.product_description,
    categories_main.category_name AS main_category_name,
    categories_sub.category_name AS sub_category_name
FROM
    products
INNER JOIN
    categories_sub
ON
    products.sub_category = categories_sub.sub_category_id
INNER JOIN
    categories_main
ON
    categories_sub.main_category_id = categories_main.main_category_id
GROUP BY product_id;






*/
$tbl='';

$itemQuery = "SELECT
    products.product_id,
    products.product_name,
    products.product_unit,
    products.product_quantity,
    products.product_description,
    products.product_status,
    categories_main.category_name AS main_category_name,
    categories_sub.category_name AS sub_category_name
FROM
    products
INNER JOIN
    categories_sub
ON
    products.sub_category = categories_sub.sub_category_id
INNER JOIN
    categories_main
ON
    categories_sub.main_category_id = categories_main.main_category_id

GROUP BY product_id
ORDER BY updated_at DESC;";
$itemTable = $con->query($itemQuery);
if($itemTable->num_rows > 0){
    while($row = $itemTable->fetch_assoc()){



    $tbl.='<tr>';
    $tbl.='<td align="center">'.$row['product_id'].'</td>';
    $tbl.='<td align="center">'.$row['main_category_name'].'</td>';
    $tbl.='<td align="center">'.$row['sub_category_name'].'</td>';
    $tbl.='<td align="center">'.$row['product_name'].'</td>';
   // $tbl.='<td align="center"><img src="images/' . $row['product_image_name'] . '" width="75px" height="75px"></td>';
    $tbl.='<td align="center">'.$row['product_unit'].'</td>';
    $tbl.='<td align="center">'.$row['product_quantity'].'</td>';
   // $tbl.='<td align="center">'.$row['product_image_name'].'</td>';
    $tbl.='<td align="center">'.$row['product_description'].'</td>';
    $tbl.='<td align="center">'.$row['product_status'].'</td>';

    $tbl.='<td align="center">';
        $tbl.='<form action="inventory/inventory_table.php" method="post">';
            $tbl.='<input type="hidden" name="tbl_product_id" value="'.$row['product_id'].'">';
          //  $tbl.='<input type="hidden" name="item_name" value="'.$row['product_name'].'">';
       //     $tbl.='<input type="hidden" name="unit" value="'.$row['product_unit'].'">';
        //    $tbl.='<input type="hidden" name="quantity" value="'.$row['product_quantity'].'">';
         //   $tbl.='<input type="hidden" name="category" value="'.$row['sub_category'].'">';
         //   $tbl.='<input type="hidden" name="image" value="'.$row['product_image_name'].'">';
         //   $tbl.='<input type="hidden" name="description" value="'.$row['product_description'].'">';
            $tbl.='<button type="submit" class="btn btn-warning" name="editBtn"><i class="fa fa-edit"></i></button>';
            $tbl.='<button type="submit" class="btn btn-warning" name="editPicture"><i class="fa fa-image"></i></button>';
            $tbl.='<button type="submit" class="btn btn-info" name="stocksBtn"><i class="fa fa-inbox"></i></button>';
            $tbl.='<button type="submit" class="btn btn-primary" name="disableBtn"><i class="fa fa-toggle-off"></i></button>';
            $tbl.='<button type="submit" class="btn btn-success" name="enableBtn"><i class="fa fa-toggle-on"></i></button>';
            $tbl.='<button type="submit" class="btn btn-danger" name="deleteBtn" onclick="return confirm(\'Are you sure you want to delete this product?\')"><i class="fa fa-trash"></i></button>';
         $tbl.='</form>';
     $tbl.='</td>';
   $tbl.='</tr>';
}}
?>

<style>

.right-aligned {
            text-align: right;
        }

        .header {
      margin-left: 20px;
      font-size: 32px;
      margin-top: 20px;
      margin-bottom: 30px;
    }


</style>
 <!DOCTYPE html>
 <html lang="en" dir="ltr">
   <head>
     <meta charset="utf-8">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">     <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous"/>
     <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
     <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>     <title></title>
     </head>
     <body class="bg-light">
    <div class="header">Inventory</div>

<div class="container">
            <!-- table -->
           <table id="inventoryTable" class="table table-striped table-hover inventory-table">
             <thead class="table-dark">
               <tr>
                   <th>Product ID</th>
                   <th>Main Category</th>
                   <th>Sub Category</th>
                   <th>Product Name</th>
                   <th>Unit</th>
                   <th>Volume</th>
                   <th>Description</th>
                   <th>Status</th>
                   <th>Modify</th>
               </tr>
             </thead>
             <tbody>
                 <?php echo $tbl; ?>
             </tbody>
           </table>
           <div class="right-aligned">
           <a href="admin.php?page=add" class="btn btn-danger">Add Product</a>
           </div>
</div>

<script type="text/javascript">
$(document).ready( function () {
 $('#inventoryTable').DataTable({
    "scrollY": "400px",
    "scrollCollapse": true,
    "order": [] // Disable default sorting
});
} );
</script>


</body>
</html>
