<?php
require_once 'db.php';
include 'header.php';
?>
<main class="container">
  <section class="hero">
    <h1>Glamour — Unveil Your Inner Beauty</h1>
    <p>Luxury salon offering Hair, Beauty, Makeup & Spa services.</p>
    <a href="booking.php" class="btn">Book Appointment</a>
  </section>

  <section>
    <h2>Services</h2>
    <div class="services-grid">
      <?php
      $res = $conn->query('SELECT * FROM services LIMIT 6');
      while ($s = $res->fetch_assoc()):
      ?>
      <article class="service-card">
        <h3><?php echo htmlspecialchars($s['name']); ?></h3>
        <p>₹<?php echo htmlspecialchars($s['price']); ?> — <?php echo htmlspecialchars($s['duration']); ?> min</p>
      </article>
      <?php endwhile; ?>
    </div>
  </section>
</main>
<?php include 'footer.php'; ?>
