<?php
//session_start();
redirectIfNotLoggedIn();

    if(isset($_POST['deleteBtn'])){
    $id = intval($_POST['tbl_cart_id']);
    deleteCartItem($id);
    }

    $user_id = $_SESSION['user_id'];

    $tbl='';

    include("../../config/connection.php");
    $priceQuery = "SELECT users_cart.*, products.product_name 
    FROM users_cart 
    JOIN products ON users_cart.product_id = products.product_id
    WHERE user_id = $user_id";
    $priceTable = $con->query($priceQuery);
          if($priceTable->num_rows > 0){
          while($row = $priceTable->fetch_assoc()){

    $tbl .= '<td><input type="checkbox" class="product-checkbox"  
    id="quantitycart-' . $row['cart_id'] . '" 
    data-id="' . $row['cart_id'] . '" 
    value="' . $row['quantity'] . '"
    data-price="' . $row['cart_price'] . '" ></td>';

    $tbl.='<td align="center">'.$row['cart_id'].'</td>';
    //$tbl.='<td align="center">'.$row['product_id'].'</td>';
    $tbl.='<td align="center">'.$row['product_name']. '</td>';
    $tbl.='<td id="variant-'. $row['cart_id'] .'" class="variant-'. htmlspecialchars($row['cart_id']) .'">'. $row['variant'] . '</td>';
    $tbl.='<td><select class="shade-dropdown" data-product-id=" '. $row['product_id'] . '" data-cart-id=" '. $row['cart_id'] .'">';

              include("../../config/connection.php");
     
              $stmt = "SELECT products_shade.product_id, shades.shade_name
              FROM products_shade 
              JOIN shades ON products_shade.shade_id = shades.shade_id
              WHERE products_shade.product_id = " . $row['product_id'];
  
                $result = $con->query($stmt);

                if($result->num_rows > 0){
                    while($shade_row = $result->fetch_assoc()){
                        $selected = ($shade_row['shade_name'] == $row['variant']) ? 'selected' : '';
                        $tbl.= "<option value='{$shade_row['shade_name']}' $selected>{$shade_row['shade_name']}</option>";
                        }
                }else{
                        $tbl .=  '<option value="0">No ShadesFound</option>';
                    }
          
    $tbl.='</select></td>';


    $tbl .= '<td align="center">';
    $tbl .= '<button class="decrement" data-id="' . $row['cart_id'] . '">-</button>';
    $tbl .= '<span class="quantity-box" id="quantity-' . $row['cart_id'] . '">' . $row['quantity'] . '</span>';
    $tbl .= '<button class="increment" data-id="' . $row['cart_id'] . '">+</button>';
    $tbl .= '</td>';
    

   // $tbl .= '<td id="quantity-' . $row['cart_id'] . '"  >' . $row['quantity'] . '</td>';
    //$tbl .= '<td>';
        //$tbl .= '<button class="decrement" data-id="' . $row['cart_id'] . '">-</button>';
        //$tbl .= '<button class="increment" data-id="' . $row['cart_id'] . '">+</button>';
    //$tbl .= '</td>';
    $tbl.='<td align="center" data-price="'.$row['cart_price'].'" >'.$row['cart_price'].'</td>';
  
    $tbl.='<td align="center">';
        $tbl.='<form  method="post">';
            $tbl.='<input type="hidden" name="tbl_cart_id" value="'.$row['cart_id'].'">';
            $tbl.='<button type="submit" name="deleteBtn">Delete</button>';
         $tbl.='</form>';
     $tbl.='</td>';
   $tbl.='</tr>';
}}
?>

  <head>
     <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
     <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
     <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>

    <style>

        .button-checkout {
            background: #d52121;
            color: #ffffff;
            font-size: 15px;
            padding: 3px 14px;
            line-height: 30px;
            font-weight: 500;
            display: inline-block;
            text-transform: capitalize;
            margin-bottom: 0;
        }

        .quantity-box {
            display: inline-block;
            min-width: 35px;        
            text-align: center;     
            padding: 3px;           
            border: 2px solid #000; 
            background-color: #fff; 
            font-size: 14px;        
            line-height: 1.5;       
            border-radius: 1px;     
        }

    </style>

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
                            <li>Shopping Cart</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--breadcrumbs area end-->

  <div class="shopping_cart_area">
        <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="table_desc">
                            <div class="cart_page table-responsive">
                                <table id="cartTable">
                                    <thead>
                                        <tr>
                                            <th>Check</th>
                                            <th>Cart ID</th>
                                            <th>Product Name</th>
                                            <th>Product Variant</th>
                                            <th>Change Variant</th>
                                            <th>Quantity</th>
                                            <th>Product Price</th>
                                            <th>Modify</th>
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
                          




  <!--shipping area start
  
      <h2>Total Price: ₱<span id="totalPrice">0.00</span></h2>
    <button id="checkout_btn">Show Selected Items</button>
    <div id="selectedItems"></div>
  </div>
