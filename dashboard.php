

<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f4f4;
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
            padding: 30px;
            text-align: center;
        }
        .logout-btn {
            padding: 10px 20px;
            background-color: #e74c3c;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }
        .logout-btn:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Welcome, <?php echo $_SESSION['admin']['username']; ?>!</h1>
    </div>
    <div class="container">
        <p>This is your dashboard. You can manage vehicles, drivers, routes, and view reports.</p>
        <a class="logout-btn" href="logout.php">Logout</a>
    </div>
</body>
</html>