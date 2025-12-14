<?php
// booking.php
session_start();
require_once 'db.php';
// fetch services & staff
$services = $conn->query('SELECT * FROM services ORDER BY name');
$staff = $conn->query('SELECT * FROM staff ORDER BY name');
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Book Appointment</title></head><body>
<h1>Book Appointment</h1>
<form method="post" action="/booking-submit.php">
<?php if (!isset($_SESSION['user_id'])): ?>
<p><a href="/auth/login.php">Login</a> or <a href="/auth/register.php">Register</a> to book.</p>
<?php endif; ?>


<label>Service</label>
<select name="service_id" id="service-select" required>
<option value="">-- Choose service --</option>
<?php while ($s = $services->fetch_assoc()): ?>
<option value="<?= e($s['id']) ?>" data-price="<?= e($s['price']) ?>" data-duration="<?= e($s['duration']) ?>"><?= e($s['name']) ?> (₹<?= e($s['price']) ?>)</option>
<?php endwhile; ?>
</select>


<label>Stylist (optional)</label>
<select name="staff_id">
<option value="">Any</option>
<?php while ($st = $staff->fetch_assoc()): ?>
<option value="<?= e($st['id']) ?>"><?= e($st['name']) ?> — <?= e($st['speciality']) ?></option>
<?php endwhile; ?>
</select>


<label>Date</label>
<input type="date" name="booking_date" required>


<label>Time</label>
<input type="time" name="booking_time" required>


<label>Gender</label>
<select name="gender"><option>Female</option><option>Male</option><option>Other</option></select>


<p>Total: ₹<span id="total-price">0</span></p>


<input type="hidden" name="user_id" value="<?= e($_SESSION['user_id'] ?? 0) ?>">
<button type="submit">Confirm Booking</button>
</form>


<script>
// simple JS to update price when service changes
con