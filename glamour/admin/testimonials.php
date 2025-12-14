<?php
// admin/testimonials.php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/helpers.php';
require_admin();

$uploadDir = __DIR__ . '/../uploads/';
$allowedTypes = ['image/jpeg','image/jpg','image/png','image/gif'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $review = trim($_POST['review']);
    $rating = min(5, max(1, (int)$_POST['rating']));
    $imageName = null;

    if (!empty($_FILES['image']['name'])) {
        if (!in_array($_FILES['image']['type'], $allowedTypes)) { $error = "Invalid image type."; }
        else {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = 'testi_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
        }
    }

    if (empty($error)) {
        $stmt = $conn->prepare("INSERT INTO testimonials (name,review,rating,image,approved) VALUES (?,?,?,?,0)");
        $stmt->bind_param('ssis', $name, $review, $rating, $imageName);
        $stmt->execute();
        header('Location: /admin/testimonials.php'); exit;
    }
}

if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $u = $conn->prepare("UPDATE testimonials SET approved=1 WHERE id=?"); $u->bind_param('i',$id); $u->execute();
    header('Location: /admin/testimonials.php'); exit;
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $res = $conn->prepare("SELECT image FROM testimonials WHERE id=?"); $res->bind_param('i',$id); $res->execute(); $row = $res->get_result()->fetch_assoc();
    if ($row && $row['image'] && file_exists($uploadDir . $row['image'])) @unlink($uploadDir . $row['image']);
    $del = $conn->prepare("DELETE FROM testimonials WHERE id=?"); $del->bind_param('i',$id); $del->execute();
    header('Location: /admin/testimonials.php'); exit;
}

$items = $conn->query("SELECT * FROM testimonials ORDER BY created_at DESC");
include __DIR__ . '/../templates/admin_header.php';
?>

<h1>Manage Testimonials</h1>

<section class="panel">
  <h2>Add Testimonial</h2>
  <?php if (!empty($error)) echo '<p class="error">'.e($error).'</p>'; ?>
  <form method="post" enctype="multipart/form-data">
    <label>Name</label>
    <input name="name" required>
    <label>Review</label>
    <textarea name="review" required></textarea>
    <label>Rating (1-5)</label>
    <input name="rating" type="number" min="1" max="5" value="5">
    <label>Image (optional)</label>
    <input type="file" name="image" accept="image/*">
    <button class="btn" name="add" type="submit">Add</button>
  </form>
</section>

<section class="panel">
  <h2>Testimonials</h2>
  <table>
    <tr><th>#</th><th>Image</th><th>Name</th><th>Review</th><th>Rating</th><th>Approved</th><th>Actions</th></tr>
    <?php while ($t = $items->fetch_assoc()): ?>
      <tr>
        <td><?= e($t['id']) ?></td>
        <td><?php if ($t['image']): ?><img src="/uploads/<?= e($t['image']) ?>" style="height:50px"><?php endif; ?></td>
        <td><?= e($t['name']) ?></td>
        <td><?= e($t['review']) ?></td>
        <td><?= e($t['rating']) ?></td>
        <td><?= $t['approved'] ? 'Yes' : 'No' ?></td>
        <td>
          <?php if (!$t['approved']): ?><a href="/admin/testimonials.php?approve=<?= e($t['id']) ?>">Approve</a> | <?php endif; ?>
          <a href="/admin/testimonials.php?delete=<?= e($t['id']) ?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</section>

<?php include __DIR__ . '/../templates/admin_footer.php'; ?>
