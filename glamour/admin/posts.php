<?php
// admin/posts.php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/helpers.php';
require_admin();

$uploadDir = __DIR__ . '/../uploads/';
$allowedTypes = ['image/jpeg','image/jpg','image/png','image/gif'];

function slugify($text){
  $text = preg_replace('~[^\pL\d]+~u', '-', $text);
  $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
  $text = preg_replace('~[^-\w]+~', '', $text);
  $text = trim($text, '-');
  $text = preg_replace('~-+~', '-', $text);
  $text = strtolower($text);
  if (empty($text)) return 'post-'.time();
  return $text;
}

// Handle add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $slug = slugify($title);
    // ensure unique slug
    $count = 0;
    $orig = $slug;
    while (true) {
        $chk = $conn->prepare("SELECT COUNT(*) as c FROM posts WHERE slug=?");
        $chk->bind_param('s',$slug); $chk->execute(); $c = $chk->get_result()->fetch_assoc()['c'] ?? 0;
        if ($c == 0) break;
        $count++; $slug = $orig . '-' . $count;
    }

    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        if (!in_array($_FILES['image']['type'], $allowedTypes)) $error = 'Invalid image type.';
        else {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = 'post_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
        }
    }

    if (empty($error)) {
        $ins = $conn->prepare("INSERT INTO posts (title,slug,content,image) VALUES (?,?,?,?)");
        $ins->bind_param('ssss', $title, $slug, $content, $imageName);
        $ins->execute();
        header('Location: /admin/posts.php'); exit;
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $res = $conn->prepare("SELECT image FROM posts WHERE id=?"); $res->bind_param('i',$id); $res->execute(); $row = $res->get_result()->fetch_assoc();
    if ($row && $row['image'] && file_exists($uploadDir . $row['image'])) @unlink($uploadDir . $row['image']);
    $del = $conn->prepare("DELETE FROM posts WHERE id=?"); $del->bind_param('i',$id); $del->execute();
    header('Location: /admin/posts.php'); exit;
}

// Handle edit (simple flow: GET load, POST save)
$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM posts WHERE id=? LIMIT 1"); $stmt->bind_param('i',$id); $stmt->execute(); $edit = $stmt->get_result()->fetch_assoc();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $slug = slugify($title);

    // ensure unique slug excluding current id
    $count = 0; $orig = $slug;
    while (true) {
        $chk = $conn->prepare("SELECT COUNT(*) as c FROM posts WHERE slug=? AND id<>?");
        $chk->bind_param('si', $slug, $id); $chk->execute(); $c = $chk->get_result()->fetch_assoc()['c'] ?? 0;
        if ($c == 0) break;
        $count++; $slug = $orig . '-' . $count;
    }

    $oldImg = $conn->query("SELECT image FROM posts WHERE id=".$id)->fetch_assoc()['image'] ?? null;
    $imageName = $oldImg;
    if (!empty($_FILES['image']['name'])) {
        if (!in_array($_FILES['image']['type'], $allowedTypes)) { $error = 'Invalid image type.'; }
        else {
            if ($oldImg && file_exists($uploadDir . $oldImg)) @unlink($uploadDir . $oldImg);
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = 'post_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
        }
    }

    if (empty($error)) {
        $upd = $conn->prepare("UPDATE posts SET title=?, slug=?, content=?, image=? WHERE id=?");
        $upd->bind_param('ssssi', $title, $slug, $content, $imageName, $id);
        $upd->execute();
        header('Location: /admin/posts.php'); exit;
    }
}

$posts = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
include __DIR__ . '/../templates/admin_header.php';
?>

<h1>Manage Blog Posts</h1>

<section class="panel">
  <h2><?= $edit ? 'Edit Post' : 'Add Post' ?></h2>
  <?php if (!empty($error)) echo '<p class="error">'.e($error).'</p>'; ?>
  <form method="post" enctype="multipart/form-data">
    <?php if ($edit): ?><input type="hidden" name="id" value="<?= e($edit['id']) ?>"><?php endif; ?>
    <label>Title</label>
    <input name="title" required value="<?= e($edit['title'] ?? '') ?>">
    <label>Content</label>
    <textarea name="content" rows="8"><?= e($edit['content'] ?? '') ?></textarea>
    <label>Featured Image (optional)</label>
    <input type="file" name="image" accept="image/*">
    <?php if (!empty($edit['image'])): ?><p>Current: <img src="/uploads/<?= e($edit['image']) ?>" style="height:60px"></p><?php endif; ?>
    <button class="btn" name="<?= $edit ? 'edit' : 'add' ?>" type="submit"><?= $edit ? 'Save Post' : 'Create Post' ?></button>
    <?php if ($edit): ?><a class="btn" href="/admin/posts.php">Cancel</a><?php endif; ?>
  </form>
</section>

<section class="panel">
  <h2>Posts</h2>
  <table>
    <tr><th>#</th><th>Title</th><th>Slug</th><th>Image</th><th>Created</th><th>Actions</th></tr>
    <?php while ($p = $posts->fetch_assoc()): ?>
      <tr>
        <td><?= e($p['id']) ?></td>
        <td><?= e($p['title']) ?></td>
        <td><?= e($p['slug']) ?></td>
        <td><?php if ($p['image']): ?><img src="/uploads/<?= e($p['image']) ?>" style="height:50px"><?php endif; ?></td>
        <td><?= e($p['created_at']) ?></td>
        <td>
          <a href="/admin/posts.php?edit=<?= e($p['id']) ?>">Edit</a> |
          <a href="/admin/posts.php?delete=<?= e($p['id']) ?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</section>

<?php include __DIR__ . '/../templates/admin_footer.php'; ?>
