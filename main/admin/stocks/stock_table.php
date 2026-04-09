<?php
//session_start();
include("stock_functions.php");

echo $sid =  $_SESSION['stk_product_id'];

if(isset($_POST['restock'])){
    $id = $_POST['product_id'];
    $stockId = $_POST['stockID'];
    restock($id, $stockId);
}

if(isset($_POST['destock'])){
    $id = $_POST['product_id'];
    $stockId = $_POST['stockID'];
    destock($id, $stockId);
}

if(isset($_POST['enable'])){
  $id = $_POST['product_id'];
  $stockId = $_POST['stockID'];
  enableStock($id, $stockId);
}

if(isset($_POST['disable'])){
    $id = $_POST['product_id'];
    $stockId = $_POST['stockID'];
    disableStock($id, $stockId);
}


$tbl='';
     
    include("../../config/connection.php");
    $priceQuery = "SELECT * FROM products_price WHERE product_id = '$sid' ORDER BY created_at ASC";
    $priceTable = $con->query($priceQuery);
          if($priceTable->num_rows > 0){
          while($row = $priceTable->fetch_assoc()){
    
    $tbl.='<td align="center">'.$row['stock_id'].'</td>';
    $tbl.='<td align="center">'.$row['product_id'].'</td>';
    $tbl.='<td align="center">'.$row['product_price'].'</td>';
    $tbl.='<td align="center">'.$row['product_stock'].'</td>';
    $created_date = $row['created_at'];
        $timestamp_create= strtotime($created_date);
        $formatted_created_date = date('M d, Y, g:i A', $timestamp_create);
    
        $tbl.='<td align="center">'.$formatted_created_date.'</td>';
    
        $updated_date = $row['updated_at'];
        $timestamp_update = strtotime($updated_date);
        $formatted_updated_date = date('M d, Y, g:i A', $timestamp_update);
    
        $tbl.='<td align="center">'.$formatted_updated_date.'</td>';
    $tbl.='<td align="center">'.$row['price_status'].'</td>';

    $tbl.='<td align="center">';
        $tbl.='<form action="stocks/stock_table.php" method="post">';
            $tbl.='<input type="hidden" name="stockID" value="'.$row['stock_id'].'">';
            $tbl.='<input type="hidden" name="product_id" value="'.$row['product_id'].'">';
            $tbl.='<input type="hidden" name="price" value="'.$row['product_price'].'">';
            $tbl.='<input type="hidden" name="stock" value="'.$row['product_stock'].'">';
            $tbl.='<button type="submit" name="disable">Disable</button>';
            $tbl.='<button type="submit" name="enable">Enable</button>';
            $tbl.='<button type="submit" name="restock">Restock</button>';
            $tbl.='<button type="submit" name="destock">Destock</button>';
         $tbl.='</form>';
     $tbl.='</td>';
   $tbl.='</tr>';
}}
?>

<style>

.right-aligned {
            text-align: right;
        }

</style>

<!DOCTYPE html>
<html lang="" dir="ltr">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css\bootstrap.min.css"/>
     <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous"/>
     <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
     <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
     <script type="text/javascript" src="js\bootstrap.bundle.min.js"></script>
    <title></title>
    <style>
                .header {
      margin-left: 20px;
      font-size: 32px;
      margin-top: 20px;
    }
      </style>
  </head>
  <body class="bg-light">
  <div class="header">Stocks</div>

    <div class="container">
              <!-- table -->
             <table id="stockTable" class="table table-striped table-hover inventory-table">
             <thead class="table-dark">
                 <tr>
                    <th>Stock ID</th>
                    <th>Product ID</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Date Created</th>
                    <th>Date Updated</th>
                    <th>Status</th>
                    <th>Modify</th>
                 </tr>
               </thead>
               <tbody>
                   <?php echo $tbl; ?>
               </tbody>
             </table>
             <div class="right-aligned">
           <a href="admin.php?page=stock_add" class="btn btn-danger">Add Stock</a>
           </div>
  </div>

  <script type="text/javascript">
  $(document).ready( function () {
   $('#stockTable').DataTable({
      "scrollY": "470px",
      "scrollCollapse": true,
  });
  } );
  </script>
  </body>
  </html>
