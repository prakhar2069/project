<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: manage_buses.php");
    exit();
}

require_once("config.php");

// Check DB connection

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Handle form submission (Add bus)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bus_name = trim($_POST['bus_name']);
    $bus_number = trim($_POST['bus_number']);

    if (!empty($bus_name) && !empty($bus_number)) {
        // Prepare and execute insert query
        $stmt = $conn->prepare("INSERT INTO buses (bus_name, bus_number) VALUES (?, ?)");
        $stmt->bind_param("ss", $bus_name, $bus_number);

        if ($stmt->execute()) {
            // Redirect to prevent form resubmission and show success message
            header("Location: manage_buses.php?success=1");
            exit();
        } else {
            $error = "Error adding bus: " . $conn->error;
        }
        $stmt->close();
    } else {
        $error = "Please fill in all fields.";
    }
}

// Fetch all buses
$buses = [];
$sql = "SELECT * FROM buses";
$result = $conn->query($sql);

if ($result) {
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $buses[] = $row;
        }
    }
} else {
    $error = "Error fetching buses: " . $conn->error;
}

// Display success message if redirected after bus addition
$success_message = "";
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $success_message = "Bus added successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Buses</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        h1, h2 { color: #333; }
        .container { max-width: 800px; margin: auto; }
        .message { padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }

        form { background: white; padding: 20px; border-radius: 5px; margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"] { padding: 8px; width: 100%; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 15px; background: #2980b9; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #2471a3; }

        table { width: 100%; border-collapse: collapse; background: white; border-radius: 5px; overflow: hidden; }
        table th, table td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        table th { background-color: #2980b9; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>

<div class="container">
    <h1>Manage Buses</h1>

    <!-- Success/Error messages -->
    <?php if (!empty($success_message)): ?>
        <div class="message success"><?= htmlspecialchars($success_message); ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="message error"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Add Bus Form -->
    <form method="POST" action="">
        <label for="bus_name">Bus Name:</label>
        <input type="text" name="bus_name" id="bus_name" required>

        <label for="bus_number">Bus Number:</label>
        <input type="text" name="bus_number" id="bus_number" required>

        <button type="submit">Add Bus</button>
    </form>

    <!-- Display Existing Buses -->
    <h2>All Buses</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Bus Name</th>
            <th>Bus Number</th>
        </tr>

        <?php if (!empty($buses)): ?>
            <?php foreach ($buses as $bus): ?>
                <tr>
                    <td><?= htmlspecialchars($bus['id']); ?></td>
                    <td><?= htmlspecialchars($bus['bus_name']); ?></td>
                    <td><?= htmlspecialchars($bus['bus_number']); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="3">No buses found.</td></tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
