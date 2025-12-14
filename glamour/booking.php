<?php
require_once 'db.php';
require_once 'inc/helpers.php';
include 'header.php';

// fetch services & staff
$service_id_prefill = isset($_GET['service']) ? (int)$_GET['service'] : null;
$services = $conn->query("SELECT id,name,price,duration FROM services ORDER BY name");
$staff = $conn->query("SELECT id,name,speciality FROM staff ORDER BY name");
?>
<main class="container">
  <h1>Book Appointment</h1>
  <?php if (!is_logged_in()): ?>
    <p>Please <a href="/auth/login.php">login</a> or <a href="/auth/register.php">register</a> to book.</p>
  <?php endif; ?>

  <?php include 'views/booking_form.php'; ?>

</main>
<?php include 'footer.php'; ?>
