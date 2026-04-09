<?php

include('../../config/connection.php');

$order_id = $_GET['odrid'];

if(isset($_POST['button_review'])){

}

$tbl='';
$orderQuery = "SELECT order_details.*, products.product_name, products.product_id, orders.order_status
FROM order_details 
INNER JOIN 
products
ON 
order_details.product_id = products.product_id

INNER JOIN orders ON order_details.order_id = orders.order_id

WHERE md5(order_details.order_id) = '$order_id'";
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

    $tbl.='<td align="center">';
        if ($row['order_status'] === 'Completed') {
            $tbl .= '<form action="" method="post">';
            $tbl .= '<button type="button" class="review-btn" data-product-id="' . $row['product_id'] . '">Review</button>';
            $tbl .= '</form>';
        } else {
            $tbl .= '<span style="color: gray;">Available if Completed</span>';
        }
     $tbl.='</td>';
   $tbl.='</tr>';
}}
?>

  <head>
    <meta charset="utf-8">
     <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
     <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
     <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
     <style>

.right-aligned {
                  text-align: right;
              }

     </style>
  </head>
  <body>

  <div class="container">

        <table id="orderTable" class="table table-striped table-hover">
          <thead class="table-dark">
            <tr>
              <th>Order Detail ID</th>
              <th>Order ID</th>
              <th>Product Name</th>
              <th>Quantity</th>
              <th>Price</th>
              <th>Variant</th>
              <th>Date Ordered</th>
              <th>Review</th>
            </tr>
          </thead>
          <tbody>
          <?php echo $tbl; ?>

          </tbody>
        </table>
        <div class="right-aligned">
       <?php $href = "orders/invoice.php?odrid=" . $order_id; ?>
       <a href="<?php echo $href; ?>" onclick="window.open('<?php echo $href; ?>', '_blank'); return false;">Invoice</a>
           </div>
      </div>

       
     

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">



  <script src="../../assets/js/ajax_order_table.js"></script>

  <script>
  
</script>


  <script type="text/javascript">
  $(document).ready( function () {
   $('#orderTable').DataTable({
      "scrollY": "460px",
      "scrollCollapse": true,
  });
  } );
  </script>
  </body>
  </html>