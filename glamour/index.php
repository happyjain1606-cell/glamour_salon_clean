<?php
require_once 'db.php';
require_once 'inc/helpers.php';
include 'header.php';

$services = $conn->query("SELECT id,name,price,duration,category,image FROM services ORDER BY created_at DESC LIMIT 6");
?>
<main class="container">
  <section class="hero">
    <h1 class="hero-title">Glamour — Unveil Your Inner Beauty</h1>
    <p class="hero-sub">Luxury salon offering Hair, Makeup, Spa & Nails</p>
    <a href="/booking.php" class="btn primary">Book Appointment</a>
  </section>

  <section id="services" class="services container">
    <h2 class="section-title">Our Services</h2>
    <div class="services-grid">
      <?php while ($s = $services->fetch_assoc()): ?>
        <?php include 'views/service_card.php'; ?>
      <?php endwhile; ?>
    </div>
    <p><a href="/admin/services.php">Manage services (admin)</a></p>
  </section>
</main>
<?php include 'footer.php'; ?>
