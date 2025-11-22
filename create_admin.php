<?php 
session_start();
include("config/db.php");

// Hash password using bcrypt
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

$msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $msg = "❌ Passwords do not match!";
    } else {
        $hashed_password = hashPassword($password);

        $stmt = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
        if ($stmt) {
            $stmt->bind_param("ss", $username, $hashed_password);
            if ($stmt->execute()) {
                $msg = "✅ Admin account created successfully!";
            } else {
                $msg = "❌ Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $msg = "❌ Prepare failed: " . $conn->error;
        }
    }
}
?>

<!-- Simple form -->
<!DOCTYPE html>
<html>
<head>
    <title>Create Admin</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #6dd5fa, #2980b9);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-box {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 360px;
            text-align: center;
            animation: fadeIn 0.8s ease;
        }

        .form-box h2 {
            margin-bottom: 20px;
            color: #2980b9;
        }

        .form-box input[type="text"],
        .form-box input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
            transition: border-color 0.3s;
        }

        .form-box input:focus {
            border-color: #2980b9;
            outline: none;
        }

        .form-box button {
            width: 100%;
            padding: 12px;
            background-color: #2980b9;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .form-box button:hover {
            background-color: #1f6391;
        }

        .message {
            margin-top: 15px;
            font-weight: bold;
        }

        .message.success {
            color: green;
        }

        .message.error {
            color: red;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Create Admin Account</h2>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required><br>
            <button type="submit">Create Admin</button>
        </form>
        <?php if (!empty($msg)): ?>
            <p class="message <?= strpos($msg, '✅') !== false ? 'success' : 'error' ?>"><?= $msg ?></p>
        <?php endif; ?>
    </div>
</body>
</html>