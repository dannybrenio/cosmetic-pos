<?php

if (isset($_POST['action']) && $_POST['action'] == 'confimed_update_order_status') {
      include('../../config/connection.php');
      $order_id = $_POST['order_id'];
      $updated_status = "Completed";
    
      $updateOrderQuery = "UPDATE orders SET order_status = '$updated_status' WHERE order_id = '$order_id'";
        if ($con->query($updateOrderQuery) === TRUE) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'failed']);
            }  
    }

    if (isset($_POST['action']) && $_POST['action'] == 'submit_review') {
        include('../../config/connection.php'); 
        session_start();
        $userId = $_SESSION['user_id']; 
        $productId = isset($_POST['productId']) ? intval($_POST['productId']) : 0;
        $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
        $reviewText = isset($_POST['reviewText']) ? trim($_POST['reviewText']) : '';
    
        if ($rating < 1 || $rating > 5) {
            echo json_encode(['success' => false, 'message' => 'Invalid rating.']);
            exit;
        }
    
        if (empty($reviewText)) {
            echo json_encode(['success' => false, 'message' => 'Review text cannot be empty.']);
            exit;
        }
    
        if (empty($productId)) {
            echo json_encode(['success' => false, 'message' => 'Product ID is missing.']);
            exit;
        }
    
        $stmt = $con->prepare('INSERT INTO feedbacks (user_id, product_id, rating, comment, feedback_date) VALUES (?, ?, ?, ?, NOW())');
        $stmt->bind_param("iiis", $userId, $productId, $rating, $reviewText);
    
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Review submitted successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error inserting review into the database.']);
        }
    } else
?>
