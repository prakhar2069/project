<?php
// config.php

$host = "localhost";        // Your database server
$user = "root";             // Your database username
$password = "";             // Your database password
$database = "transport_system";  // Your database name

// Create connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
