<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: user_login.php");
    exit();
}

// Sample static routes — replace with DB fetch
$routes = [
    ["From" => "Patna", "To" => "Gaya", "Departure" => "8:00 AM", "Arrival" => "11:00 AM"],
    ["From" => "Patna", "To" => "Ranchi", "Departure" => "9:00 AM", "Arrival" => "1:30 PM"]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Routes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #2980b9;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: #2980b9;
            color: white;
        }

        a.back {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #2980b9;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Available Bus Routes</h2>
    <table>
        <tr>
            <th>From</th>
            <th>To</th>
            <th>Departure</th>
            <th>Arrival</th>
        </tr>
        <?php foreach ($routes as $route): ?>
        <tr>
            <td><?= $route["From"] ?></td>
            <td><?= $route["To"] ?></td>
            <td><?= $route["Departure"] ?></td>
            <td><?= $route["Arrival"] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <a class="back" href="user_dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>
