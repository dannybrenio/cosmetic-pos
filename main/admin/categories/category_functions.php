<?php
$error = "";
function addMainCategory($category_main_name){
    require('../../../config/connection.php');
    
    session_start();
    $error = [];

    // Input Validation
    if (empty($category_main_name)) {
        $error[] = "Category field is required.";
    }

    if (!empty($error)) {
        $_SESSION['category_main_errors'] = $error;
        header("Location: ../admin.php?page=category_main_add");
        exit();
    }
    
    if(!empty($category_main_name)){
        $stmt = $con->prepare("INSERT INTO categories_main(category_name) VALUES (?)");
        $stmt->bind_param("s", $category_main_name);
        if($stmt->execute()){
            header("Location: ../admin.php?page=category_main");
        }
    }
}

function addSubCategory($main_category_id, $category_sub_name){
    require('../../../config/connection.php');
    
    session_start();
    $error = [];

    // Input Validation
    if (empty($category_sub_name)) {
        $error[] = "Category field is required.";
    }

    if (!empty($error)) {
        $_SESSION['category_sub_errors'] = $error;
        header("Location: ../admin.php?page=category_sub_add");
        exit();
    }
    
    if(!empty($category_sub_name)){
        $stmt = $con->prepare("INSERT INTO categories_sub(main_category_id, category_name) VALUES (?, ?)");
        $stmt->bind_param("is", $main_category_id, $category_sub_name);
        if($stmt->execute()){
            header("Location: ../admin.php?page=category_sub");
        }
    }
}

/*
function deleteItemSub($id) {
    require('../../../config/connection.php');
    $idGot = $id;

    // First, delete related rows in the child table

    $deleteSubQuery = "DELETE FROM products WHERE sub_category = $idGot";
    if (!mysqli_query($con, $deleteSubQuery)) {
        echo "Error deleting products_shade: " . mysqli_error($con);
        die();
    }

    // Then, delete the row in the main table
    $deleteMainQuery = "DELETE FROM categories_sub WHERE sub_category_id = $idGot";
    if (mysqli_query($con, $deleteMainQuery)) {
        header("Location: ../admin.php?page=category_sub");
        die();
    } else {
        echo "Error deleting shades: " . mysqli_error($con);
        die();
    }
}
*/

function deleteItemSub($sub_category_id) {
    require('../../../config/connection.php');

    // Step 1: Delete associated products and their related tables
    $deleteCartQuery = "
        DELETE uc
        FROM users_cart uc
        JOIN products p ON uc.product_id = p.product_id
        WHERE p.sub_category = $sub_category_id";

    $deleteWishlistQuery = "
        DELETE uw
        FROM users_wishlist uw
        JOIN products p ON uw.product_id = p.product_id
        WHERE p.sub_category = $sub_category_id";

    $deleteShadeQuery = "
        DELETE ps
        FROM products_shade ps
        JOIN products p ON ps.product_id = p.product_id
        WHERE p.sub_category = $sub_category_id";

    $deletePricesQuery = "
        DELETE pp
        FROM products_price pp
        JOIN products p ON pp.product_id = p.product_id
        WHERE p.sub_category = $sub_category_id";

    $deleteImagesQuery = "
        DELETE pi
        FROM products_image pi
        JOIN products p ON pi.product_id = p.product_id
        WHERE p.sub_category = $sub_category_id";

    $deleteProductsQuery = "
        DELETE FROM products WHERE sub_category = $sub_category_id";

    // Execute deletion for products and related tables
    if (
        mysqli_query($con, $deleteCartQuery) &&
        mysqli_query($con, $deleteWishlistQuery) &&
        mysqli_query($con, $deleteShadeQuery) &&
        mysqli_query($con, $deletePricesQuery) &&
        mysqli_query($con, $deleteImagesQuery) &&
        mysqli_query($con, $deleteProductsQuery)
    ) {
        // Step 2: Delete the subcategory itself
        $deleteSubCategoryQuery = "DELETE FROM categories_sub WHERE sub_category_id = $sub_category_id";

        if (mysqli_query($con, $deleteSubCategoryQuery)) {
            header("Location: ../admin.php?page=category_sub");
            die();
        } else {
            echo "Error deleting subcategory: " . mysqli_error($con);
            die();
        }
    } else {
        echo "Error deleting products or related data: " . mysqli_error($con);
        die();
    }
}


function editSubCategory($sub_id, $main_category_id, $category_sub_name) {
    //echo "hello"; die;
    //echo $sub_id;
    //echo $main_category_id;
    //echo $category_sub_name;
    //die;
    require('../../config/connection.php');
    
    session_start();
    $error = [];

    // Input Validation
    if (empty($category_sub_name)) {
        $error[] = "Category field is required.";
    }

    if (!empty($error)) {
        $_SESSION['category_sub_edit_errors'] = $error;
        header("Location: admin.php?page=category_sub_edit");
        exit();
    }
    
    // Check if connection is valid
    if (!$con) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    // Prepare the query
    $itemEditQuery = $con->prepare("UPDATE categories_sub SET main_category_id = ?, category_name = ? WHERE sub_category_id = ?");
    if (!$itemEditQuery) {
        die("Failed to prepare query: " . $con->error);
    }

    // Bind parameters
    $itemEditQuery->bind_param("isi", $main_category_id, $category_sub_name, $sub_id);

    // Execute query and handle result
    if ($itemEditQuery->execute()) {
        header("Location: admin.php?page=category_sub");
        die();
    } else {
        echo "Failed. Error: " . $itemEditQuery->error;
    }

    // Close the statement
    $itemEditQuery->close();
}



