<?php

if (isset($_POST['action']) && $_POST['action'] == 'add_to_cart_variant') {
      session_start();
      include('../../config/connection.php');
      $user_id = $_SESSION['user_id'] ?? 0;
      $product_id = $_POST['product_id'];
      $product_name = $_POST['product_name'];
      $product_quantity = $_POST['product_quantity'];
      $product_price = $_POST['product_price'];
      $stock_id = $_POST['stock_id'];
      $product_shade = $_POST['product_disp_shade'];

      $checkCartQuery = "SELECT * FROM users_cart WHERE user_id = '$user_id' AND product_id = '$product_id'";
      $checkCartResult = $con->query($checkCartQuery);

      if ($checkCartResult->num_rows > 0) {
        $updateQuery = "UPDATE users_cart SET quantity = quantity + $product_quantity WHERE user_id = '$user_id' AND product_id = '$product_id'";
        if ($con->query($updateQuery) === TRUE) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'failed']);
        }}
        else{
          if($user_id !== 0){
            $cartQuery = "INSERT INTO users_cart (user_id, product_id, quantity, variant, cart_price, created_at) VALUES ($user_id, $product_id, $product_quantity, '$product_shade', $product_price, NOW());";
            $cartQuery = $con->query($cartQuery);
            echo json_encode(['status' => 'success']);
          }else{
            echo json_encode(['status' => 'failed', 'message' => 'no user']);
          }

            }

        }

?>
