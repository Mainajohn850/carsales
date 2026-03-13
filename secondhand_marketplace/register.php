<?php
require 'db.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    if (!$name || !$email || !$password) $errors[] = 'Please fill required fields';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email';
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (name,email,phone,password) VALUES (:n,:e,:p,:pw)');
        try {
            $stmt->execute([':n'=>$name,':e'=>$email,':p'=>$phone,':pw'=>$hash]);
            header('Location: login.php'); exit;
        } catch (Exception $e) {
            $errors[] = 'Email already used or database error';
        }
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Register</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/css/style.css" rel="stylesheet"></head><body>
<?php include 'partials/navbar.php'; ?>
<div class="container mt-4"><h3>Create an account</h3>
<?php if($errors): foreach($errors as $err): ?><div class="alert alert-danger"><?php echo htmlspecialchars($err);?></div><?php endforeach; endif; ?>
<form method="post">
  <div class="mb-3"><input class="form-control" name="name" placeholder="Full name" required></div>
  <div class="mb-3"><input class="form-control" name="email" placeholder="Email" type="email" required></div>
  <div class="mb-3"><input class="form-control" name="phone" placeholder="Phone"></div>
  <div class="mb-3"><input class="form-control" name="password" placeholder="Password" type="password" required></div>
  <button class="btn btn-primary">Register</button>
</form>
</div>
<?php include 'partials/footer.php'; ?>
</body></html>
