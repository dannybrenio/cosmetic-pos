<?php
include('../../config/connection.php');

$tbl='';
$accQuery = "SELECT * FROM users WHERE access != 'admin'";
$accTable = $con->query($accQuery);
if($accTable->num_rows > 0){
    while($row = $accTable->fetch_assoc()){

    $tbl.='<td align="center">'.$row['user_id'].'</td>';
    $tbl.='<td align="center">'.$row['account_id'].'</td>';
    $tbl.='<td align="center">'.$row['access'].'</td>';
    $tbl.='<td align="center">'.$row['user_name'].'</td>';
    $tbl.='<td align="center">'.$row['email'].'</td>';

    $created_date = $row['created_at'];
    $timestamp_create= strtotime($created_date);
    $formatted_created_date = date('M d, Y, g:i A', $timestamp_create);

    $tbl.='<td align="center">'.$formatted_created_date.'</td>';

    $updated_date = $row['updated_at'];
    $timestamp_update = strtotime($updated_date);
    $formatted_updated_date = date('M d, Y, g:i A', $timestamp_update);

    $tbl.='<td align="center">'.$formatted_updated_date.'</td>';

    $tbl.='<td align="center">';
        $tbl.='<form action="/beautyshop/main/admin/admin.php?page=accEdit" method="post">';
            $tbl.='<input type="hidden" name="tbl_user_id" value="'.$row['user_id'].'">';
            $tbl.='<input type="hidden" name="tbl_account_id" value="'.$row['account_id'].'">';
            $tbl.='<input type="hidden" name="tbl_access" value="'.$row['access'].'">';
            $tbl.='<input type="hidden" name="tbl_username" value="'.$row['user_name'].'">';
            $tbl.='<input type="hidden" name="tbl_email" value="'.$row['email'].'">';
            $tbl.='<button type="submit" name="tbl_edit_btn" class="btn btn-warning" name="editBtn"><i class="fa fa-edit"></i></button>';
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
    .header {
      margin-left: 10px;
      font-size: 32px;
      margin-top: 20px;
      margin-bottom: 30px;
    }
</style>
    </head>
    <body class="bg-light">
    <div class="header">Accounts</div>
         <div class="container">
          <table id="accTable" class="table table-striped table-hover inventory-table">
          <thead class="table-dark">
             <tr>
                <th>Account Id</th>
                <th>User Id</th>
                <th>Access</th>
                <th>Username</th>
                <th>Gmail</th>
                <th>Date Created</th>
                <th>Date Edited</th>
                <th>Modify</th>
             </tr>
           </thead>
           <tbody>
               <?php echo $tbl; ?>
           </tbody>
         </table>
         </div>

<script type="text/javascript">
$(document).ready( function (){
$('#accTable').DataTable({
    "scrollY": "570px",
    "scrollCollapse": true,
}
);
});
</script>
</body>
</html>


<!-- 



-->