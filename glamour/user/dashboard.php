<?php
session_start();
require_once '../db.php';
require_once '../inc/helpers.php';
require_login();
// fetch bookings
$stmt = $conn->prepare('SELECT b.*, s.name AS service_name, st.name AS staff_name FROM bookings b JOIN services s ON b.service_id=s.id LEFT JOIN staff st ON b.staff_id=st.id WHERE b.user_id=? ORDER BY b.booking_date DESC');
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$bookings = $stmt->get_result();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Dashboard</title></head><body>
<h1>Welcome, <?= e($_SESSION['user_name']) ?></h1>
<h2>Your bookings</h2>
<table>
<tr><th>#</th><th>Service</th><th>Staff</th><th>Date</th><th>Time</th><th>Status</th></tr>
<?php while ($b = $bookings->fetch_assoc()): ?>
<tr>
<td><?= e($b['id']) ?></td>
<td><?= e($b['service_name']) ?></td>
<td><?= e($b['staff_name'] ?: 'Any') ?></td>
<td><?= e($b['booking_date']) ?></td>
<td><?= e($b['booking_time']) ?></td>
<td><?= e($b['status']) ?></td>
</tr>
<?php endwhile; ?>
</table>
</body></html>