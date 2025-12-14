<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-col">
      <h3 class="footer-brand">Glamour</h3>
      <p>Luxury salon — Hair, Makeup, Spa & Nails.</p>
    </div>
    <div class="footer-col">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="booking.php">Book Appointment</a></li>
        <li><a href="auth/login.php">Login</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Contact</h4>
      <p>+91 98765 43210</p>
      <p>support@glamour.com</p>
    </div>
  </div>
  <div class="footer-bottom">
    <small>© <span id="year"></span> Glamour Salon</small>
  </div>
</footer>
<script>
document.getElementById('year') && (document.getElementById('year').textContent = new Date().getFullYear());
</script>
</body>
</html>
