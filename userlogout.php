<?php
session_start();

// Check if the user is logged in
if (isset($_SESSION['user'])) {
    // Try to destroy the session
    try {
        // Unset all session variables
        session_unset();

        // Destroy the session
        session_destroy();

        // Redirect to login page after successful logout
        header("Location: login.php?msg=You have logged out successfully.");
        exit();
    } catch (Exception $e) {
        // Display an error message if the session is not destroyed successfully
        $msg = "Error: Unable to log out. Please try again.";
        header("Location: user_dashboard.php?msg=$msg");
        exit();
    }
} else {
    // Display an error message if the user is not logged in
    $msg = "You are not logged in. Please log in to access this page.";
    header("Location: user_login.php?msg=$msg");
    exit();
}
