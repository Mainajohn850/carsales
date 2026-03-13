<?php
require 'db.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $stmt = $conn->prepare('SELECT * FROM users WHERE email = :e LIMIT 1');
    $stmt->execute([':e'=>$email]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($u && password_verify($password, $u['password'])) {
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['user_name'] = $u['name'];
        header('Location: index.php'); exit;
    } else {
        $errors[] = 'Invalid credentials';
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Login</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/css/style.css" rel="stylesheet"></head><body>
<?php include 'partials/navbar.php'; ?>
<div class="container mt-4"><h3>Login</h3>
<?php if($errors): foreach($errors as $err): ?><div class="alert alert-danger"><?php echo htmlspecialchars($err);?></div><?php endforeach; endif; ?>
<form method="post">
  <div class="mb-3"><input class="form-control" name="email" placeholder="Email" type="email" required></div>
  <div class="mb-3"><input class="form-control" name="password" placeholder="Password" type="password" required></div>
  <button class="btn btn-primary">Login</button>
</form>
</div>
<?php include 'partials/footer.php'; ?>
</body></html>
