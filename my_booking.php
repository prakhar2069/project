<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$stmt = $conn->prepare("SELECT route, travel_date, booked_at FROM bookings WHERE user_id = ? ORDER BY booked_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head><title>My Bookings</title></head>
<body>
<h2>My Bookings</h2>
<table border="1" cellpadding="10">
    <tr><th>Route</th><th>Date</th><th>Booked At</th></tr>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['route']) ?></td>
            <td><?= htmlspecialchars($row['travel_date']) ?></td>
            <td><?= htmlspecialchars($row['booked_at']) ?></td>
        </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
