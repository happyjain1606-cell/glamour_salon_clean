<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/helpers.php';
require_admin();
include __DIR__ . '/../templates/admin_header.php';

$svc_count = $conn->query("SELECT COUNT(*) AS c FROM services")->fetch_assoc()['c'] ?? 0;
$book_count = $conn->query("SELECT COUNT(*) AS c FROM bookings WHERE status='Pending'")->fetch_assoc()['c'] ?? 0;
?>
<h1>Admin Dashboard</h1>
<div class="cards">
  <div class="card">Services: <?= e($svc_count) ?></div>
  <div class="card">Pending bookings: <?= e($book_count) ?></div>
</div>

<?php include __DIR__ . '/../templates/admin_footer.php'; ?>
