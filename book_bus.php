<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: user_login.php");
    exit();
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $route = $_POST['route'];
    $date = $_POST['date'];

    // In a real app: store this booking in database
    $msg = "✅ Seat booked successfully for $route on $date.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Bus</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 0;
            margin: 0;
        }

        .container {
            max-width: 500px;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }

        h2 {
            color: #2980b9;
            text-align: center;
        }

        form {
            margin-top: 25px;
        }

        input, select, button {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        button {
            background-color: #2980b9;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #1f6391;
        }

        .msg {
            color: green;
            text-align: center;
            margin-top: 15px;
            font-weight: bold;
        }

        .back-link {
            text-align: center;
            display: block;
            margin-top: 15px;
            text-decoration: none;
            color: #2980b9;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Book Your Bus</h2>
    <form method="post">
        <label>Select Route:</label>
        <select name="route" required>
            <option value="">-- Choose a Route --</option>
            <option value="Patna to Gaya">Patna to Gaya</option>
            <option value="Patna to Ranchi">Patna to Ranchi</option>
        </select>

        <label>Select Date:</label>
        <input type="date" name="date" required />

        <button type="submit">Book Seat</button>
    </form>

    <?php if (!empty($msg)): ?>
        <p class="msg"><?= $msg ?></p>
    <?php endif; ?>

    <a href="user_dashboard.php" class="back-link">← Back to Dashboard</a>
</div>

</body>
</html>
