<?php
//include("../../config/connection.php");
//include("shade_functions.php");

if(isset($_POST['deleteBtn'])){
    $id = intval($_POST['tbl_product_shades_id']);
    //require('../../../config/connection.php');
    $idGot = $id;

    // First, delete related rows in the child table
    $deleteSubQuery = "DELETE FROM products_shade WHERE shade_id = $idGot";
    if (!mysqli_query($con, $deleteSubQuery)) {
        echo "Error deleting products_shade: " . mysqli_error($con);
        die();
    }

}


echo $fetched_id = $_SESSION['edit_product_id'];
$fetched_id = $_SESSION['edit_product_id'];

$tbl='';

    include("../../config/connection.php");
    $shadeQuery = "SELECT * FROM products_shade WHERE product_id = '$fetched_id'";
    $shadeTable = $con->query($shadeQuery);
          if($shadeTable->num_rows > 0){
          while($row = $shadeTable->fetch_assoc()){

    $tbl.='<td align="center">'.$row['product_shade_id'].'</td>';
    $tbl.='<td align="center">'.$row['shade_id'].'</td>';


    $tbl.='<td align="center">';
        $tbl.='<form  method="post">';
            // session parse
            $tbl.='<input type="hidden" name="tbl_product_shades_id" value="'.$row['shade_id'].'">';
            $tbl.='<button type="submit" name="deleteBtn">Delete</button>';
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
    }



</style>

<!DOCTYPE html>
<html lang="" dir="ltr">
  <head>
    <meta charset="utf-8">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">     <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous"/>
     <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
     <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>     <title></title>
     </head>
  <body class="bg-light">
  <div class="header">Shades</div>
    <div class="container">
              <!-- table -->
             <table id="shadeTable" class="table table-striped table-hover inventory-table">
               <thead class="table-dark">
                 <tr>
                    <th>Product Shade ID</th>
                    <th>Shade Name</th>

                    <th>Modify</th>
                 </tr>
               </thead>
               <tbody>
                   <?php
                    echo $tbl; ?>

               </tbody>
             </table>
             <div class="right-aligned">
           <a href="admin.php?page=shade_product_add" class="btn btn-danger">Add Shades</a>
           </div>
  </div>

  <script type="text/javascript">
  $(document).ready( function () {
   $('#shadeTable').DataTable({
      "scrollY": "460px",
      "scrollX": "500px",
      "scrollCollapse": true,
  });
  } );
  </script>
  </body>
  </html>
