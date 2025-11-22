<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Admins</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        h1 { color: #333; }
        form, table {
            background: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        input[type="text"], input[type="email"], input[type="password"] {
            padding: 8px;
            width: 100%;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            padding: 10px 15px;
            background: #8e44ad;
            color: white;
            border: none;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th, table td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
        }
    </style>
</head>
<body>

<h1>Manage Admins</h1>

<form method="POST" action="#">
    <label>Admin Username:</label>
    <input type="text" name="admin_username" required>

    <label>Email:</label>
    <input type="email" name="admin_email" required>

    <label>Password:</label>
    <input type="password" name="admin_password" required>

    <button type="submit">Add Admin</button>
</form>

<h2>All Admins</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
    </tr>
    <!-- Static sample row -->
    <tr>
        <td>1</td>
        <td>admin1</td>
        <td>admin@example.com</td>
    </tr>
</table>

</body>
</html>
