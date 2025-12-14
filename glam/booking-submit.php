<?php
session_start();
require_once 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /booking.php'); exit; }
if (!isset($_SESSION['user_id'])) { header('Location: /auth/login.php'); exit; }
$user_id = (int)$_SESSION['user_id'];
$service_id = (int)$_POST['service_id'];
$staff_id = !empty($_POST['staff_id']) ? (int)$_POST['staff_id'] : null;
$gender = $_POST['gender'] ?? 'Female';
$booking_date = $_POST['booking_date'];
$booking_time = $_POST['booking_time'];
// get price
$stmt = $conn->prepare('SELECT price FROM services WHERE id=?');
$stmt->bind_param('i',$service_id); $stmt->execute(); $res=$stmt->get_result(); if (!$res || !$s=$res->fetch_assoc()) { die('Service not found'); }
$total_price = $s['price'];
// basic double-book check
$chk_sql = 'SELECT COUNT(*) as c FROM bookings WHERE booking_date=? AND booking_time=?';
$params = [$booking_date, $booking_time];
if ($staff_id) { $chk_sql .= ' AND staff_id=?'; $params.append = $staff_id; }
if ($staff_id) {
    $stmt = $conn->prepare('SELECT COUNT(*) as c FROM bookings WHERE booking_date=? AND booking_time=? AND staff_id=?');
    $stmt->bind_param('ssi',$booking_date,$booking_time,$staff_id);
} else {
    $stmt = $conn->prepare('SELECT COUNT(*) as c FROM bookings WHERE booking_date=? AND booking_time=?');
    $stmt->bind_param('ss',$booking_date,$booking_time);
}
$stmt->execute(); $r = $stmt->get_result()->fetch_assoc();
if ($r['c'] > 0) { die('Selected slot is not available.'); }
$ins = $conn->prepare('INSERT INTO bookings (user_id,service_id,staff_id,gender,booking_date,booking_time,total_price) VALUES (?,?,?,?,?,?,?)');
$ins->bind_param('iiisssd',$user_id,$service_id,$staff_id,$gender,$booking_date,$booking_time,$total_price);
if ($ins->execute()) { header('Location: /user/dashboard.php'); exit; } else { die('DB error: '. $conn->error); }