/*
function editSubCategory($sub_id, $main_category_id, $category_sub_name){
    // Include the database connection
    require('../../config/connection.php');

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
        header("Location: ../admin.php?page=shade");
        exit();
    } else {
        // Display error message if the query fails
        echo "Failed to update shade: " . $itemEditQuery->error;

        // Close the statement and connection
        $itemEditQuery->close();
        $con->close();
    }
}
*/

/*
function deleteItemMain($main_category_id) {
    require('../../../config/connection.php');

    // Fetch all sub_category_id values related to the main_category_id
    $fetchSubQuery = "SELECT sub_category_id FROM categories_sub WHERE main_category_id = $main_category_id";
    $result = mysqli_query($con, $fetchSubQuery);

    if (!$result) {
        echo "Error fetching subcategories: " . mysqli_error($con);
        die();
    }


    // Delete all products and subcategories
    while ($row = mysqli_fetch_assoc($result)) {
        $sub_category_id = $row['sub_category_id'];


        // Delete the subcategory itself
        $deleteSubQuery = "DELETE FROM categories_sub WHERE sub_category_id = $sub_category_id";
        if (!mysqli_query($con, $deleteSubQuery)) {
            echo "Error deleting subcategory: " . mysqli_error($con);
            die();
        }

        // Delete products associated with this subcategory
        $deleteSubProductsQuery = "DELETE FROM products WHERE sub_category = $sub_category_id";
        if (!mysqli_query($con, $deleteSubProductsQuery)) {
            echo "Error deleting products: " . mysqli_error($con);
            die();
        }
    }


    // Finally, delete the main category
    $deleteMainQuery = "DELETE FROM categories_main WHERE main_category_id = $main_category_id";
    if (mysqli_query($con, $deleteMainQuery)) {
        header("Location: ../admin.php?page=category_main");
        die();
    } else {
        echo "Error deleting main category: " . mysqli_error($con);
        die();
    }
}
*/

function deleteItemMain($main_category_id) {
    require('../../../config/connection.php');

    // Step 1: Delete associated products and their related tables
    $deleteCartQuery = "
        DELETE uc
        FROM users_cart uc
        JOIN products p ON uc.product_id = p.product_id
        JOIN categories_sub cs ON p.sub_category = cs.sub_category_id
        WHERE cs.main_category_id = $main_category_id";

    $deleteWishlistQuery = "
        DELETE uw
        FROM users_wishlist uw
        JOIN products p ON uw.product_id = p.product_id
        JOIN categories_sub cs ON p.sub_category = cs.sub_category_id
        WHERE cs.main_category_id = $main_category_id";

    $deleteShadeQuery = "
        DELETE ps
        FROM products_shade ps
        JOIN products p ON ps.product_id = p.product_id
        JOIN categories_sub cs ON p.sub_category = cs.sub_category_id
        WHERE cs.main_category_id = $main_category_id";

    $deletePricesQuery = "
        DELETE pp
        FROM products_price pp
        JOIN products p ON pp.product_id = p.product_id
        JOIN categories_sub cs ON p.sub_category = cs.sub_category_id
        WHERE cs.main_category_id = $main_category_id";

    $deleteImagesQuery = "
        DELETE pi
        FROM products_image pi
        JOIN products p ON pi.product_id = p.product_id
        JOIN categories_sub cs ON p.sub_category = cs.sub_category_id
        WHERE cs.main_category_id = $main_category_id";

    $deleteProductsQuery = "
        DELETE p
        FROM products p
        JOIN categories_sub cs ON p.sub_category = cs.sub_category_id
        WHERE cs.main_category_id = $main_category_id";

    // Execute deletion for products and related tables
    if (
        mysqli_query($con, $deleteCartQuery) &&
        mysqli_query($con, $deleteWishlistQuery) &&
        mysqli_query($con, $deleteShadeQuery) &&
        mysqli_query($con, $deletePricesQuery) &&
        mysqli_query($con, $deleteImagesQuery) &&
        mysqli_query($con, $deleteProductsQuery)
    ) {
        // Step 2: Delete associated subcategories
        $deleteSubCategoriesQuery = "DELETE FROM categories_sub WHERE main_category_id = $main_category_id";

        if (mysqli_query($con, $deleteSubCategoriesQuery)) {
            // Step 3: Delete the main category
            $deleteMainCategoryQuery = "DELETE FROM categories_main WHERE main_category_id = $main_category_id";

            if (mysqli_query($con, $deleteMainCategoryQuery)) {
                header("Location: ../admin.php?page=category_main");
                die();
            } else {
                echo "Error deleting main category: " . mysqli_error($con);
                die();
            }
        } else {
            echo "Error deleting subcategories: " . mysqli_error($con);
            die();
        }
    } else {
        echo "Error deleting products or related data: " . mysqli_error($con);
        die();
    }
}



function editMainCategory($main_category_id, $category_main_name) {
    //echo $main_category_id;
    //echo $category_main_name;
    //die;
    require('../../config/connection.php'); // Include the database connection
    
    session_start();
    $error = [];

    // Input Validation
    if (empty($category_main_name)) {
        $error[] = "Category field is required.";
    }

    if (!empty($error)) {
        $_SESSION['category_main_edit_errors'] = $error;
        header("Location: admin.php?page=category_main_edit");
        exit();
    }
    
    // Prepare the SQL query to update the main category
    $updateMainQuery = $con->prepare("UPDATE categories_main SET category_name = ? WHERE main_category_id = ?");
    $updateMainQuery->bind_param("si", $category_main_name, $main_category_id);

    // Execute the query and handle the result
    if ($updateMainQuery->execute()) {
        echo "Main category updated successfully.";
        header("Location: admin.php?page=category_main"); // Redirect back to the admin page
        die();
    } else {
        echo "Failed to update the main category: " . $updateMainQuery->error;
    }
}


?>
