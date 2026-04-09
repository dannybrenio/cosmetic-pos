<?php
require_once 'config.php';

// Once the transaction has been approved, we need to complete it.
if (array_key_exists('paymentId', $_GET) && array_key_exists('PayerID', $_GET)) {
    $transaction = $gateway->completePurchase(array(
        'payer_id'             => $_GET['PayerID'],
        'transactionReference' => $_GET['paymentId'],
    ));
    $response = $transaction->send();

    if ($response->isSuccessful()) {
        // The customer has successfully paid.

        session_start();
        $arr_body = $response->getData();

        $order_id = $_SESSION['order_id'];

        //decrements stock
        require("../../config/connection.php");
        $result= $con->query("SELECT product_id, SUM(product_quantity) as total_quantity
        FROM order_details WHERE order_id = '$order_id'");
        if($result->num_rows > 0){
            while($rows = $result->fetch_assoc() ){
                $productId = $rows['product_id'];
                $quantity = $rows['total_quantity'];

                $updateQuery = "UPDATE products_price
                SET product_stock = product_stock - $quantity
                WHERE product_id = $productId
                AND product_stock >= $quantity
                ORDER BY created_at ASC LIMIT 1";
            }

            $updateResult = $con->query($updateQuery);

            if (!$updateResult || $conn->affected_rows == 0) {
                    //terminate create a handling exception
            }
        }



        $payment_id = $arr_body['id'];
        //$order_id = $arr_body['orderId'];
        $payer_id = $arr_body['payer']['payer_info']['payer_id'];
        $payer_email = $arr_body['payer']['payer_info']['email'];
        $amount = $arr_body['transactions'][0]['amount']['total'];
        $currency = PAYPAL_CURRENCY;
        $payment_status = $arr_body['state'];

        // Accessing the Transaction ID
        $transaction_id = $arr_body['transactions'][0]['related_resources'][0]['sale']['id'];

        $db->query("INSERT INTO payments(order_id, payment_date, payer_id, payer_email, amount, currency, payment_status,transaction_id)
        VALUES($order_id, NOW(), '". $payer_id ."', '". $payer_email ."', '". $amount ."', '". $currency ."', '". $payment_status ."', '". $transaction_id ."')");

        $updated_status = "payment verified";
        $db->query("UPDATE orders SET order_status = '$updated_status' WHERE order_id = '$order_id'");

        //print_r($arr_body);die;
        header("Location: ../customer/customer.php?form=orders&page=orders");
        unset($_SESSION['order_id']);
    } else {
        echo $response->getMessage();
    }
} else {
    echo 'Transaction is declined';
}
?>
