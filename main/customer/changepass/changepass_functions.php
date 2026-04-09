<?php
function changePass($emailMD5, $code, $newPassword)
{
    $errors = array();
    require('../../config/connection.php'); // Adjust path as needed.

    // Step 1: Verify email (MD5 hash) and code
    $stmt = $con->prepare("SELECT email FROM users WHERE MD5(email) = ? AND forgotcode = ? LIMIT 1");
    // Set charset to ensure compatibility
    $con->set_charset("utf8mb4");
    $stmt->bind_param("ss", $emailMD5, $code);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $email = $row['email'];

        // Step 2: Hash the new password using MD5
        $hashedPassword = md5($newPassword);

        // Step 3: Update password and clear forgotcode
        $updateStmt = $con->prepare("UPDATE users SET password = ?, forgotcode = NULL WHERE email = ?");
        $updateStmt->bind_param("ss", $hashedPassword, $email);

        if ($updateStmt->execute()) {
            return true; // Success
        } else {
            $errors[] = "Error updating password. Please try again.";
        }
    } else {
        $errors[] = "Invalid or expired link. Please try again.";
    }

    return $errors;
}
?>
