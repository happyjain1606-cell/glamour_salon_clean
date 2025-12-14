<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    $stmt = $conn->prepare("SELECT id,name,password,role FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param('s', $email); $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $row = $res->fetch_assoc()) {
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['role'] = $row['role'] ?? 'user';
            header('Location: /user/dashboard.php'); exit;
        }
    }
    $error = 'Invalid credentials';
}
include __DIR__ . '/../header.php';
?>
<main class="container">
  <h1>Login</h1>
  <?php if (!empty($error)) echo '<p class="error">'.e($error).'</p>'; ?>
  <form method="post" class="auth-form">
    <input name="email" required placeholder="Email">
    <input name="password" type="password" required placeholder="Password">
    <button class="btn primary" type="submit">Login</button>
  </form>
  <p>Don't have an account? <a href="register.php">Register</a></p>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
