<?php

include('../../config/connection.php');
include('order_functions.php');


echo $order_id =  $_SESSION['order_manage_id'];

$fetched_order_info = orderInfoFetch($order_id);

$fetched_order = orderFetch($order_id);

if(isset($_POST['button_update'])){
$order_status_change = $_POST['order_status'];
$order_track = $_POST['order_track'];
orderStatusChange($order_status_change, $order_track, $order_id);
}

$tbl='';
$orderQuery = "SELECT order_details.*, products.product_name 
FROM order_details 
INNER JOIN 
products
ON 
order_details.product_id = products.product_id
WHERE order_id = '$order_id'";
$orderTable = $con->query($orderQuery);
if($orderTable->num_rows > 0){
    while($row = $orderTable->fetch_assoc()){

        $tbl.='<td align="center">'.$row['order_detail_id'].'</td>';
        $tbl.='<td align="center">'.$row['order_id'].'</td>';
        $tbl.='<td align="center">'.$row['product_name'].'</td>';
        $tbl.='<td align="center">'.$row['product_quantity'].'</td>';
        $tbl.='<td align="center">'.$row['product_price'].'</td>';
        $tbl.='<td align="center">'.$row['product_variant'].'</td>';
        $tbl.='<td align="center">'.$row['created_at'].'</td>';

   // $tbl.='<td align="center">';
       // $tbl.='<form action="/beautyshop/main/admin/admin.php?page=orders_detail" method="post">';
            //$tbl.='<button type="submit" name="tbl_edit_btn" class="btn btn-warning" name="editBtn"><i class="fa fa-edit"></i></button>';
         //   $tbl.='</form>';
     //$tbl.='</td>';
   $tbl.='</tr>';
}}
?>


