<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/helpers.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $name = $_POST['name']; $price = (float)$_POST['price']; $duration = (int)$_POST['duration']; $category = $_POST['category'];
        $stmt = $conn->prepare("INSERT INTO services (name,description,price,duration,category) VALUES (?,?,?,?,?)");
        $stmt->bind_param('ssdis', $name, $_POST['description'], $price, $duration, $category);
        $stmt->execute();
        header('Location: /admin/services.php'); exit;
    } elseif (isset($_POST['delete'])) {
        $id = (int)$_POST['id'];
        $del = $conn->prepare("DELETE FROM services WHERE id=?");
        $del->bind_param('i', $id); $del->execute();
        header('Location: /admin/services.php'); exit;
    }
}

$services = $conn->query("SELECT * FROM services ORDER BY created_at DESC");
include __DIR__ . '/../templates/admin_header.php';
?>
<h1>Manage Services</h1>
<form method="post">
  <input name="name" placeholder="Service name" required>
  <input name="price" placeholder="Price" required>
  <input name="duration" placeholder="Duration (min)" required>
  <input name="category" placeholder="Category">
  <textarea name="description" placeholder="Description"></textarea>
  <button class="btn" name="add" type="submit">Add Service</button>
</form>

<h2>Existing services</h2>
<table>
  <tr><th>#</th><th>Name</th><th>Price</th><th>Actions</th></tr>
  <?php while ($s = $services->fetch_assoc()): ?>
    <tr>
      <td><?= e($s['id']) ?></td>
      <td><?= e($s['name']) ?></td>
      <td>₹<?= e($s['price']) ?></td>
      <td>
        <a href="/admin/edit_service.php?id=<?= e($s['id']) ?>">Edit</a>
        <form method="post" style="display:inline">
          <input type="hidden" name="id" value="<?= e($s['id']) ?>">
          <button name="delete" onclick="return confirm('Delete?')">Delete</button>
        </form>
      </td>
    </tr>
  <?php endwhile; ?>
</table>

<?php include __DIR__ . '/../templates/admin_footer.php'; ?>
