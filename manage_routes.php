<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: manage_routes.php");
    exit();
   
}
require_once("config.php");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $start_location = trim($_POST['start_location']);
    $end_location = trim($_POST['end_location']);

    if (!empty($start_location) && !empty($end_location)) {
        $stmt = $conn->prepare("INSERT INTO routes (start_location, end_location) VALUES (?, ?)");
        $stmt->bind_param("ss", $start_location, $end_location);
        if ($stmt->execute()) {
            header("Location: routes.php?success=1");
            exit();
        } else {
            $error = "Error adding route.";
        }
        $stmt->close();
    } else {
        $error = "Please fill in all fields.";
    }
}

// Delete route
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM routes WHERE id = '$id'");
    header("Location: routes.php?deleted=1");
    exit();
}

// Fetch routes
$routes = [];
$result = $conn->query("SELECT * FROM routes");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $routes[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Routes</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        h1 { color: #333; }
        form, table { background: white; padding: 20px; border-radius: 5px; margin-bottom: 20px; }
        input[type="text"] { padding: 8px; width: 100%; margin-bottom: 10px; }
        button { padding: 10px 15px; background: #27ae60; color: white; border: none; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; }
        table th, table td { padding: 10px; border: 1px solid #ccc; text-align: left; }
    </style>
</head>
<body>

<h1>Manage Routes</h1>

<form method="POST" action="#">
    <label>Start Location:</label>
    <input type="text" name="start_location" required>
    
    <label>End Location:</label>
    <input type="text" name="end_location" required>
    
    <button type="submit">Add Route</button>
</form>

<h2>All Routes</h2>
<table>
    <tr>
        <th>ID</th>
        <th>From</th>
        <th>To</th>
    </tr>

    <?php
    if (mysqli_num_rows($result) > 0) {
        // Output each row
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>" . $row['id'] . "</td>
                    <td>" . $row['start_location'] . "</td>
                    <td>" . $row['end_location'] . "</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='3'>No routes found</td></tr>";
    }
    ?>

</table>

</body>
</html>
