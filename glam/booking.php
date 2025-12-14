<?php
session_start();
require_once 'db.php';
include 'header.php';
$services = $conn->query('SELECT * FROM services ORDER BY name');
$staff = $conn->query('SELECT * FROM staff ORDER BY name');
?>
<main class="container">
  <h1>Book Appointment</h1>
  <?php if (!isset($_SESSION['user_id'])): ?>
    <p>Please <a href="auth/login.php">login</a> or <a href="auth/register.php">register</a> to book.</p>
  <?php endif; ?>
  <form method="post" action="booking-submit.php">
    <label>Service</label>
    <select name="service_id" id="service-select" required>
      <option value="">-- Choose service --</option>
      <?php while ($s = $services->fetch_assoc()): ?>
        <option value="<?php echo htmlspecialchars($s['id']); ?>" data-price="<?php echo htmlspecialchars($s['price']); ?>"><?php echo htmlspecialchars($s['name']); ?> (₹<?php echo htmlspecialchars($s['price']); ?>)</option>
      <?php endwhile; ?>
    </select>

    <label>Stylist (optional)</label>
    <select name="staff_id">
      <option value="">Any</option>
      <?php while ($st = $staff->fetch_assoc()): ?>
        <option value="<?php echo htmlspecialchars($st['id']); ?>"><?php echo htmlspecialchars($st['name']); ?> — <?php echo htmlspecialchars($st['speciality']); ?></option>
      <?php endwhile; ?>
    </select>

    <label>Date</label>
    <input type="date" name="booking_date" required>
    <label>Time</label>
    <input type="time" name="booking_time" required>
    <label>Gender</label>
    <select name="gender"><option>Female</option><option>Male</option><option>Other</option></select>

    <p>Total: ₹<span id="total-price">0</span></p>

    <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($_SESSION['user_id'] ?? 0); ?>">
    <button class="btn" type="submit">Confirm Booking</button>
  </form>
</main>
<script>
document.getElementById('service-select')?.addEventListener('change', function(){
  var p = this.options[this.selectedIndex].dataset.price || 0;
  document.getElementById('total-price').textContent = p;
});
</script>
<?php include 'footer.php'; ?>