-->
  <div class="shipping_area">
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <div class="shipping left">
                                <h3>Note:</h3>
                                <div class="shipping_inner">
                                    <p>The shipping rate for your order will vary depending on your specific location or area.
                                      Please note that these charges are calculated based on the destination and may differ accordingly.
                                      For more detailed information regarding the shipping costs applicable to your location,
                                      feel free to contact our customer service team.</p>

                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="shipping right">
                                <h3>Cart Totals</h3>
                                <div class="shipping_inner">
                                    <div class="cart_subtotal">
                                        <p>Total</p>
                                        <h3>Total Price: ₱<span id="totalPrice">0.00</span></h3>
                                    </div>
                                    <!--<div class="cart_subtotal ">-->
                                    <!--    <p>Shipping</p>-->
                                    <!--    <p class="cart_amount">₱0.00</p>-->
                                    <!--</div>-->


                                    <!--<div class="cart_subtotal">-->
                                    <!--    <p>Total</p>-->
                                    <!--    <p class="cart_amount">₱0.00</p>-->
                                    <!--</div>-->
                                    <div class="checkout_btn">
                                    <button id="checkout_btn" class="button-checkout" title="Select items to checkout">Proceed to Checkout</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--shipping area end-->

                </div>
                </div>


<script>



$(document).ready(function() {

    let selectedItems = [];

    $('.product-checkbox').on('change', function() {
        let id = $(this).data('id');  
        if ($(this).is(':checked')) {
            selectedItems.push(id);
        } else {
            selectedItems = selectedItems.filter(function(item) {
                return item !== id;
            });
        }
        console.log('Selected items:', selectedItems);
        
    });
   
    $('#checkout_btn').on('click', function() {
      if (selectedItems.length > 0) {
            $.ajax({
                url: '../ajax_handler/handler_cart_table.php', 
                type: 'POST',
                data: { cart_ids: selectedItems,
                        action: 'variant_exists'

                },  
                success: function(response) {
                  let variantChecked =  JSON.parse(response);
                    if (variantChecked.missing === 'false') {
                        var totalPriceElement = document.getElementById('totalPrice');
                        var totalPrice = totalPriceElement.textContent || totalPriceElement.innerText;
                        $.ajax({
                            url: '../ajax_handler/handler_cart_table.php',
                            type: 'POST',
                            data: {
                                action: 'order_insert',  // Action for order insertion
                                cart_ids: JSON.stringify(selectedItems),  // Send selected cart IDs as a JSON string
                                total: totalPrice  // Send total price
                               
                            },
                            
                            success: function(response) {
                              alert(response);
                                let result = JSON.parse(response);
                                alert(result.status);
                                console.log('checker 1');
                                if (result.status === 'success') {
                                  console.log('checker 2');
                                    //console.log('Order processed successfully. Order ID: ' + result.order_id);
                                    // Optionally, redirect the user to a success page or show a success message
                                    //$('#successMessage').html('Order successfully placed! Order ID: ' + result.order_id);

                                    // Optionally clear the selection
                                    selectedItems = [];
                                   // $('.product-checkbox').prop('checked', false);
                                    window.location.href = 'customer.php?form=orders&page=orders';
                                } else {
                                    alert('Error processing order: ' + result.message);
                                }
                            },
                            error: function() {
                                alert('Error processing the order.');
                            }
                        });

                       // window.location.href = "cart/checkout.php?total=" + encodeURIComponent(totalPrice) + "&cart_ids=" + encodeURIComponent(JSON.stringify(selectedItems));
                      //window.location.href = 'cart/checkout.php?cart_ids=' + encodeURIComponent(JSON.stringify(selectedItems));
                    //if true then proceed to checkout getting the quantity, price, product id, cart_id, but can be get using the sum total + and by fetching the cart infos
                    } else {
                        alert('Please select a variant for all items.');
                    }
                },
                error: function() {
                    alert('Error checking variants.');
                }
            });
        } else {
            $('#selectedItems').html('No items selected.');
        }
    });
});

</script>


<!-- cart js -->
<script src="../../assets/js/ajax_cart.js"></script>
<script src="../../assets/js/ajax_cart_table.js"></script>

  <script type="text/javascript">
  $(document).ready( function () {
   $('#cartTable').DataTable({
      "scrollY": "460px",
      "scrollCollapse": true,
  });
  } );
  </script>

  </body>
  </html>
