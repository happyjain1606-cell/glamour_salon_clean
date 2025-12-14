<?php
require_once 'db.php';
require_once 'inc/helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /booking.php'); exit; }
require_login();

$user_id = (int)$_SESSION['user_id'];
$service_id = (int)$_POST['service_id'];
$staff_id = !empty($_POST['staff_id']) ? (int)$_POST['staff_id'] : null;
$gender = $_POST['gender'] ?? 'Female';
$booking_date = $_POST['booking_date'];
$booking_time = $_POST['booking_time'];

// validation (basic)
if (!$service_id || !$booking_date || !$booking_time) die('Missing fields.');

// get price
$stmt = $conn->prepare("SELECT price FROM services WHERE id=? LIMIT 1");
$stmt->bind_param('i',$service_id); $stmt->execute(); $res = $stmt->get_result();
if (!$res || !$row = $res->fetch_assoc()) die('Service not found');
$total_price = $row['price'];

// check slot availability for staff (or generic if staff null)
if ($staff_id) {
    $chk = $conn->prepare("SELECT COUNT(*) AS c FROM bookings WHERE booking_date=? AND booking_time=? AND staff_id=? AND status IN ('Pending','Approved')");
    $chk->bind_param('ssi', $booking_date, $booking_time, $staff_id);
} else {
    $chk = $conn->prepare("SELECT COUNT(*) AS c FROM bookings WHERE booking_date=? AND booking_time=? AND status IN ('Pending','Approved')");
    $chk->bind_param('ss', $booking_date, $booking_time);
}
$chk->execute(); $c = $chk->get_result()->fetch_assoc()['c'] ?? 0;
if ($c > 0) die('Selected slot is not available. Please pick another time.');

// insert booking
$ins = $conn->prepare("INSERT INTO bookings (user_id,service_id,staff_id,gender,booking_date,booking_time,total_price,status) VALUES (?,?,?,?,?,?,?, 'Pending')");
$ins->bind_param('iiisssd', $user_id, $service_id, $staff_id, $gender, $booking_date, $booking_time, $total_price);
if ($ins->execute()) {
    // TODO: send confirmation email / SMS
    header('Location: /user/bookings.php?msg=booked');
    exit;
} else {
    die('DB error: ' . $conn->error);
}
