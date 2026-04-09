<?php
//session_start();

redirectIfNotLoggedIn();

if(isset($_POST['deleteBtn'])){
  $id = intval($_POST['tbl_wishlist_id']);
  deleteWishlistItem($id);
}


$user_id = $_SESSION['user_id'];




$tbl='';



    include("../../config/connection.php");
    //$priceQuery = "SELECT * FROM users_wishlist WHERE user_id = $user_id";
    $wishlistQuery = "SELECT users_wishlist.*,
                    products_image.product_image_name, 
                    products.product_name, 
                    products_price.product_price, products_price.product_stock
                    FROM users_wishlist
                    JOIN products ON users_wishlist.product_id = products.product_id
                    JOIN products_image ON users_wishlist.product_id = products_image.product_id
                    JOIN products_price ON users_wishlist.product_id = products_price.product_id
                    WHERE users_wishlist.user_id = $user_id
                    GROUP BY product_id";
             $wishlistTable = $con->query($wishlistQuery);
          if($wishlistTable->num_rows > 0){
          while($row = $wishlistTable->fetch_assoc()){
            $tbl.='<td align="center">';
            $tbl.='<form  method="post">';
                // session parse
                $tbl.='<input type="hidden" name="tbl_wishlist_id" value="'.$row['wishlist_id'].'">';
                $tbl.='<button type="submit" class="remove_product_btn" name="deleteBtn" value="product_id"><i class="fa fa-trash-o" aria-hidden="true"></i><span class="sr-only">Remove product</span></button></a>';
             $tbl.='</form>';
         $tbl.='</td>';
    $tbl.='<td align="center"><img src="../../images/' . $row['product_image_name'] . '" alt="product_img" style="width: 100px; height: auto;"></td>';
    $tbl.='<td align="center">'.$row['product_name'].'</td>';
    $tbl.='<td align="center">₱'.$row['product_price'].'</td>';
    $tbl .= '<td align="center">' . ($row['product_stock'] != 0 ? 'In stock' : 'Out of stock') . '</td>';
    $tbl.='<td align="center"><button class="button-cart" 
          data-product-id="' . $row['product_id'] . '" 
          data-product-price="' . $row['product_price'] . '" 
          onclick="addToCart(this)">
          Add to Cart
          </button></td>';
   $tbl.='</tr>';
}}
?>

<style>

.right-aligned {
            text-align: right;
        }

        .button-cart {
      width: 120.35px;
      height: 34.4px;
      font-size: 12px;
      font-weight: normal;
      text-transform: uppercase;
      font-family: 'Work Sans', sans-serif !important;
      padding: 8px 20px;
      background-color: #D52121;
      border: none;
      color: white;
      border-radius: 3px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      white-space: nowrap;
    }

</style>

<!DOCTYPE html>
<html lang="" dir="ltr">
  <head>
    <meta charset="utf-8">
     <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
     <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
     <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
     <link rel="shortcut icon" type="image/x-icon" href="../../assets/img/favicon.ico">

    <title></title>
  </head>
  <body>

<!--breadcrumbs area start-->
<div class="breadcrumbs_area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                        <ul>
                        <li><a href='customer.php?form=home&page=home'>home</a></li>
                        <li>Wishlist</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--breadcrumbs area end-->

           <div class="wishlist_area">
        <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="table_desc wishlist">
                            <div class="cart_page table-responsive">
                                <table id="wishTable">
                                    <thead>
                                        <tr>
                                            <th class="product_remove">Delete</th>
                                            <th class="product_thumb">Image</th>
                                            <th class="product_name">Product</th>
                                            <th class="product-price">Price</th>
                                            <th class="product_quantity">Stock Status</th>
                                            <th class="product_total">Add To Cart</th>
                                        </tr>
                                    </thead>
                                      <tbody>

                                          <?php echo $tbl; ?>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        

  <script type="text/javascript">
  $(document).ready( function () {
   $('#wishTable').DataTable({
      "scrollY": "460px",
      "scrollCollapse": true,
  });
  } );
  </script>
  </body>
  </html>
