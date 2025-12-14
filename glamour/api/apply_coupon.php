<?php
require_once __DIR__ . '/../db.php';
$code = trim($_GET['code'] ?? '');
$total = (float)($_GET['total'] ?? 0);
if (!$code) { echo json_encode(['ok'=>false,'msg'=>'No code']); exit; }

$stmt = $conn->prepare("SELECT * FROM offers WHERE code=? AND active=1 LIMIT 1");
$stmt->bind_param('s',$code); $stmt->execute(); $offer = $stmt->get_result()->fetch_assoc();
if (!$offer) { echo json_encode(['ok'=>false,'msg'=>'Invalid or expired']); exit; }

if (!empty($offer['expiry']) && strtotime($offer['expiry']) < time()) {
    echo json_encode(['ok'=>false,'msg'=>'Expired']); exit;
}

$discount = 0;
if ($offer['discount_type'] === 'percent') {
    $discount = ($offer['discount_value'] / 100) * $total;
} else {
    $discount = (float)$offer['discount_value'];
}
if ($offer['min_spend'] && $total < $offer['min_spend']) {
    echo json_encode(['ok'=>false,'msg'=>'Minimum spend not met']); exit;
}

echo json_encode(['ok'=>true,'discount'=>round($discount,2),'new_total'=>round($total - $discount,2)]);
