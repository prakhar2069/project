<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
require_once("config.php");  
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #ecf0f1;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #2980b9;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        }

        .card {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 15px 0;
            transition: transform 0.2s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .card:hover {
            transform: scale(1.02);
        }

        .card h3 {
            margin-top: 0;
            color: #2980b9;
        }

        .logout-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #c0392b;
            color: white;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .logout-btn:hover {
            background-color: #962d22;
        }

        .welcome {
            margin-top: 10px;
            font-size: 18px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Admin Dashboard</h1>
        <div class="welcome">Welcome, <?= htmlspecialchars($_SESSION['admin']); ?> 👋</div>
    </div>

    <div class="container">
        <div class="card">
            <h3>Manage Buses</h3>
            <p>Add new buses, update bus information, or remove inactive ones from the fleet.</p>
            <a href="manage_buses.php">Go to Bus Management →</a>
        </div>

        <div class="card">
            <h3>Manage Routes</h3>
            <p>Create, update, or deactivate bus routes. Ensure route data is current for passengers.</p>
            <a href="manage_routes.php">Go to Route Management →</a>
        </div>

        <div class="card">
            <h3>Manage Users</h3>
            <p>View all registered users, manage user roles, and remove suspicious accounts.</p>
            <a href="manage_user.php">Go to User Management →</a>
        </div>

        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

</body>
</html>