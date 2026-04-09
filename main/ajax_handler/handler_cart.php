<?php

if (isset($_POST['action']) && $_POST['action'] == 'add_to_cart') {
    session_start();
    include('../../config/connection.php');

    $user_id = $_SESSION['user_id'] ?? 0;
    $product_id = $_POST['productId'];
    $product_price = $_POST['productPrice'];
    $quantity = 1;
    //print_r($product_id);
    $fetch_one_variant = "SELECT ps.product_id, s.shade_name
                          FROM products_shade ps
                          JOIN shades s ON ps.shade_id = s.shade_id
                          WHERE ps.product_id = '$product_id'
                          LIMIT 1";

    $one_variant_result = $con->query($fetch_one_variant);

    if ($one_variant_result->num_rows > 0) {
        $result = $one_variant_result->fetch_assoc();
        $variant = $result['shade_name'];
    } else {
        echo json_encode(['status' => 'failed', 'message' => 'No variants found']);
        exit;
    }

    $checkCartQuery = "SELECT * FROM users_cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
    $checkCartResult = $con->query($checkCartQuery);

    if ($checkCartResult->num_rows > 0) {
        $updateQuery = "UPDATE users_cart
                        SET quantity = quantity + $quantity
                        WHERE user_id = '$user_id' AND product_id = '$product_id'";
        if ($con->query($updateQuery) === TRUE) {
            echo json_encode(['status' => 'success', 'message' => 'Cart updated']);
        } else {
            echo json_encode(['status' => 'failed', 'message' => 'Failed to update cart']);
        }
    } else {
        if($user_id !== 0){
          $cartQuery = "INSERT INTO users_cart (user_id, product_id, variant, quantity, cart_price, created_at)
                        VALUES ('$user_id', '$product_id', '$variant', '$quantity', '$product_price', NOW())";

          if ($con->query($cartQuery) === TRUE) {
              echo json_encode(['status' => 'success', 'message' => 'Product added to cart']);
          } else {
              echo json_encode(['status' => 'failed', 'message' => 'Failed to add product to cart']);
          }
        }else{
          echo json_encode(['status' => 'failed', 'message' => 'no user']);
        }

    }
}

    if (isset($_POST['action']) && $_POST['action'] == 'verify_cart') {
            session_start();
            include('../../config/connection.php');

            $user_id = $_SESSION['user_id'] ?? 0;
            $priceQuery = "SELECT COUNT(cart_id) as count, SUM(quantity * cart_price) AS counted_price FROM users_cart WHERE user_id = $user_id";
            $priceTable = $con->query($priceQuery);
               if($priceTable->num_rows > 0){
              $row = $priceTable->fetch_assoc();

              $count = $row['count'];
              $total_price = $row['counted_price'];
              echo json_encode([
                'cartNum' => $count,
                'totalPrice' => $total_price
           ]);
               }
     }


     if (isset($_POST['action']) && ($_POST['action'] == 'increment' || $_POST['action'] == 'decrement')) {
      include('../../config/connection.php');
      $cart_id = $_POST['cart_id'];
      $action = $_POST['action'];

     $stmt = $con->prepare('SELECT quantity FROM users_cart WHERE cart_id = ?');
     $stmt->bind_param("s", $cart_id);
     $stmt->execute();
     $result = $stmt->get_result();
     $cart = $result->fetch_assoc();
     $quantity = $cart['quantity'];

     if ($action == 'increment') {
         $quantity++;
     } elseif ($action == 'decrement' && $quantity > 1) {
         $quantity--;
     }

     $stmt = $con->prepare('UPDATE users_cart SET quantity = ? WHERE cart_id = ?');
     $stmt->bind_param("ii", $quantity, $cart_id);
     $stmt->execute();

     echo $quantity;

    }

?>
