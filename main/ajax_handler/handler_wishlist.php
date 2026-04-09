<?php

    if (isset($_POST['action']) && $_POST['action'] == 'add_to_wishlist') {
      session_start();
      include('../../config/connection.php');
      $userlog = false;
      $user_id = $_SESSION['user_id'] ?? 0;
      $product_id = $_POST['product_id'];
      $product_price = $_POST['product_price'];

      //$checkWishlistQuery = "SELECT * FROM users_wishlist WHERE user_id = '$user_id' AND product_id = '$product_id'";
      //$checkWishlistResult = $con->query($checkWishlistQuery);
      $wishlist_exists = false;

      $checkWishlistQuery = $con->prepare("SELECT * FROM users_wishlist WHERE user_id = ? AND product_id = ?");
      $checkWishlistQuery->bind_param("ii", $user_id, $product_id);
      $checkWishlistQuery->execute();
      $checkWishlistResult = $checkWishlistQuery->get_result();

      if ($checkWishlistResult->num_rows > 0) {
        $wishlist_exists = true;
          // echo json_encode(['status' => 'exists']);
            //exit;
        }else{
                if($user_id !== 0){
                  $wishlistQuery = "INSERT INTO users_wishlist (user_id, product_id, wishlist_price, created_at) VALUES ($user_id, $product_id, $product_price, NOW());";
                  $wishlistQueryResult = $con->query($wishlistQuery);
                  //echo json_encode(['status' => 'success']);
                  $userlog = true;
                }else{
                  $userlog = false;
                }
            }


          if($wishlist_exists === true){
            echo json_encode(['status' => 'exists']);
            exit;
          }else if(!$userlog){
              echo json_encode(['status' => 'noUser']);
              exit;
          }else if($wishlist_exists === false){

            echo json_encode(['status' => 'success']);
            exit;
          }
            }


      if (isset($_POST['action']) && $_POST['action'] == 'exists_then_add_cart') {
              session_start();
              include('../../config/connection.php');
              $user_id = $_SESSION['user_id'] ?? 0;
              $product_id = $_POST['product_id'];
              $product_price = $_POST['product_price'];
              $quantity = 1;



              $fetch_one_variant = "SELECT products_shade.product_id, shades.shade_name
                          FROM products_shade
                          JOIN shades ON products_shade.shade_id = shades.shade_id
                          WHERE products_shade.product_id = '$product_id'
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
                $updateQuery = "UPDATE users_cart SET quantity = quantity + $quantity WHERE user_id = '$user_id' AND product_id = '$product_id'";
                if ($con->query($updateQuery) === TRUE) {
                    echo json_encode(['status' => 'success']);
                } else {
                    echo json_encode(['status' => 'failed']);
                }}else{
                    $updateCartQuery = "INSERT INTO users_cart (user_id, product_id, variant, quantity, cart_price, created_at)
                      VALUES ('$user_id', '$product_id', '$variant', '$quantity', '$product_price', NOW())";
                    if ($con->query($updateCartQuery) === TRUE) {
                        echo json_encode(['status' => 'success']);
                    } else {
                        echo json_encode(['status' => 'failed']);
                        }
                }
            }

    if (isset($_POST['action']) && $_POST['action'] == 'verify_wishlist') {
            session_start();
            include('../../config/connection.php');
            $user_id = $_SESSION['user_id'] ?? 0;
            $countQuery = "SELECT COUNT(wishlist_id) as wishCount FROM users_wishlist WHERE user_id = $user_id";
            $countTable = $con->query($countQuery);
               if($countTable->num_rows > 0){
              $row = $countTable->fetch_assoc();

              $wishCount = $row['wishCount'];
              echo json_encode(['wishlistCount' => $wishCount]);
               }
     }


?>
