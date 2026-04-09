<?php

function verifyCode($emailMD5, $code)
{
    $errors = array();
    require('../../config/connection.php'); // Adjust path as needed.

    // Debug input values
    // var_dump("Email MD5: ", $emailMD5, "Code: ", $code);

    // Prepare the query
    $stmt = $con->prepare("SELECT email, forgotcode FROM users WHERE md5(email) = ? LIMIT 1");
    if (!$stmt) {
        die("Query preparation failed: " . $con->error);
    }

    // Set charset to ensure compatibility
    $con->set_charset("utf8mb4");

    // Bind parameters
    $stmt->bind_param("s", $emailMD5);

    // Execute the query
    if (!$stmt->execute()) {
        return ['Query execution failed: ' . $stmt->error];
    } else {
        // Fetch results
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $dbCode = $row['forgotcode'];

            // Compare codes
            if ($dbCode == $code) {
                return true;
            } else {
                $errors[] = "Invalid code. Please try again.";
            }
        } else {
            $errors[] = "Invalid or expired link. Please check the URL.";
        }
    }

    return $errors;
}







/*
function verifyCode($emailMD5, $code)
{
    $errors = array();
    require('../../config/connection.php'); // Adjust path as needed.
    
    //var_dump($emailMD5, $code);
    
    
    //echo "Testing Query with Email MD5: " . htmlspecialchars($emailMD5) . "<br>";
    //return ['oh no'];
    
    
    
    $stmt = $con->prepare("SELECT email, forgotcode FROM users WHERE md5(email) = ? LIMIT 1");
    if (!$stmt) {
        die("Query preparation failed: " . $con->error);
    }
    
    // Debug query and input value
    //var_dump("Prepared Query: SELECT email, forgotcode FROM users WHERE md5(email) = ? LIMIT 1");
    //var_dump("Input Value (emailMD5):", $emailMD5);
    
    // Bind parameters and execute the query
    $stmt->bind_param("s", $emailMD5);
    //return ['OKSOKS'];
    $con->set_charset("utf8mb4");
    
    if (!$stmt->execute()) {
        // Debug execution failure
        return [' NOT OKSOKS'];
        die("Query execution failed: " . $stmt->error);
    } else {
        // Debug successful execution
        var_dump("Execution succeeded.");
        return ['ok execute'];
    }

    


     // Bind parameters and execute the query
    $stmt->bind_param("s", $emailMD5);
    if (!$stmt->execute()) {
        // If execution fails, display the error
        die("Query execution failed: " . $stmt->error);
    }else{
        return ['ok execute'];
    }
    
    // Query to match MD5(email) and retrieve the actual email and forgotcode
    $stmt = $con->prepare("SELECT forgotcode FROM users WHERE md5(email) = ? LIMIT 1");
    $stmt->bind_param("s", $emailMD5);
    $stmt->execute();
    $result = $stmt->get_result();
    var_dump($emailMD5, $code);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        //$actualEmail = $row['email']; // Retrieve actual email
        $dbCode = $row['forgotcode'];
        //var_dump($emailMD5, $code);
        //var_dump($dbCode, $code);

        // Check if provided code matches the stored forgotcode
        if ($dbCode == $code) {
            // Code matched, you can proceed with next steps
            return true;
        } else {
            $errors[] = "Invalid code. Please try again.";
            return $errors;
        }
        //return $errors;
    } else {
        $errors[] = "Invalid or expired link. Please check the URL or try again.";
        return $errors;
    }

    return $errors;
}
*/
?>
