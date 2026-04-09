<?php 

function deleteWishlistItem($id){
  require('../../config/connection.php');
  $idGot = $id;
  $deleteWishlistQuery = "DELETE FROM users_wishlist WHERE wishlist_id = $idGot";
          if(mysqli_query($con, $deleteWishlistQuery)){
             // header("Location: ../customer.php?page=cart");
            //  die();    
          }else{
              mysqli_error($con);
              //header("Location: ../customer.php?page=cart");
             // die();    
          }
   

  }

?>