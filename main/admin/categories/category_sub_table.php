<?php
include("../../config/connection.php");
include("category_functions.php");

if(isset($_POST['deleteBtn'])){
    $id = intval($_POST['sub_id']);
    deleteItemSub($id);
}

if(isset($_POST['editBtn'])){
  session_start();
  $sub_id = intval($_POST['sub_id']);
  $main_id = $_POST['main_id'];
  $item_name = $_POST['item_name'];
  $_SESSION['item_name'] = $item_name;
  $_SESSION['sub_id'] = $sub_id;
  $_SESSION['main_id'] = $main_id;
 // header("Location: ../admin.php?page=edit&product_id=" . md5($product_id));
   header("Location: ../admin.php?page=category_sub_edit");
   exit;
}

$tbl='';

$subCategoryQuery = "SELECT
categories_sub.sub_category_id,
categories_main.main_category_id,
categories_main.category_name AS main_category_name,
categories_sub.category_name AS sub_category_name
FROM categories_sub
INNER JOIN
categories_main
ON
categories_sub.main_category_id = categories_main.main_category_id";
$subCategoryTable = $con->query($subCategoryQuery);
if($subCategoryTable->num_rows > 0){
    while($row = $subCategoryTable->fetch_assoc()){

     $tbl.='<tr>';
    $tbl.='<td align="center">'.$row['sub_category_id'].'</td>';
    //$tbl.='<td align="center">'.$row['main_category_id'].'</td>';
    $tbl.='<td align="center">'.$row['main_category_name'].'</td>';
    $tbl.='<td align="center">'.$row['sub_category_name'].'</td>';

    $tbl.='<td align="center">';
        $tbl.='<form action="categories/category_sub_table.php" method="post">';
            $tbl.='<input type="hidden" name="sub_id" value="'.$row['sub_category_id'].'">';
            $tbl.='<input type="hidden" name="main_id" value="'.$row['main_category_id'].'">';
            $tbl.='<input type="hidden" name="item_name" value="'.$row['sub_category_name'].'">';
            $tbl.='<button type="submit" name="editBtn">Edit</button>';
            $tbl.='  ';
            $tbl.='<button type="submit" name="deleteBtn" onclick="return confirm(\'Are you sure you want to delete this sub category?\')">Delete</button>';
         $tbl.='</form>';
     $tbl.='</td>';
   $tbl.='</tr>';
}}
?>

 <!DOCTYPE html>
 <html lang="en" dir="ltr">
   <head>
     <meta charset="utf-8">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
     <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous"/>
     <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
     <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
     <title></title>
     <style>
      .right-aligned {
                  text-align: right;
              }

              .header {

      font-size: 32px;
      margin-top: 20px;
      margin-bottom: 30px;
    }
    </style>
   </head>
   <body class="bg-light">
   <div class="header">Sub Category</div>
   <table id="catSubTable" class="table table-striped table-hover inventory-table">
   <thead class="table-dark">
        <tr>
            <th>Sub Category ID</th>
          <!--  <th>Main Category ID</th> -->
            <th>Main Category Name</th>
            <th>Sub Category Name</th>
            <th>Modify</th>
        </tr>
      </thead>
      <tbody>
          <?php echo $tbl; ?>
      </tbody>
    </table>
    <div class="right-aligned">
           <a href="admin.php?page=category_sub_add" class="btn btn-danger">Add Sub Category</a>
           </div>
   <script type="text/javascript">
$(document).ready( function () {
  $('#catSubTable').DataTable({
    "scrollY": "450px",
    "scrollCollapse": true,
});
} );
</script>
</html>
 </html>
