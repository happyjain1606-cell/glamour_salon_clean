<?php
require_once __DIR__ . '/../db.php';
$date = $_GET['date'] ?? null;
$time = $_GET['time'] ?? null;
$staff = isset($_GET['staff']) ? (int)$_GET['staff'] : null;
if (!$date || !$time) { echo json_encode(['ok'=>false,'msg'=>'Missing']); exit; }

if ($staff) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS c FROM bookings WHERE booking_date=? AND booking_time=? AND staff_id=? AND status IN ('Pending','Approved')");
    $stmt->bind_param('ssi',$date,$time,$staff);
} else {
    $stmt = $conn->prepare("SELECT COUNT(*) AS c FROM bookings WHERE booking_date=? AND booking_time=? AND status IN ('Pending','Approved')");
    $stmt->bind_param('ss',$date,$time);
}
$stmt->execute(); $res = $stmt->get_result()->fetch_assoc();
$available = ($res['c'] == 0);
echo json_encode(['ok'=>true,'available'=>$available]);
