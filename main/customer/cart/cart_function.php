<?php 

function deleteCartItem($id){
  require('../../config/connection.php');
  $idGot = $id;
  $deleteCartQuery = "DELETE FROM users_cart WHERE cart_id = $idGot";
          if(mysqli_query($con, $deleteCartQuery)){
             // header("Location: ../customer.php?page=cart");
            //  die();    
          }else{
              mysqli_error($con);
              //header("Location: ../customer.php?page=cart");
             // die();    
          }
  }
?>