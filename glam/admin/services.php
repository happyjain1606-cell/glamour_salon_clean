<?php
session_start();
require_once '../db.php';
include '../header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = $_POST['name']; $price = $_POST['price']; $duration = $_POST['duration']; $cat = $_POST['category'];
    $stmt = $conn->prepare('INSERT INTO services (name,price,duration,category) VALUES (?,?,?,?)');
    $stmt->bind_param('sdds',$name,$price,$duration,$cat); $stmt->execute();
    header('Location: /admin/services.php'); exit;
}
$services = $conn->query('SELECT * FROM services ORDER BY created_at DESC');
?>
<main class="container">
  <h1>Services</h1>
  <form method="post">
    <input name="name" placeholder="Service name" required>
    <input name="price" placeholder="Price" required>
    <input name="duration" placeholder="Duration (min)" required>
    <input name="category" placeholder="Category">
    <button name="add" class="btn">Add Service</button>
  </form>
  <h2>Existing</h2>
  <table>
    <tr><th>#</th><th>Name</th><th>Price</th></tr>
    <?php while ($s = $services->fetch_assoc()): ?>
      <tr><td><?php echo htmlspecialchars($s['id']); ?></td><td><?php echo htmlspecialchars($s['name']); ?></td><td>₹<?php echo htmlspecialchars($s['price']); ?></td></tr>
    <?php endwhile; ?>
  </table>
</main>
<?php include '../footer.php'; ?>
