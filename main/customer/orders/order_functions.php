<?php

function orderCancel($order_id){

    require('../../config/connection.php');
    //$query = "SELECT order_status FROM orders WHERE order_id = '$order_id'";

   // $result = $con->query($query);
    //if ($result->num_rows > 0) {

        //$row = $result->fetch_assoc();
        //$order_status = $row['order_status'];
    $updated_status = "requesting cancellation";
    $con->query("UPDATE orders SET order_status = '$updated_status' WHERE order_id = '$order_id'");

    header("Location: customer.php?form=orders&page=orders");
    die();

}

function billingInfo($order_id, $checkout_fname, $checkout_sname, $checkout_country, $checkout_street_address, $checkout_brgy, $checkout_city, $checkout_number, $checkout_email, $checkout_notes ){
    include("../../config/connection.php");
    $stmt = $con->prepare("INSERT INTO order_customers 
    (order_id, first_name, last_name, country, street_address, brgy, city, phone, email_address, order_notes) 
    VALUES (?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("isssssssss", $order_id, $checkout_fname, $checkout_sname, $checkout_country, $checkout_street_address,
     $checkout_brgy, $checkout_city, $checkout_number, $checkout_email, $checkout_notes);
    if($stmt->execute()){
        return true;
    }else{
        return false;
    }
}


?>