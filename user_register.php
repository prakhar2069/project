<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'config/db.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $msg = "Username already exists.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $password);
        if ($stmt->execute()) {
            $msg = "✅ Registration successful. You can now login.";
        } else {
            $msg = "❌ Registration failed.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>User Registration</title></head>
<body>
<h2>Register</h2>
<form method="post">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Register</button>
</form>
<?php if (!empty($msg)) echo "<p>$msg</p>"; ?>
</body>
</html>
