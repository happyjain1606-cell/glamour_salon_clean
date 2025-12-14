<?php
// header.php - include at top of public pages
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Glamour Salon</title>
  <link rel="stylesheet" href="/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="/index.php">Glamour</a>
    <nav class="nav" id="nav">
      <a href="/index.php">Home</a>
      <a href="/index.php#about">About</a>
      <a href="/index.php#services">Services</a>
      <a href="/booking.php">Book</a>
      <a href="/gallery.php">Gallery</a>
      <?php if (!empty($_SESSION['user_name'])): ?>
        <a href="/user/dashboard.php">Hello, <?= e($_SESSION['user_name']) ?></a>
        <a href="/auth/logout.php">Logout</a>
      <?php else: ?>
        <a href="/auth/login.php">Login</a>
        <a href="/auth/register.php">Register</a>
      <?php endif; ?>
    </nav>
    <button class="hamburger" id="hamburger" aria-label="menu">☰</button>
  </div>
</header>
