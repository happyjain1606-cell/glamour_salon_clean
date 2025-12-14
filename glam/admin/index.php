<?php
session_start();
require_once '../db.php';
include '../header.php';
?>
<main class="container">
  <h1>Admin Dashboard</h1>
  <ul>
    <li><a href="services.php">Manage Services</a></li>
    <li><a href="bookings.php">Manage Bookings</a></li>
    <li><a href="staff.php">Manage Staff</a></li>
  </ul>
</main>
<?php include '../footer.php'; ?>
