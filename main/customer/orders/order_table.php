<?php
//session_start();

include('order_functions.php');

//if(isset($_POST['payBtn'])){
//$order_id = $_POST['tbl_order_id'];
//$order_total = $_POST['tbl_user_id'];
//$user_id = $_POST['tbl_order_total'];

if (isset($_POST['payBtn2222'])) {
  
  session_start();
  $_SESSION['order_id'] = $_POST['tbl_order_id'];
  //unset($_SESSION['order_id']);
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
}


if (isset($_POST['payBtn'])) {
  session_start();
  $_SESSION['order_id'] = $_POST['tbl_order_id'];
  header("Location: customer.php?page=checkout");
}

if (isset($_POST['cancelBtn'])) {
$order_id = $_POST['tbl_order_id'];
orderCancel($order_id);
}

if (isset($_POST['detailsBtn'])) {
$order_id = md5($_POST['tbl_order_id']);
header("Location: customer.php?form=orders&page=orders_detail&odrid=$order_id");
}

redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];

$tbl='';

    include("../../config/connection.php");
    $priceQuery = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY updated_at DESC";
    $priceTable = $con->query($priceQuery);
          if($priceTable->num_rows > 0){
          while($row = $priceTable->fetch_assoc()){
    $tbl.='<tr>';
    $tbl.='<td align="center">'.$row['order_id'].'</td>';
    $tbl.='<td align="center">'.$row['user_id'].'</td>';
    $tbl.='<td align="center">'.$row['order_total'].'</td>';
    $tbl.='<td align="center">'.$row['order_status'].'</td>';
        $created_date = $row['created_at'];
        $timestamp_create= strtotime($created_date);
        $formatted_created_date = date('M d, Y, g:i A', $timestamp_create);
        $tbl.='<td align="center">'.$formatted_created_date.'</td>';
    
  
    $tbl.='<td align="center">';
        $tbl.='<form  method="post">';
            $tbl.='<input type="hidden" name="tbl_order_id" value="'.$row['order_id'].'">';
            $tbl.='<input type="hidden" name="tbl_user_id" value="'.$row['user_id'].'">';
            $tbl.='<input type="hidden" name="tbl_order_total" value="'.$row['order_total'].'">';
            $tbl.='<button type="submit" name="detailsBtn">Order Details</button>';
            if($row['order_status'] == 'Shipping'){
             $tbl .= '<a href="#" class="orderReceivedConfirm" data-id="' . $row['order_id'].'" id="receivedBtn"> | Order Received</a> ';
             //$tbl .= '<a href="'.$row['order_track'].'" class="view" >Track</a>';
             //$tbl .= '<a href="' . $row['order_track'] . '" onclick="window.open(\'' . $row['order_track'] . '\', \'_blank\'); return false;">Track</a>';
            }elseif($row['order_status'] == 'Order Confirmed'){
              $tbl.='<button type="submit" name="payBtn">Pay Now</button>';
              $tbl.='<button type="submit" name="cancelBtn">Cancel Order</button>';
            }
            
         $tbl.='</form>';
     $tbl.='</td>';
   $tbl.='</tr>';
}


}
?>

  <head>
    <meta charset="utf-8">
     <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
     <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
     <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
  </head>
  <body>

    <div class="container">
             <table id="orderTable" class="table table-bordered table-hover">
               <thead>
                 <tr>
                    <th>Order ID</th>
                    <th>User ID</th>
                    <th>Order Total</th>
                    <th>Order Status</th>
                    <th>Date Ordered</th>
                    <th>Modify</th>
                 </tr>
               </thead>
               <tbody>
                   <?php
                    echo $tbl; ?>

               </tbody>
             </table>
        
  </div>

  


  <script src="../../assets/js/ajax_order_table.js"></script>

  <script>
   


</script>

  <script type="text/javascript">
  $(document).ready( function () {
   $('#orderTable').DataTable({
      "scrollY": "460px",
      "scrollCollapse": true,
      "order": [] // Disable default sorting
  });
  } );
  </script>
  </body>
  </html>
