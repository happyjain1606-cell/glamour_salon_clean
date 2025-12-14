<?php
// expects $s array: id,name,price,duration,image
?>
<article class="service-card">
  <div class="card-media" style="background-image: url('<?= !empty($s['image']) ? '/uploads/'.e($s['image']) : '/assets/placeholder.png' ?>')"></div>
  <div class="card-body">
    <h3><?= e($s['name']) ?></h3>
    <p class="price">From ₹<?= e($s['price']) ?> • <?= e($s['duration']) ?> min</p>
    <p><a href="/booking.php?service=<?= e($s['id']) ?>" class="card-link">Book Now</a></p>
  </div>
</article>
