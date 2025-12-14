<?php
require_once __DIR__ . '/../inc/helpers.php';
require_admin();
include __DIR__ . '/../header.php';
?>
<div class="admin-shell">
  <aside class="admin-sidebar">
    <h2>Admin</h2>
    <ul>
      <li><a href="/admin/index.php">Dashboard</a></li>
      <li><a href="/admin/services.php">Services</a></li>
      <li><a href="/admin/staff.php">Staff</a></li>
      <li><a href="/admin/bookings.php">Bookings</a></li>
      <li><a href="/admin/gallery.php">Gallery</a></li>
      <li><a href="/admin/testimonials.php">Testimonials</a></li>
      <li><a href="/admin/offers.php">Offers</a></li>
      <li><a href="/admin/posts.php">Posts</a></li>
    </ul>
  </aside>
  <main class="admin-main">
