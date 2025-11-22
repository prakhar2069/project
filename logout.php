<?php
session_start();
if (isset($_SESSION['admin'])) {
    // Try to destroy the session
    try {
         // Unset session variables first
         session_unset();
           // Destroy the session
        session_destroy();
         // Redirect to login page after successful logout
        header("Location: admin_login.php");
        exit();
    } catch (Exception $e) {
        // Display an error message if the session is not destroyed successfully
        $msg = "Error: Unable to log out. Please try again.";
        header("Location: admin_dashboard.php?msg=$msg");
        exit();
    }
} else {
    // Display an error message if the admin is not logged in
    $msg = "You are not logged in. Please log in to access this page.";
    header("Location: login.php?msg=$msg");
    exit();
}
?>