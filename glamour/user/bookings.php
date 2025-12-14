<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/helpers.php';
require_login();
include __DIR__ . '/../header.php';

$user_id = (int)$_SESSION['user_id'];
$stmt = $conn->prepare("SELECT b.*, s.name AS service_name, st.name AS staff_name FROM bookings b JOIN services s ON b.service_id=s.id LEFT JOIN staff st ON b.staff_id=st.id WHERE b.user_id=? ORDER BY b.booking_date DESC");
$stmt->bind_param('i', $user_id); $stmt->execute(); $bookings = $stmt->get_result();
?>
<main class="container">
  <h1>My Bookings</h1>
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
  <p><a href="/booking.php" class="btn">Make new booking</a></p>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
