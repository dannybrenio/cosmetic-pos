<?php

$error = "";
function addShade($shade_name){
    require('../../config/connection.php');
    
    session_start();
    $error = [];

    // Input Validation
    if (empty($shade_name)) {
        $error[] = "Shade name is required.";
    }

    if (!empty($error)) {
        $_SESSION['shade_add_errors'] = $error;
        header("Location: admin.php?page=shade_add");
        exit();
    }
    
    if(!empty($shade_name)){
        $stmt = $con->prepare("INSERT INTO shades(shade_name) VALUES (?)");
        $stmt->bind_param("s", $shade_name);
        if($stmt->execute()){
            header("Location: admin.php?page=shade");
        }
    }
}


function addProductShade($shade_id, $product_id){
    require('../../config/connection.php');
    if(!empty($shade_id)&&!empty($product_id)){
        $stmt = $con->prepare("INSERT INTO products_shade(product_id, shade_id) VALUES (?,?)");
        $stmt->bind_param("ii", $product_id, $shade_id);
        if($stmt->execute()){
            header("Location: admin.php?page=shade_product");
        }
    }
}


function deleteItem($id) {
    require('../../../config/connection.php');
    $idGot = $id;

    // First, delete related rows in the child table
    $deleteSubQuery = "DELETE FROM products_shade WHERE shade_id = $idGot";
    if (!mysqli_query($con, $deleteSubQuery)) {
        echo "Error deleting products_shade: " . mysqli_error($con);
        die();
    }

    // Then, delete the row in the main table
    $deleteMainQuery = "DELETE FROM shades WHERE shade_id = $idGot";
    if (mysqli_query($con, $deleteMainQuery)) {
        header("Location: ../admin.php?page=shade");
        die();
    } else {
        echo "Error deleting shades: " . mysqli_error($con);
        die();
    }
}


function shadeEdit($idEdit, $newShadeName) {
    // Your function logic here
    //echo "ok";
    //echo $shadeid;
    //echo $shadename;

    //header("Location: ../admin.php?page=shade");
    //die();

    // Include the database connection
    require('../../config/connection.php');

    session_start();
    $error = [];

    // Input Validation
    if (empty($newShadeName)) {
        $error[] = "Shade name is required.";
    }

    if (!empty($error)) {
        $_SESSION['shade_edit_errors'] = $error;
        header("Location: admin.php?page=shade_edit");
        exit();
    }
    
    // Prepare the query with placeholders
    $itemEditQuery = $con->prepare("UPDATE shades SET shade_name = ? WHERE shade_id = ?");
    if (!$itemEditQuery) {
        die("Failed to prepare query: " . $con->error);
    }

    // Bind parameters
    $itemEditQuery->bind_param("si", $newShadeName, $idEdit);

    // Execute the query and handle the result
    if ($itemEditQuery->execute()) {
        // Close the statement and connection
        $itemEditQuery->close();
        $con->close();

        // Redirect to the admin page
        header("Location: admin.php?page=shade");
        exit();
    } else {
        // Display error message if the query fails
        echo "Failed to update shade: " . $itemEditQuery->error;

        // Close the statement and connection
        $itemEditQuery->close();
        $con->close();
    }

}

?>
