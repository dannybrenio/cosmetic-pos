<?php

if (isset($_POST['action']) && ($_POST['action'] == 'variant_swap')) {
include('../../config/connection.php');
if (isset($_POST['product_id']) && !empty(isset($_POST['shade_id']))) {
    $cartId = $_POST['cart_id'];
    $productId = $_POST['product_id'];
    $shadeId = $_POST['shade_id'];

    $stmt = $con->prepare("UPDATE users_cart SET variant = ? WHERE product_id = ? AND cart_id =  ?");
    $stmt->bind_param("sii", $shadeId, $productId, $cartId);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
    $stmt->close();
}

}


if (isset($_POST['action']) && ($_POST['action'] == 'variant_exists')) { 
    include('../../config/connection.php');
    $cartIds = $_POST['cart_ids'];

    $placeholders = implode(',', array_fill(0, count($cartIds), '?')); 
    $stmt = $con->prepare("SELECT COUNT(*) AS missing_variants FROM users_cart WHERE cart_id IN ($placeholders) AND (variant IS NULL OR variant = '')");

    if ($stmt) {
        $stmt->bind_param(str_repeat('i', count($cartIds)), ...$cartIds);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $response = $row['missing_variants'] > 0 ? ['missing' => 'true'] : ['missing' => 'false'];
        echo json_encode($response);
        $stmt->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error preparing statement for variant check.']);
    }
    exit; 
}

if (isset($_POST['action']) && ($_POST['action'] == 'order_insert')) { 
    $cartIds = json_decode($_POST['cart_ids'], true); 
    $dasda = $_POST['total'];

    if (is_array($cartIds)) {
        session_start();
        include('../../config/connection.php'); 

        $stmt = $con->prepare("INSERT INTO orders (user_id, order_total, order_status, created_at) VALUES (?,?,?, NOW())");
        $user_id = $_SESSION['user_id'];
        $order_status = "Order Confirmed";
        $stmt->bind_param("ids", $user_id, $dasda, $order_status);
        $stmt->execute();
        $last_id = $con->insert_id; 

        $placeholders = implode(',', array_fill(0, count($cartIds), '?'));

        $stmt1 = $con->prepare("SELECT * FROM users_cart WHERE cart_id IN ($placeholders)");
        if ($stmt1) {
            $stmt1->bind_param(str_repeat('i', count($cartIds)), ...$cartIds);
            $stmt1->execute();
            $result = $stmt1->get_result();

            $errors = [];
            while ($row = $result->fetch_assoc()) {
                $fetched_cart_id = $row['cart_id'];
                $fetched_product_id = $row['product_id'];
                $fetched_product_quantity = $row['quantity'];
                $fetched_product_price = $row['cart_price'];
                $fetched_product_variant = $row['variant'];

                $stmt2 = $con->prepare("INSERT INTO order_details(order_id, product_id, product_quantity, product_price, product_variant, created_at) VALUES (?,?,?,?,?, NOW())");
                $stmt2->bind_param("iiids", $last_id, $fetched_product_id, $fetched_product_quantity, $fetched_product_price, $fetched_product_variant);

                if ($stmt2->execute()) {
                 
                    $deleteCartQuery = "DELETE FROM users_cart WHERE cart_id = $fetched_cart_id";
                    if (!mysqli_query($con, $deleteCartQuery)) {
                        $errors[] = "Failed to delete cart item with ID: $fetched_cart_id";
                    }
                } else {
                    $errors[] = "Failed to insert order details for product ID: $fetched_product_id";
                }
            }
           
            if (empty($errors)) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error', 'errors' => $errors]);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error preparing statement for cart items.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid cart IDs.']);
    }
    exit; 
}




?>