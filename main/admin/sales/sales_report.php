<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css" rel="stylesheet">
  <style>
    .content-sales {
      font-family: 'Work Sans', sans-serif;
    }

    .header {
      margin-left: 20px;
      font-size: 32px;
      margin-top: 20px;
    }

    .StatisticCardContainer {
      display: flex;
      gap: 24px;
      margin-bottom: 20px;
      flex-wrap: wrap;
      margin-top: 40px;
      margin-left: 30px;
    }

    .StatisticCard {
      flex: 1;
      padding: 20px;
      background: #1D1F2C;
      box-shadow: 0px 4px 30px rgba(46, 45, 116, 0.05);
      border-radius: 12px;
      color: #FFFFFF;
      position: relative;
      overflow: hidden;
    }

    .StatisticCard.red {
      background: #D52121;
    }

    .StatisticCard .Ornament {
      position: absolute;
      top: -80px;
      right: -160px;
      width: 300px;
      height: 300px;
      border-radius: 50%;
      border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .StatisticCard .Ornament2 {
      position: absolute;
      top: -80px;
      right: -200px;
      width: 300px;
      height: 300px;
      border-radius: 50%;
      border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .StatisticCard .Ornament3 {
      position: absolute;
      top: -80px;
      right: -240px;
      width: 300px;
      height: 300px;
      border-radius: 50%;
      border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .StatisticCard .SquareIconBadge {
      width: 36px;
      height: 36px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 8px;
      display: flex;
      justify-content: center;
      align-items: center;
      margin-bottom: 16px;
    }

    .StatisticCard .Body {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .StatisticCard .Text {
      font-size: 16px;
      font-weight: 500;
      color: rgba(255, 255, 255, 0.75);
    }

    .StatisticCard .Numbers {
      font-size: 28px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .StatisticCard .Label {
      font-size: 12px;
      font-weight: 600;
      background: rgba(255, 255, 255, 0.15);
      padding: 4px 8px;
      border-radius: 4px;
    }

    .RecentCustomers,
    .TopProducts {
      background: #FFFFFF;
      box-shadow: 0px 4px 30px rgba(46, 45, 116, 0.1);
      border-radius: 12px;
      padding: 20px;
      width: 100%;
      margin-left: 30px;
      margin-top: 20px;
    }

    .RecentCustomers h3,
    .TopProducts h3 {
      font-size: 24px;
      margin-bottom: 20px;
      font-weight: 600;
    }

    .RecentCustomers table,
    .TopProducts table {
      width: 100%;
      border-collapse: collapse;
    }

    .RecentCustomers table thead,
    .TopProducts table thead {
      background: #1D1F2C;
      color: #FFFFFF;
    }

    .RecentCustomers table th,
    .TopProducts table th,
    .RecentCustomers table td,
    .TopProducts table td {
      padding: 10px;
      text-align: left;
    }

    .RecentCustomers table tbody tr:nth-child(even),
    .TopProducts table tbody tr:nth-child(even) {
      background: #F5F5F5;
    }

    .tables-container {
      display: flex;
      gap: 5px;
      flex-wrap: wrap;
    }

    .tables-container > div {
      flex: 1;
    }

    .Sales {
      margin-left: 20px;
      margin-top: 50px;
    }

    .Sales table thead {
      background-color: #0d6efd;
      color: white;
    }

    .btn-export {
      background-color: #D52121;
      color: white;
      width: 105px;
      height: 40px;
      padding: 10px;
      border: none;
      justify-content: center;
      border-radius: 8px;
      font-size: 16px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .btn-export:hover {
      background-color: #b71b1b;
    }
  </style>
</head>
<body class="bg-light">
  <div class="content-sales">
    <div class="header">Sales Report</div>

    <div class="StatisticCardContainer">


<?php

$stmtTotalRevenue = "SELECT SUM(amount) AS total_revenue FROM payments;";
$stmtTotalRevenueExe = $con->query($stmtTotalRevenue);
$result1 = $stmtTotalRevenueExe->fetch_assoc();


$stmtTotalOrders ="SELECT COUNT(*) AS total_orders FROM orders WHERE order_status != 'Cancelled';";
$stmtTotalOrderskExe = $con->query($stmtTotalOrders);
$result2 = $stmtTotalOrderskExe->fetch_assoc();


$stmtTotalCustomers = "SELECT COUNT(*) AS total_customers FROM users WHERE access = 'customer';";
$stmtTotalCustomersExe = $con->query($stmtTotalCustomers);
$result3 = $stmtTotalCustomersExe->fetch_assoc();

$stmtTotalProducts = "SELECT COUNT(*) AS total_products FROM products WHERE product_status = '1';";
$stmtTotalProductsExe = $con->query($stmtTotalProducts);
$result4 = $stmtTotalProductsExe->fetch_assoc();



?>
      <div class="StatisticCard">
        <div class="Ornament"></div>
        <div class="Ornament2"></div>
        <div class="Ornament3"></div>
        <div class="SquareIconBadge">
        <i class="fa-solid fa-money-bill"></i>
        </div>
        <div class="Body">
          <div class="Text">Total Revenue</div>
          <div class="Numbers">₱<?php echo $result1['total_revenue']?></div>
        </div>
      </div>


      <div class="StatisticCard red">
        <div class="Ornament"></div>
        <div class="Ornament2"></div>
        <div class="Ornament3"></div>
        <div class="SquareIconBadge">
          <i class="fa-solid fa-box"></i>
        </div>
        <div class="Body">
          <div class="Text">Total Orders</div>
          <div class="Numbers"><?php echo $result2['total_orders']  ?></div>
        </div>
      </div>


      <div class="StatisticCard">
        <div class="Ornament"></div>
        <div class="Ornament2"></div>
        <div class="Ornament3"></div>
        <div class="SquareIconBadge">
          <i class="fa-solid fa-users"></i>
        </div>
        <div class="Body">
          <div class="Text">Total Customers</div>
          <div class="Numbers"><?php echo $result3['total_customers']?></div>
        </div>
      </div>


      <div class="StatisticCard red">
        <div class="Ornament"></div>
        <div class="Ornament2"></div>
        <div class="Ornament3"></div>
        <div class="SquareIconBadge">
          <i class="fa-solid fa-cart-shopping"></i>
        </div>
        <div class="Body">
          <div class="Text">Total Products</div>
          <div class="Numbers"><?php echo $result4['total_products'] ?></div>
        </div>
      </div>
    </div>

    <div class="tables-container">


<?php
  $tbl1='';
  $spenderQuery = "SELECT
    users.user_name,
    COUNT(orders.order_id) AS total_orders,
    SUM(orders.order_total) AS total_order_amount
    FROM users
    JOIN orders
    ON users.user_id = orders.user_id
    WHERE orders.order_status = 'Completed'
    GROUP BY users.user_name
    LIMIT 5;";
  $spenderTable = $con->query($spenderQuery);
  if($spenderTable->num_rows > 0){
      while($row = $spenderTable->fetch_assoc()){
      $tbl1.='<tr>';
          $tbl1.='<td align="center">'.$row['user_name'].'</td>';
          $tbl1.='<td align="center">'.$row['total_orders'].'</td>';
          $tbl1.='<td align="center">₱'.$row['total_order_amount'].'</td>';
     $tbl1.='</tr>';
  }
}

?>


  <div class="RecentCustomers">
    <h3>Customers with Most Purchases</h3>
    <table>
      <thead>
        <tr>
          <th>Name</th>
          <th>Total Purchases</th>
          <th>Total Amount Spent</th>
        </tr>
      </thead>
      <tbody>

        <?php echo $tbl1; ?>

      </tbody>
    </table>
  </div>

  <?php

  $tbl2='';
  $topProductsQuery = "SELECT
        products.product_id,
        products.product_name,
        categories_main.category_name AS main_category_name,
        categories_sub.category_name AS sub_category_name,
        SUM(order_details.product_quantity) AS total_quantity,
        SUM(order_details.product_quantity * order_details.product_price) AS total_price_spent
    FROM products
    INNER JOIN categories_sub
        ON products.sub_category = categories_sub.sub_category_id
    INNER JOIN categories_main
        ON categories_sub.main_category_id = categories_main.main_category_id
    INNER JOIN order_details
        ON products.product_id = order_details.product_id
    INNER JOIN payments
        ON order_details.order_id = payments.order_id
    WHERE payments.payment_status = 'approved'
    GROUP BY
        products.product_id,
        products.product_name,
        main_category_name,
        sub_category_name
    LIMIT 5;";
  $topProductsTable = $con->query($topProductsQuery);
  if($topProductsTable->num_rows > 0){
      while($row = $topProductsTable->fetch_assoc()){
        $tbl2.='<tr>';
          $tbl2.='<td align="center">'.$row['product_id'].'</td>';
          $tbl2.='<td align="center">'.$row['product_name'].'</td>';
          $tbl2.='<td align="center">'.$row['main_category_name'].'</td>';
          $tbl2.='<td align="center">'.$row['sub_category_name'].'</td>';
          $tbl2.='<td align="center">'.$row['total_quantity'].'</td>';
          $tbl2.='<td align="center">₱'.$row['total_price_spent'].'</td>';
     $tbl2.='</tr>';
  }
  }


    ?>

  <div class="TopProducts">
    <h3>Popular Orders</h3>
    <table>
      <thead>
        <tr>
          <th>Product Id</th>
          <th>Product Name</th>
          <th>Main Category</th>
          <th>Sub Category</th>
          <th>Quantity</th>
          <th>Total Revenue</th>
        </tr>
      </thead>
      <tbody>

        <?php echo $tbl2; ?>

      </tbody>
    </table>
  </div>
</div>


<?php

$tbl3='';
  $saleReportQuery = "SELECT
    orders.order_id,
    orders.user_id,
    orders.order_status,
    orders.created_at AS order_date,
    orders.order_total AS order_total
FROM orders
WHERE orders.order_status != 'Order Confirmed'
GROUP BY orders.order_id
ORDER BY orders.created_at DESC;";
  $saleReportTable = $con->query($saleReportQuery);
  if($saleReportTable->num_rows > 0){
    $value = 1;
      while($row = $saleReportTable->fetch_assoc()){
        $tbl3.='<tr>';
          $tbl3.='<td align="center">'. $value .'</td>';
          $tbl3.='<td align="center">'.$row['order_id'].'</td>';
          $tbl3.='<td align="center">'.$row['user_id'].'</td>';
          $tbl3.='<td align="center">'.$row['order_status'].'</td>';
          $tbl3.='<td align="center">'.$row['order_date'].'</td>';
          $tbl3.='<td align="center">₱'.$row['order_total'].'</td>';
     $tbl3.='</tr>';
     $value++;
  }
  }
?>

<div class="container my-4">
    <div class="Sales">
    <table id="recordsTable" class="display table table-striped">
      <thead>
        <tr>
          <th>#</th>
          <th>Order Id</th>
          <th>User Id</th>
          <th>Order Status</th>
          <th>Order Date</th>
          <th>Order Total</th>
        </tr>
      </thead>
      <tbody>

      <?php echo $tbl3; ?>

      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-between align-items-center mb-3 mt-2 ms-4">
  <button class="btn-export">
    <?php $href = "sales/sales_fpdf.php" ?>
    <span href="<?php echo $href; ?>" onclick="window.open('<?php echo $href; ?>', '_blank'); return false;">Export</span>
  </button>

  </div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
  <script>
    $(document).ready(function () {
      $('#recordsTable').DataTable({
        "paging": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "responsive": true
      });
    });
  </script>

</body>
</html>
