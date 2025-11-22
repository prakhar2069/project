<?php
// Define the AUTH_SALT constant
define('AUTH_SALT', 'your_secret_salt');

// Update the include path
set_include_path(get_include_path() . PATH_SEPARATOR . __DIR__ . '/config');

// Include the db.php file
include __DIR__ . '/config/db.php';

// Connect to the database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Display a success message
echo "Connected to database successfully!";

// Close the database connection
$conn->close();

