
<?php
<?php
// Define the database constants
define('DB_HOST', 'localhost');
define('DB_USER', 'your_database_username');
define('DB_PASSWORD', 'your_database_password');
define('DB_NAME', 'your_database_name');

include 'database.php';
// Define database credentials as environment variables
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';
$dbname = getenv('DB_NAME') ?: 'transport_system';

// Create a connection to the database
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Close the connection when it's no longer needed
function closeConnection() {
    global $conn;
    $conn->close();
}

// Register the closeConnection function to be called when the script ends
register_shutdown_function('closeConnection');
?>