<?php 

function orderFetch($order_id){
    require('../../config/connection.php');
    
        $fetchOrder = "SELECT orders.*, users.user_name
        FROM orders
        INNER JOIN
        users
        ON
        orders.user_id = users.user_id
        WHERE order_id = '$order_id'";
        $result = $con->query($fetchOrder);
        if($result->num_rows > 0){
            while($rows = $result->fetch_assoc()){
                $fetched_order_id = $rows['order_id'];
                $fetched_user_name = $rows['user_name'];
                $fetched_order_status = $rows['order_status'];
                $fetched_order_track = $rows['order_track'];
                $fetched_created_at = $rows['created_at'];
                $fetched_updated_at = $rows['updated_at'];
        
                }

        return [
        'order_id' => $fetched_order_id,
        'user_name' => $fetched_user_name,
        'order_status' => $fetched_order_status,
        'order_track' => $fetched_order_track,
        'created_at' => $fetched_created_at,
        'updated_at' => $fetched_updated_at,
        ];
        }else{
            header("Location: ../admin.php?page=inventory");
            die();  
        }
}


    function orderInfoFetch($order_id){
        
        require('../../config/connection.php');
        $stmt = "SELECT * FROM order_customers WHERE order_id ='$order_id'";
        $result = $con->query($stmt);
        if($result->num_rows > 0){
        $rows = $result->fetch_assoc();
    
       return [
        'order_id' => $rows['order_id'],
        'first_name' => $rows['first_name'],
        'last_name' => $rows['last_name'],
        'country' => $rows['country'],
        'street_address' => $rows['street_address'],
        'brgy' => $rows['brgy'],
        'city' => $rows['city'],
        'phone' => $rows['phone'],
        'email_address' => $rows['email_address'],
        'order_notes' => $rows['order_notes'],
    ];
        }else {
            
            return [
                'order_id' => "",
                'first_name' => "",
                'last_name' => "",
                'country' => "",
                'street_address' => "",
                'brgy' => "",
                'city' => "",
                'phone' => "",
                'email_address' => "",
                'order_notes' => "",
            ];
        }
    }


function orderStatusChange($order_stuatus_update, $order_track, $order_id){
    require('../../config/connection.php');

    if(!empty($order_track)){
        $tracking_query = ", order_track = '$order_track'";
    }else{
        $tracking_query = "";
    }

    $stmt = $con->prepare("UPDATE orders SET order_status = '$order_stuatus_update' $tracking_query WHERE order_id = '$order_id'");
    if($stmt->execute()){
        header("Location: admin.php?page=orders");
        die();
    }
}
























?>