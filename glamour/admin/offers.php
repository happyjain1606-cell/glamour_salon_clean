<?php
// admin/offers.php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/helpers.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $title = trim($_POST['title']);
    $code = trim($_POST['code']);
    $discount_type = $_POST['discount_type'] === 'amount' ? 'amount' : 'percent';
    $discount_value = (float)$_POST['discount_value'];
    $min_spend = (float)$_POST['min_spend'];
    $expiry = !empty($_POST['expiry']) ? $_POST['expiry'] : null;
    $active = isset($_POST['active']) ? 1 : 0;

    // basic uniqueness check for code
    $chk = $conn->prepare("SELECT COUNT(*) AS c FROM offers WHERE code=?");
    $chk->bind_param('s',$code); $chk->execute(); $c = $chk->get_result()->fetch_assoc()['c'] ?? 0;
    if ($c > 0) $error = "Code already exists.";

    if (empty($error)) {
        $ins = $conn->prepare("INSERT INTO offers (title,code,discount_type,discount_value,min_spend,expiry,active) VALUES (?,?,?,?,?,?,?)");
        $ins->bind_param('ssddssi', $title, $code, $discount_type, $discount_value, $min_spend, $expiry, $active);
        $ins->execute();
        header('Location: /admin/offers.php'); exit;
    }
}

if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $cur = $conn->query("SELECT active FROM offers WHERE id=".$id)->fetch_assoc()['active'] ?? 0;
    $upd = $conn->prepare("UPDATE offers SET active=? WHERE id=?"); $new = $cur ? 0 : 1; $upd->bind_param('ii', $new, $id); $upd->execute();
    header('Location: /admin/offers.php'); exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $del = $conn->prepare("DELETE FROM offers WHERE id=?"); $del->bind_param('i',$id); $del->execute();
    header('Location: /admin/offers.php'); exit;
}

$offers = $conn->query("SELECT * FROM offers ORDER BY created_at DESC");
include __DIR__ . '/../templates/admin_header.php';
?>

<h1>Manage Offers / Coupons</h1>

<section class="panel">
  <h2>Create Offer / Coupon</h2>
  <?php if (!empty($error)) echo '<p class="error">'.e($error).'</p>'; ?>
  <form method="post">
    <label>Title</label>
    <input name="title" required>
    <label>Code (unique)</label>
    <input name="code" required>
    <label>Type</label>
    <select name="discount_type">
      <option value="percent">Percent</option>
      <option value="amount">Fixed Amount</option>
    </select>
    <label>Discount Value (percent or amount)</label>
    <input name="discount_value" type="number" step="0.01" required>
    <label>Minimum Spend (optional)</label>
    <input name="min_spend" type="number" step="0.01" value="0">
    <label>Expiry (optional)</label>
    <input name="expiry" type="date">
    <label><input type="checkbox" name="active" checked> Active</label>
    <button class="btn" name="add" type="submit">Create</button>
  </form>
</section>

<section class="panel">
  <h2>Offers</h2>
  <table>
    <tr><th>#</th><th>Title</th><th>Code</th><th>Discount</th><th>Min Spend</th><th>Expiry</th><th>Active</th><th>Actions</th></tr>
    <?php while ($o = $offers->fetch_assoc()): ?>
      <tr>
        <td><?= e($o['id']) ?></td>
        <td><?= e($o['title']) ?></td>
        <td><?= e($o['code']) ?></td>
        <td><?= e($o['discount_type'] === 'percent' ? $o['discount_value'].'%' : '₹'.$o['discount_value']) ?></td>
        <td><?= e($o['min_spend']) ?></td>
        <td><?= e($o['expiry']) ?></td>
        <td><?= $o['active'] ? 'Yes' : 'No' ?></td>
        <td>
          <a href="/admin/offers.php?toggle=<?= e($o['id']) ?>"><?= $o['active'] ? 'Deactivate' : 'Activate' ?></a> |
          <a href="/admin/offers.php?delete=<?= e($o['id']) ?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</section>

<?php include __DIR__ . '/../templates/admin_footer.php'; ?>
