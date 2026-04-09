
    <!--breadcrumbs area start-->
    <div class="breadcrumbs_area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                        <ul>
                            <li><a href='customer.php?form=home&page=home'>home</a></li>
                            <li>Checkout</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--breadcrumbs area end-->

    <!--Checkout page section-->
    <div class="Checkout_section">
        <div class="container">

            <div class="checkout_form">
                <div class="row">
                    <div class="col-lg-6 col-md-6">



<?php 

include('order_functions.php');

if (isset($_POST['payBtn'])) {
  
    session_start();
    $_SESSION['order_id'] = $_POST['tbl_order_id'];

    $order_id = $_POST['tbl_order_id'];
    $checkout_fname = $_POST['checkout_fname'];
    $checkout_sname = $_POST['checkout_sname'];
    $checkout_country = $_POST['checkout_country'];
    $checkout_street_address =$_POST['checkout_street_address'];
    $checkout_brgy = $_POST['checkout_brgy'];
    $checkout_city = $_POST['checkout_city'];
    $checkout_number = $_POST['checkout_number'];
    $checkout_email = $_POST['checkout_email'];
    $checkout_notes = $_POST['checkout_notes'];

$return_val = billingInfo($order_id, $checkout_fname, $checkout_sname, $checkout_country, $checkout_street_address, $checkout_brgy, $checkout_city, $checkout_number, $checkout_email, $checkout_notes );

if ($return_val) {
    try {
        $response = $gateway->purchase(array(
            'amount' => $_POST['tbl_order_total'],
            'currency' => PAYPAL_CURRENCY,
            'returnUrl' => PAYPAL_RETURN_URL,
            'cancelUrl' => PAYPAL_CANCEL_URL,
        ))->send();
  
        if ($response->isRedirect()) {
            $response->redirect(); // this will automatically forward the customer
        } else {
            // not successful
            echo $response->getMessage();
        }
    } catch(Exception $e) {
        echo $e->getMessage();
    }
} else {
    echo "Failed to insert billing info.";
}


/*
echo $_POST['checkout_fname']; 
echo $_POST['checkout_sname']; 
echo $_POST['checkout_country']; 
echo $_POST['checkout_street_address']; 
echo $_POST['checkout_country']; // Note: This line is a duplicate echo 
echo $_POST['checkout_city']; 
echo $_POST['checkout_number']; 
echo $_POST['checkout_notes'];
echo $_POST['tbl_order_id'];
echo $_POST['tbl_order_total'];
*/

    //unset($_SESSION['order_id']);

    /*
    try {
        $response = $gateway->purchase(array(
            'amount' => $_POST['tbl_order_total'],
            'currency' => PAYPAL_CURRENCY,
            'returnUrl' => PAYPAL_RETURN_URL,
            'cancelUrl' => PAYPAL_CANCEL_URL,
        ))->send();
  
        if ($response->isRedirect()) {
            $response->redirect(); // this will automatically forward the customer
        } else {
            // not successful
            echo $response->getMessage();
        }
    } catch(Exception $e) {
        echo $e->getMessage();
    }
  
 */
}

?>


                    </div>
                    <div class="col-lg-6 col-md-6">


<?php

 $order_id = $_SESSION['order_id'];

$tbl='';

    //include("../../../config/connection.php");
    $orderQuery = "SELECT *
    FROM order_details
    WHERE order_id = $order_id";
    $orderTable = $con->query($orderQuery);
          if($orderTable->num_rows > 0){
          while($row = $orderTable->fetch_assoc()){

    $tbl .='<tr>';
    $tbl .='<td>'.$row['product_id'].'<strong> ×'.$row['product_quantity'].'</strong></td>';
    $total = $row['product_price'] * $row['product_quantity'];
    
    $tbl .='<td>₱'.number_format($total, 2, '.', '').'</td>';


      ///  $created_date = $row['created_at'];
      //  $timestamp_create= strtotime($created_date);
    //    $formatted_created_date = date('M d, Y, g:i A', $timestamp_create);
    //    $tbl.='<td align="center">'.$formatted_created_date.'</td>';
   $tbl.='</tr>';
}}

