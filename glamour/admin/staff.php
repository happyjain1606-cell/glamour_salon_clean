<?php
// admin/staff.php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/helpers.php';
require_admin();

$uploadDir = __DIR__ . '/../uploads/';
$allowedTypes = ['image/jpeg','image/jpg','image/png','image/gif'];

// Handle Add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = trim($_POST['name']);
    $speciality = trim($_POST['speciality']);
    $experience = trim($_POST['experience']);
    $rating = is_numeric($_POST['rating']) ? (float)$_POST['rating'] : 0;

    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        if (!in_array($_FILES['image']['type'], $allowedTypes)) {
            $error = "Invalid image type.";
        } else {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = 'staff_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
        }
    }

    if (empty($error)) {
        $stmt = $conn->prepare("INSERT INTO staff (name,speciality,experience,rating,image) VALUES (?,?,?,?,?)");
        $stmt->bind_param('sssds', $name, $speciality, $experience, $rating, $imageName);
        $stmt->execute();
        header('Location: /admin/staff.php'); exit;
    }
}

// Handle Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = (int)$_POST['id'];
    $name = trim($_POST['name']);
    $speciality = trim($_POST['speciality']);
    $experience = trim($_POST['experience']);
    $rating = is_numeric($_POST['rating']) ? (float)$_POST['rating'] : 0;

    // fetch existing image
    $oldImg = $conn->query("SELECT image FROM staff WHERE id=" . $id)->fetch_assoc()['image'] ?? null;
    $imageName = $oldImg;

    if (!empty($_FILES['image']['name'])) {
        if (!in_array($_FILES['image']['type'], $allowedTypes)) {
            $error = "Invalid image type.";
        } else {
            // remove old
            if ($oldImg && file_exists($uploadDir . $oldImg)) @unlink($uploadDir . $oldImg);
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = 'staff_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
        }
    }

    if (empty($error)) {
        $upd = $conn->prepare("UPDATE staff SET name=?, speciality=?, experience=?, rating=?, image=? WHERE id=?");
        $upd->bind_param('sss dsi', $name, $speciality, $experience, $rating, $imageName, $id);
        // NOTE: above bind types may throw if types mismatched, use simpler binding below
        $upd = $conn->prepare("UPDATE staff SET name=?, speciality=?, experience=?, rating=?, image=? WHERE id=?");
        $upd->bind_param('sssdsi', $name, $speciality, $experience, $rating, $imageName, $id);
        $upd->execute();
        header('Location: /admin/staff.php'); exit;
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $res = $conn->prepare("SELECT image FROM staff WHERE id=? LIMIT 1");
    $res->bind_param('i',$id); $res->execute(); $row = $res->get_result()->fetch_assoc();
    if ($row && $row['image'] && file_exists($uploadDir . $row['image'])) @unlink($uploadDir . $row['image']);
    $del = $conn->prepare("DELETE FROM staff WHERE id=?");
    $del->bind_param('i',$id); $del->execute();
    header('Location: /admin/staff.php'); exit;
}

// Fetch for list or edit
$staffList = $conn->query("SELECT * FROM staff ORDER BY created_at DESC");
$editItem = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM staff WHERE id=? LIMIT 1");
    $stmt->bind_param('i',$id); $stmt->execute(); $editItem = $stmt->get_result()->fetch_assoc();
}

include __DIR__ . '/../templates/admin_header.php';
?>

<h1>Manage Staff</h1>

<section class="panel">
  <h2><?= $editItem ? 'Edit Staff' : 'Add Staff' ?></h2>
  <?php if (!empty($error)) echo '<p class="error">'.e($error).'</p>'; ?>
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="action" value="<?= $editItem ? 'edit' : 'add' ?>">
    <?php if ($editItem): ?><input type="hidden" name="id" value="<?= e($editItem['id']) ?>"><?php endif; ?>
    <label>Name</label>
    <input name="name" required value="<?= e($editItem['name'] ?? '') ?>">
    <label>Speciality</label>
    <input name="speciality" required value="<?= e($editItem['speciality'] ?? '') ?>">
    <label>Experience (e.g., 5 years)</label>
    <input name="experience" value="<?= e($editItem['experience'] ?? '') ?>">
    <label>Rating (0-5)</label>
    <input name="rating" type="number" step="0.1" min="0" max="5" value="<?= e($editItem['rating'] ?? '4.5') ?>">
    <label>Image (optional)</label>
    <input type="file" name="image" accept="image/*">
    <?php if (!empty($editItem['image'])): ?>
      <p>Current: <img src="/uploads/<?= e($editItem['image']) ?>" alt="" style="height:60px"></p>
    <?php endif; ?>
    <button class="btn"><?= $editItem ? 'Save Changes' : 'Add Staff' ?></button>
    <?php if ($editItem): ?><a class="btn" href="/admin/staff.php">Cancel</a><?php endif; ?>
  </form>
</section>

<section class="panel">
  <h2>Staff List</h2>
  <table>
    <tr><th>#</th><th>Image</th><th>Name</th><th>Speciality</th><th>Experience</th><th>Rating</th><th>Actions</th></tr>
    <?php while ($r = $staffList->fetch_assoc()): ?>
      <tr>
        <td><?= e($r['id']) ?></td>
        <td><?php if ($r['image']): ?><img src="/uploads/<?= e($r['image']) ?>" style="height:50px"><?php endif; ?></td>
        <td><?= e($r['name']) ?></td>
        <td><?= e($r['speciality']) ?></td>
        <td><?= e($r['experience']) ?></td>
        <td><?= e($r['rating']) ?></td>
        <td>
          <a href="/admin/staff.php?edit=<?= e($r['id']) ?>">Edit</a> |
          <a href="/admin/staff.php?delete=<?= e($r['id']) ?>" onclick="return confirm('Delete staff?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</section>

<?php include __DIR__ . '/../templates/admin_footer.php'; ?>
