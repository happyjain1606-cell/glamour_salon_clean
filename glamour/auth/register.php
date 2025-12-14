<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../inc/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $pass  = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email';
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name,email,phone,password) VALUES (?,?,?,?)");
        $stmt->bind_param('ssss', $name, $email, $phone, $hash);
        if ($stmt->execute()) {
            $_SESSION['user_id'] = $stmt->insert_id;
            $_SESSION['user_name'] = $name;
            $_SESSION['role'] = 'user';
            header('Location: /user/dashboard.php'); exit;
        } else {
            $error = 'Registration failed: ' . $conn->error;
        }
    }
}
include __DIR__ . '/../header.php';
?>
<main class="container">
  <h1>Register</h1>
  <?php if (!empty($error)) echo '<p class="error">'.e($error).'</p>'; ?>
  <form method="post" class="auth-form">
    <input name="name" required placeholder="Full name">
    <input name="email" required placeholder="Email">
    <input name="phone" placeholder="Phone">
    <input name="password" type="password" required placeholder="Password">
    <button class="btn primary" type="submit">Register</button>
  </form>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
