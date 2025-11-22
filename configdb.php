<?php
// Database connection settings for local development
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'transport_system'; // Change this if your DB has a different name

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Close the connection at the end of the script
function closeConnection() {
    global $conn;
    if ($conn) {
        $conn->close();
    }
}
register_shutdown_function('closeConnection');
?>
