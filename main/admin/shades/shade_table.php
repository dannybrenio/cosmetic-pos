<?php
//session_start();
include("../../config/connection.php");
include("shade_functions.php");

if(isset($_POST['deleteBtn'])){
    $id = intval($_POST['tbl_shades_id']);
    deleteItem($id);
}

if(isset($_POST['editBtn'])){
  session_start();
  $shade_id = intval($_POST['tbl_shades_id']);
  $shade_name = $_POST['tbl_shades_name'];
  $_SESSION['edit_shade_id'] = $shade_id;
  $_SESSION['edit_shade_name'] = $shade_name;
 // header("Location: ../admin.php?page=edit&product_id=" . md5($product_id));
   header("Location: ../admin.php?page=shade_edit");
   exit;
}

$tbl='';

    $shadeQuery = "SELECT * FROM shades";
    $shadeTable = $con->query($shadeQuery);
          if($shadeTable->num_rows > 0){
          while($row = $shadeTable->fetch_assoc()){

    $tbl.='<td align="center">'.$row['shade_id'].'</td>';
    $tbl.='<td align="center">'.$row['shade_name'].'</td>';


    $tbl.='<td align="center">';
        $tbl.='<form action="shades/shade_table.php" method="post">';
            // session parse
            $tbl.='<input type="hidden" name="tbl_shades_id" value="'.$row['shade_id'].'">';

            $tbl.='<input type="hidden" name="tbl_shades_name" value="'.$row['shade_name'].'">';
            $tbl.='<button type="submit" name="editBtn">Edit</button>';
            $tbl.='  ';
            $tbl.='<button type="submit" name="deleteBtn" onclick="return confirm(\'Are you sure you want to delete this shade?\')">Delete</button>';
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
      margin-left: 10px;
      font-size: 32px;
      margin-top: 20px;
      margin-bottom: 30px;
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
                    <th>Shade ID</th>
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
           <a href="admin.php?page=shade_add" class="btn btn-danger">Add Shade</a>
           </div>

  </div>

  <script type="text/javascript">
  $(document).ready( function () {
   $('#shadeTable').DataTable({
      "scrollY": "460px",
      "scrollCollapse": true,
  });
  } );
  </script>
  </body>
  </html>
