<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <style>
    .content-dash {
      font-family: 'Work Sans', sans-serif;
    }

    .animation-container {
      width: 751.36px;
      height: 273.98px;
      box-shadow: 1px 4px 4px rgba(0, 0, 0, 0.25);
      border-radius: 20px;
      margin-top: 30px;
      margin-left: 30px;
      overflow: hidden;
      position: relative;
    }

    .animation {
      width: 751.36px;
      height: 273.98px;
      box-shadow: 1px 4px 4px rgba(0, 0, 0, 0.25);
      border-radius: 20px;

    }

    .tagline-overlay {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: white;
      font-size: 21px;
      font-weight: bold;
      text-align: center;
      text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
    }

    #greetings {
      margin-top: 20px;
    }

    .welcome-panel {
      margin-left: 30px;
      font-size: 32px;
    }

    .greetings-user {
      margin-left: 30px;
      font-size: 18px;
      font-weight: lighter;
      color: #757575;
    }

    .welcome-text-red {
      color: #D52121;
    }

    .MetricCard {
      height: 273.98px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 20px;
      background: #D52121;
      box-shadow: 0px 4px 30px rgba(46, 45, 116, 0.05);
      border-radius: 20px;
      color: #FFFFFF;
      position: relative;
      overflow: hidden;
      margin-top: 30px;
    }

    .MetricCard .Ornament {
      position: absolute;
      top: -80px;
      right: -50px;
      width: 300px;
      height: 300px;
      border-radius: 50%;
      border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .MetricCard .Ornament2 {
      position: absolute;
      top: -100px;
      right: -70px;
      width: 400px;
      height: 380px;
      border-radius: 50%;
      border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .MetricCard .Ornament3 {
      position: absolute;
      top: -60px;
      right: -30px;
      width: 200px;
      height: 200px;
      border-radius: 50%;
      border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .MetricCard .SquareIconBadge {
      width: 36px;
      height: 36px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 8px;
      display: flex;
      justify-content: center;
      align-items: center;
      margin-bottom: 16px;
    }

    .MetricCard .SquareIconBadge i {
      color: #FFFFFF;
    }

    .MetricCard .Body {
      display: flex;
      flex-direction: column;
      gap: 8px;
      text-align: center;
    }

    .MetricCard .Text {
      font-size: 16px;
      font-weight: 550;
      color: white;
    }

    .MetricCard .Numbers {
      font-size: 28px;
      font-weight: 600;
    }

    .MetricCard2 {
      height: 301px;
      width: 400px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 20px;
      background: #D52121;
      box-shadow: 0px 4px 30px rgba(46, 45, 116, 0.05);
      border-radius: 20px;
      color: #FFFFFF;
      position: relative;
      overflow: hidden;
      margin-top: 85px;
      margin-left: 30px;
    }

    .MetricCard2 .Ornament12 {
      position: absolute;
      top: -80px;
      right: -50px;
      width: 300px;
      height: 300px;
      border-radius: 50%;
      border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .MetricCard2 .Ornament22 {
      position: absolute;
      top: -100px;
      right: -70px;
      width: 400px;
      height: 380px;
      border-radius: 50%;
      border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .MetricCard2 .Ornament32 {
      position: absolute;
      top: -60px;
      right: -30px;
      width: 200px;
      height: 200px;
      border-radius: 50%;
      border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .MetricCard2 .SquareIconBadge2 {
      width: 36px;
      height: 36px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 8px;
      display: flex;
      justify-content: center;
      align-items: center;
      margin-bottom: 16px;
    }

    .MetricCard2 .SquareIconBadge i {
      color: #FFFFFF;
    }

    .MetricCard2 .Body2 {
      display: flex;
      flex-direction: column;
      gap: 8px;
      text-align: center;
    }

    .MetricCard2 .Text2 {
      font-size: 16px;
      font-weight: 550;
      color: white;
    }

    .MetricCard2 .Numbers2 {
      font-size: 28px;
      font-weight: 600;
    }


    .ProductCardContainer {
      display: flex;
      justify-content: center;
      gap: 50px;
      margin: 20px 0;
    }

    .ProductCard {
      text-align: center;
    }


    .ProductCard .ProductImageContainer {
      width: 223px;
      height: 301px;
      background: #F8F8F8;
      border: 1px solid black;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .ProductCard img {
      width: 194px;
      height: 227px;
    }

    .ProductCard .ProductName {
      color: #333333;
      font-size: 18px;
      font-weight: 500;
      margin-bottom: 10px;
    }

    .top3 {
      margin-left: 20px;
      margin-top: 20px;
      text-align: center;
      color: #d52121
    }
  </style>
</head>

<body class="bg-light">
  <div class="content-dash">
    <div id="greetings" class="text-center py-4">
      <h1 class="fw-bold">
        Welcome to <span class="text-danger">MJ Beauty</span> Admin Panel
      </h1>
      <p class="text-muted">Hello, Admin!</p>
    </div>

    <div class="container my-5">
      <div class="animation-container mx-auto">
        <img class="animation" src="dashboard/product_animation.gif" alt="Product Animation Image">
        <div class="tagline-overlay">Empowering Beauty, Inside and Out.</div>
      </div>
    </div>

<?php

$stmtLowStock ="SELECT COUNT(*) AS total_low_stock_count, SUM(product_stock) AS total_low_stock_sum FROM products_price WHERE product_stock < 15;";
$stmtLowStockExe = $con->query($stmtLowStock);
$result1 = $stmtLowStockExe->fetch_assoc();


$stmtPending ="SELECT COUNT(*) AS total_pending_orders FROM orders WHERE order_status = 'Order Confirmed';";
$stmtPendingExe = $con->query($stmtPending);
$result2 = $stmtPendingExe->fetch_assoc();


?>

    <div class="container mt-4">
      <div class="row justify-content-center">
        <div class="col-lg-4 mb-4">
          <div class="MetricCard">
            <div class="Ornament"></div>
            <div class="Ornament2"></div>
            <div class="Ornament3"></div>
            <div class="SquareIconBadge">
              <i class="fa-solid fa-clock"></i>
            </div>
            <div class="Body">
              <div class="Text">Pending Orders</div>
              <div class="Numbers"><?php echo $result2['total_pending_orders']; ?></div>
            </div>
          </div>
        </div>

        <div class="col-lg-4 mb-4">
          <div class="MetricCard">
            <div class="Ornament"></div>
            <div class="Ornament2"></div>
            <div class="Ornament3"></div>
            <div class="SquareIconBadge">
              <i class="fa-solid fa-arrow-trend-down"></i>
            </div>
            <div class="Body">
              <div class="Text">Low Stocks</div>
              <div class="Numbers"><?php echo $result1['total_low_stock_count']; ?></div>
            </div>
          </div>
        </div>
      </div>
    </div>


<!--
    <h5 class="top3">Top 3 Highest-Selling Products</h5>
    <div class="ProductCardContainer">

      <div class="ProductCard">
        <div class="ProductImageContainer">
          <img src="" alt="Lipstick #1">
        </div>
        <div class="ProductName">Lipstick #1</div>
      </div>

      <div class="ProductCard">
        <div class="ProductImageContainer">
          <img src="" alt="Lipstick #2">
        </div>
        <div class="ProductName">Lipstick #2</div>
      </div>

      <div class="ProductCard">
        <div class="ProductImageContainer">
          <img src="me" alt="Blush #3">
        </div>
        <div class="ProductName">Blush #3</div>
      </div>

    </div>
-->




    <h5 class="top3">Top 3 Highest-Selling Products</h5>
    <div class="ProductCardContainer">
        <?php
        $topProductsQuery = "
            SELECT
                products.product_id,
                products.product_name,
                products_image.product_image_name,
                SUM(order_details.product_quantity) AS total_quantity
            FROM products
            INNER JOIN products_image
                ON products.product_id = products_image.product_id
            INNER JOIN order_details
                ON products.product_id = order_details.product_id
            INNER JOIN payments
                ON order_details.order_id = payments.order_id
            WHERE payments.payment_status = 'approved'
            GROUP BY
                products.product_id,
                products.product_name,
                products_image.product_image_name
            ORDER BY total_quantity DESC
            LIMIT 3;";

        $topProductsTable = $con->query($topProductsQuery);
        if ($topProductsTable->num_rows > 0) {
            while ($row = $topProductsTable->fetch_assoc()) {
                echo '
                <div class="ProductCard">
                    <div class="ProductImageContainer">
                        <img src="../../images/' . htmlspecialchars($row['product_image_name']) . '" alt="' . htmlspecialchars($row['product_name']) . '">
                    </div>
                    <div class="ProductName">' . htmlspecialchars($row['product_name']) . '</div>
                </div>';
            }
        } else {
            echo '<p>No products available.</p>';
        }
        ?>
    </div>







  </div>
</body>