$tbl2='';
$orderQuery = "SELECT * FROM orders
WHERE order_id = $order_id";
$orderTable = $con->query($orderQuery);
      if($orderTable->num_rows > 0){
      while($row = $orderTable->fetch_assoc()){
    $order_total = $row['order_total'];
    $tbl2.= '<td><strong>₱'.$order_total.'</strong></td>';


    $tbl2.='<form  method="post">';
        $tbl2.='<input type="hidden" name="tbl_order_id" value="'.$row['order_id'].'">';
        $tbl2.='<input type="hidden" name="tbl_user_id" value="'.$row['user_id'].'">';
        $tbl2.='<input type="hidden" name="tbl_order_total" value="'.$row['order_total'].'">';
     $tbl2.='</form>';

  }
}
?>



                            <form method="post">
                            <h3>Billing Details</h3>
                            <div class="row">

                                <div class="col-lg-6 mb-20">
                                    <label>First Name <span>*</span></label>
                                    <input type="text" name="checkout_fname" required pattern="[A-Za-z\s]{2,}" title="Please enter at least 2 alphabetic characters.">
                                </div>
                                <div class="col-lg-6 mb-20">
                                    <label>Last Name <span>*</span></label>
                                    <input type="text" name="checkout_sname" required pattern="[A-Za-z\s]{2,}" title="Please enter at least 2 alphabetic characters.">
                                </div>
                                <div class="col-12 mb-20">
                                    <label for="country">Country <span>*</span></label>
                                    <select class="select_option" name="checkout_country" id="country" required>
                                        <option value="Philippines">Philippines</option>
                                    </select>
                                </div>

                                <div class="col-12 mb-20">
                                    <label>Street address <span>*</span></label>
                                    <input placeholder="House number and street name" type="text" name="checkout_street_address" required minlength="5" title="Enter a valid street address.">
                                </div>
                                <div class="col-12 mb-20">
                                    <label>Barangay <span>*</span></label>
                                    <input placeholder="Barangay number " type="text" name="checkout_brgy" required minlength="1" title="Enter your Barangay.">
                                </div>
                                <div class="col-12 mb-20">
                                    <label>City <span>*</span></label>
                                    <input type="text" name="checkout_city" required pattern="[A-Za-z\s]{2,}" title="Please enter a valid city name.">
                                </div>

                                <div class="col-lg-6 mb-20">
                                    <label>Phone<span>*</span></label>
                                    <input type="number" name="checkout_number" required pattern="^(\+63|0)?\d{10}$" title="Enter a valid phone number. E.g., 09171234567 or +639171234567">

                                </div>
                                <div class="col-lg-6 mb-20">
                                    <label> Email Address <span>*</span></label>
                                    <input type="email" name="checkout_email" required>
                                </div>
                               
                                <div class="col-12">
                                    <div class="order-notes">
                                        <label for="order_note">Order Notes</label>
                                        <textarea id="order_note" name="checkout_notes"
                                            maxlength="500"
                                            placeholder="Notes about your order, e.g. special instructions." ></textarea>
                                    </div>
                                </div>
                            </div>
                            

                            <h3>Your order</h3>
                            <div class="order_table table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                       <?php echo $tbl; ?>
                                    </tbody>

                                    <tfoot>
                                        <tr>
                                            <th>Cart Subtotal</th>
                                            <?php echo $tbl2; ?>
                                        </tr>
                                       <!-- <tr>
                                            <th>Shipping</th>
                                            <td><strong>₱255.00</strong></td>
                                        </tr>
                                        <tr class="order_total">
                                            <th>Order Total</th>
                                            <td><strong>₱220.00</strong></td>
                                        </tr> -->
                                    </tfoot>
                                </table>
                            </div>
                            <div class="payment_method">
                                <div class="panel-default">


                                    <label for="payment_defult" data-bs-toggle="collapse" data-bs-target="#collapsedefult"
                                        aria-controls="collapsedefult"><img src="assets/img/icon/papyel.png"
                                            alt=""></label>


                                </div>
                                
                                <div class="order_button">
                                    <button type="submit" name="payBtn">Proceed to PayPal</button>
                                </div>
                                </form>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--Checkout page section end-->


