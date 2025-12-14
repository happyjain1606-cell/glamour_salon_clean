<?php
// admin/gallery.php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/helpers.php';
require_admin();

$uploadDir = __DIR__ . '/../uploads/';
$allowedTypes = ['image/jpeg','image/jpg','image/png','image/gif'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $category = trim($_POST['category'] ?? 'General');
    $caption = trim($_POST['caption'] ?? '');
    if (empty($_FILES['image']['name'])) { $error = 'Please choose an image.'; }
    elseif (!in_array($_FILES['image']['type'], $allowedTypes)) { $error = 'Invalid image type.'; }
    else {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $img = 'gallery_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $img);
        $stmt = $conn->prepare("INSERT INTO gallery (image,category,caption) VALUES (?,?,?)");
        $stmt->bind_param('sss', $img, $category, $caption);
        $stmt->execute();
        header('Location: /admin/gallery.php'); exit;
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $res = $conn->prepare("SELECT image FROM gallery WHERE id=? LIMIT 1"); $res->bind_param('i',$id); $res->execute();
    $row = $res->get_result()->fetch_assoc();
    if ($row && $row['image'] && file_exists($uploadDir . $row['image'])) @unlink($uploadDir . $row['image']);
    $del = $conn->prepare("DELETE FROM gallery WHERE id=?"); $del->bind_param('i',$id); $del->execute();
    header('Location: /admin/gallery.php'); exit;
}

$items = $conn->query("SELECT * FROM gallery ORDER BY created_at DESC");
include __DIR__ . '/../templates/admin_header.php';
?>

<h1>Manage Gallery</h1>

<section class="panel">
  <h2>Add Image</h2>
  <?php if (!empty($error)) echo '<p class="error">'.e($error).'</p>'; ?>
  <form method="post" enctype="multipart/form-data">
    <label>Category</label>
    <input name="category" placeholder="e.g., Bridal, Haircut" value="">
    <label>Caption</label>
    <input name="caption" placeholder="Caption (optional)">
    <label>Image</label>
    <input type="file" name="image" accept="image/*" required>
    <button class="btn" name="add" type="submit">Upload</button>
  </form>
</section>

<section class="panel">
  <h2>Gallery Items</h2>
  <table>
    <tr><th>#</th><th>Thumb</th><th>Category</th><th>Caption</th><th>Actions</th></tr>
    <?php while ($g = $items->fetch_assoc()): ?>
      <tr>
        <td><?= e($g['id']) ?></td>
        <td><?php if ($g['image']): ?><img src="/uploads/<?= e($g['image']) ?>" style="height:60px"><?php endif; ?></td>
        <td><?= e($g['category']) ?></td>
        <td><?= e($g['caption']) ?></td>
        <td>
          <a href="/uploads/<?= e($g['image']) ?>" target="_blank">View</a> |
          <a href="/admin/gallery.php?delete=<?= e($g['id']) ?>" onclick="return confirm('Delete image?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</section>

<?php include __DIR__ . '/../templates/admin_footer.php'; ?>