<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
  .content-orders {
    font-family: 'Work Sans', sans-serif;
    background-color: #f8f9fa;
    padding: 20px;
  }

    .form-header {
      font-size: 30px;
      margin-bottom: 40px;
      color: #D52121;
    }

    .form-container {
      display: flex;
      gap: 20px;
    }

    .form-box {
      flex: 1;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      overflow-y: auto;
    }

    .table-box {
      flex: 1.2;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .btn-update {
      background-color: #D52121;
      color: white;
      border-radius: 8px;
      padding: 10px;
      width: 100%;
      margin-top: 20px;
    }

    .btn-update:hover {
      background-color: #b71b1b;
    }

    .btn-cancel {
      width: 105px;
      height: 40px;
      padding: 10px;
      background: white;
      border: 1px solid black;
      border-radius: 8px;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 8px;
      font-size: 15px;
      color: #333333;
      font-weight: 500;
      text-decoration: none;
    }

    .btn-cancel:hover {
      background: #f0f0f0;
    }

    input.form-control,
    textarea.form-control,
    select.form-select {
      background-color: #f9f9fc;
    }


    table {
      font-size: 14px;
      width: 100%;
    }

    th, td {
      text-align: center;
      vertical-align: middle;
    }

    @media (max-width: 768px) {
      .form-container {
        flex-direction: column;
      }
    }
  </style>
</head>
<body class="bg-light">
  <div class="content-orders">
    <div class="form-header">Order Details</div>
    <div class="form-container">

      <div class="form-box">
        
          <h5>Order #<?php echo $fetched_order['order_id']; ?> Details</h5>
          <div class="mb-3">
            <label for="date_created" class="form-label">Date Created:</label>
            <input type="text" id="date_created" name="date_created" class="form-control" value="<?php echo $fetched_order['created_at']; ?>" readonly>
          </div>
          <div class="mb-3">
            <label for="time_created" class="form-label">Date Updated:</label>
            <input type="text" id="time_created" name="time_created" class="form-control" value="<?php echo $fetched_order['updated_at']; ?>" readonly>
          </div>
          <form method="POST" action="">
    <div class="mb-3">
        <label for="status" class="form-label">Status:</label>
        <select id="status" name="order_status" class="form-select" onchange="showExtraTextBox()">
            <option value="Order Confirmed" <?= $fetched_order['order_status'] === 'Order Confirmed' ? 'selected' : ''; ?>>Order Confirmed</option>
            <option value="Completed" <?= $fetched_order['order_status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
            <option value="Cancelled" <?= $fetched_order['order_status'] === 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
            <option value="On hold" <?= $fetched_order['order_status'] === 'On hold' ? 'selected' : ''; ?>>On Hold</option>
            <option value="Requesting cancellation" <?= $fetched_order['order_status'] === 'Requesting cancellation' ? 'selected' : ''; ?>>Requesting Cancellation</option>
            <option value="Processing" <?= $fetched_order['order_status'] === 'Processing' ? 'selected' : ''; ?>>Processing</option>
            <option value="Ready to ship" <?= $fetched_order['order_status'] === 'Ready to ship' ? 'selected' : ''; ?>>Ready to Ship</option>
            <option value="Shipping" <?= $fetched_order['order_status'] === 'Shipping' ? 'selected' : ''; ?>>Shipped</option>
            <option value="Order Received" <?= $fetched_order['order_status'] === 'Order Received' ? 'selected' : ''; ?>>Order Received</option>
        </select>
    </div>

    <!-- Customer Information and other fields -->

    <h5>Shipping Information</h5>
    <div class="mb-3">
        <label for="shipping_address" class="form-label">Shipping Address:</label>
        <textarea id="shipping_address" name="shipping_address" class="form-control" rows="3" readonly>
            <?php echo $fetched_order_info['country'] ." ". $fetched_order_info['street_address'] . " " . $fetched_order_info['brgy'] . " " . $fetched_order_info['city']; ?>
        </textarea>
    </div>

    <!-- Extra Textbox (Initially hidden) -->
    <div class="mb-3" id="extra_textbox" style="display: none;">
        <label for="extra_info" class="form-label">Extra Information (Shipping):</label>
        <input type="text" id="extra_info" name="order_track" class="form-control" placeholder="Enter extra shipping info" value="<?php echo $fetched_order['order_track']; ?>">
    </div>

    <button type="submit" class="btn btn-update" name="button_update">Update Order</button>
</form>


          
          
         <!-- <a href="orders.php" class="btn btn-secondary btn-cancel mt-2" style="width: 100%; text-align: center;">Cancel</a>-->
      </div>



      <div class="table-box">

        <table class="table table-striped table-hover">
          <thead class="table-dark">
            <tr>
              <th>Order Detail ID</th>
              <th>Order ID</th>
              <th>Product Name</th>
              <th>Quantity</th>
              <th>Price</th>
              <th>Variant</th>
              <th>Date Created</th>
            </tr>
          </thead>
          <tbody>
          <?php echo $tbl; ?>

          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Function to show the extra text box when "Shipping" is selected
    function showExtraTextBox() {
        var status = document.getElementById("status").value; // Get the selected value
        var extraTextBox = document.getElementById("extra_textbox"); // Get the extra text box element

        if (status === "Shipping") {
            extraTextBox.style.display = "block"; // Show the extra text box
        } else {
            extraTextBox.style.display = "none"; // Hide the extra text box
        }
    }

    // Initialize on page load to check if "Shipping" is already selected and extra info exists
    window.onload = function() {
        // Check if "Shipping" is selected and if there is an extra value
        var status = document.getElementById("status").value; // Get selected order status
        var extraTextBox = document.getElementById("extra_textbox");
        
        if (status === "Shipping" && document.getElementById("extra_info").value !== "") {
            extraTextBox.style.display = "block"; // Show the extra text box if value exists
        } else if (status === "Shipping") {
            extraTextBox.style.display = "block"; // Show the extra text box if "Shipping" is selected
        } else {
            extraTextBox.style.display = "none"; // Hide the extra text box if not "Shipping"
        }
    };
</script>
</body>
</html>
