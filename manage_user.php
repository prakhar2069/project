<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: manage_user.php");
    exit();
}

require_once("config.php");

// Fetch all registered user from the database
$sql = "SELECT * FROM user";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        h1 { color: #333; }
        table { width: 100%; background: white; padding: 20px; border-radius: 5px; border-collapse: collapse; }
        table th, table td { padding: 10px; border: 1px solid #ccc; text-align: left; }
    </style>
</head>
<body>

<h1>All Registered Users</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
    </tr>

    <?php
    // Check if there are any users in the database
    if (mysqli_num_rows($result) > 0) {
        // Output each user row
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>" . $row['id'] . "</td>
                    <td>" . $row['username'] . "</td>
                    <td>" . $row['email'] . "</td>
                  </tr>";
        }
    } else {
        // If no users are found, display this message
        echo "<tr><td colspan='3'>No registered users found</td></tr>";
    }
    ?>

</table>

</body>
</html>
