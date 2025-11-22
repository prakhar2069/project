<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Protect the page for logged-in users
if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
    header("Location: user_login.php");
    exit();
}

$user = $_SESSION['user']; // Store for easier access
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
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
            padding: 25px;
            text-align: center;
            font-size: 24px;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .feature {
            display: inline-block;
            width: 200px;
            margin: 15px;
            padding: 20px;
            background-color: #f4f4f4;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
        }

        .feature:hover {
            transform: translateY(-5px);
        }

        .feature h3 {
            margin-bottom: 10px;
            color: #2980b9;
        }

        .feature a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }

        .logout-btn {
            margin-top: 30px;
            padding: 10px 20px;
            background-color: #c0392b;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
        }

        .logout-btn:hover {
            background-color: #962d22;
        }
    </style>
</head>
<body>

<div class="header">
    Welcome, <?= htmlspecialchars($user['username']); ?>!
</div>

<div class="container">
    <div class="feature">
        <h3>View Routes</h3>
        <a href="view_routes.php">Go to Routes</a>
    </div>

    <div class="feature">
        <h3>Book Bus</h3>
        <a href="book_bus.php">Go to Booking</a>
    </div>

    <div class="feature">
        <h3>My Bookings</h3>
        <a href="my_bookings.php">View Bookings</a>
    </div>

    <br>
    <a href="user_logout.php" class="logout-btn">Logout</a>
</div>

</body>
</html>
