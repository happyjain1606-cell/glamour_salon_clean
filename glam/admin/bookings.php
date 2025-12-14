<?php
session_start();
require_once '../db.php';
include '../header.php';
$bookings = $conn->query('SELECT b.*, u.name AS user_name, s.name AS service_name FROM bookings b JOIN users u ON b.user_id=u.id JOIN services s ON b.service_id=s.id ORDER BY b.created_at DESC');
?>
<main class="container">
  <h1>Bookings</h1>
  <table>
    <tr><th>#</th><th>User</th><th>Service</th><th>Date</th><th>Time</th><th>Status</th></tr>
    <?php while ($b = $bookings->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($b['id']); ?></td>
        <td><?php echo htmlspecialchars($b['user_name']); ?></td>
        <td><?php echo htmlspecialchars($b['service_name']); ?></td>
        <td><?php echo htmlspecialchars($b['booking_date']); ?></td>
        <td><?php echo htmlspecialchars($b['booking_time']); ?></td>
        <td><?php echo htmlspecialchars($b['status']); ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</main>
<?php include '../footer.php'; ?>
