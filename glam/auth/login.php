<?php
session_start();
require_once __DIR__ . '/../db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email']; $password = $_POST['password'];
    $stmt = $conn->prepare('SELECT id,name,password FROM users WHERE email=?');
    $stmt->bind_param('s',$email); $stmt->execute(); $res=$stmt->get_result();
    if ($res && $row = $res->fetch_assoc() && password_verify($password,$row['password'])) {
        // won't reach here due to PHP precedence; handle properly below
    }
    // proper check
    $stmt = $conn->prepare('SELECT id,name,password FROM users WHERE email=?');
    $stmt->bind_param('s',$email); $stmt->execute(); $res=$stmt->get_result();
    if ($res && $row = $res->fetch_assoc()) {
        if (password_verify($password,$row['password'])) {
            $_SESSION['user_id']=$row['id']; $_SESSION['user_name']=$row['name'];
            header('Location: /user/dashboard.php'); exit;
        } else { $error='Invalid credentials'; }
    } else { $error='Invalid credentials'; }
}
?>
<?php include __DIR__ . '/../header.php'; ?>
<main class="container">
<h1>Login</h1>
<?php if(!empty($error)) echo '<p style="color:red;">'.htmlspecialchars($error).'</p>'; ?>
<form method="post">
  <input name="email" required placeholder="Email">
  <input name="password" type="password" required placeholder="Password">
  <button class="btn" type="submit">Login</button>
</form>
<p>Don't have an account? <a href="register.php">Register</a></p>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
