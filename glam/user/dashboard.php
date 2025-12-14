<?php
session_start();
require_once '../db.php';
if (!isset($_SESSION['user_id'])) { header('Location: /auth/login.php'); exit; }
include '../header.php';
$user_id = (int)$_SESSION['user_id'];
$stmt = $conn->prepare('SELECT b.*, s.name AS service_name, st.name AS staff_name FROM bookings b JOIN services s ON b.service_id=s.id LEFT JOIN staff st ON b.staff_id=st.id WHERE b.user_id=? ORDER BY b.booking_date DESC');
$stmt->bind_param('i',$user_id); $stmt->execute(); $bookings = $stmt->get_result();
?>
<main class="container">
  <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h1>
  <h2>Your bookings</h2>
  <table>
    <tr><th>#</th><th>Service</th><th>Staff</th><th>Date</th><th>Time</th><th>Status</th></tr>
    <?php while ($b = $bookings->fetch_assoc()): ?>
    <tr>
      <td><?php echo htmlspecialchars($b['id']); ?></td>
      <td><?php echo htmlspecialchars($b['service_name']); ?></td>
      <td><?php echo htmlspecialchars($b['staff_name'] ?: 'Any'); ?></td>
      <td><?php echo htmlspecialchars($b['booking_date']); ?></td>
      <td><?php echo htmlspecialchars($b['booking_time']); ?></td>
      <td><?php echo htmlspecialchars($b['status']); ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
  <p><a href="/auth/logout.php">Logout</a></p>
</main>
<?php include '../footer.php'; ?>
