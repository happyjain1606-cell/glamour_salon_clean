<?php
session_start();
require_once __DIR__ . '/../db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']); $email = trim($_POST['email']); $phone = trim($_POST['phone']); $password = $_POST['password'];
    if (!filter_var($email,FILTER_VALIDATE_EMAIL)) { $error='Invalid email'; }
    else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (name,email,phone,password) VALUES (?,?,?,?)');
        $stmt->bind_param('ssss',$name,$email,$phone,$hash);
        if ($stmt->execute()) {
            $_SESSION['user_id'] = $stmt->insert_id; $_SESSION['user_name']=$name;
            header('Location: /user/dashboard.php'); exit;
        } else { $error = 'DB error: '.$conn->error; }
    }
}
?>
<?php include __DIR__ . '/../header.php'; ?>
<main class="container">
<h1>Register</h1>
<?php if(!empty($error)) echo '<p style="color:red;">'.htmlspecialchars($error).'</p>'; ?>
<form method="post">
  <input name="name" required placeholder="Full name">
  <input name="email" required placeholder="Email">
  <input name="phone" placeholder="Phone">
  <input name="password" type="password" required placeholder="Password">
  <button class="btn" type="submit">Register</button>
</form>
</main>
<?php include __DIR__ . '/../footer.php'; ?>
