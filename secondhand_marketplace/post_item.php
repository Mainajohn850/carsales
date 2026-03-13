<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php'); exit;
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title']);
  $category = trim($_POST['category']);
  $price = floatval($_POST['price']);
  $location = trim($_POST['location']);
  $description = trim($_POST['description']);
  $photo_name = '';

  if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
    $photo_name = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__ . '/uploads/' . $photo_name);
  }

  if (!$title || !$price) $errors[] = 'Please provide title and price';

  if (empty($errors)) {
    $stmt = $conn->prepare('INSERT INTO items (user_id,title,category,price,location,description,photo) VALUES (:uid,:t,:c,:p,:l,:d,:ph)');
    $stmt->execute([
      ':uid'=>$_SESSION['user_id'],
      ':t'=>$title, ':c'=>$category, ':p'=>$price, ':l'=>$location, ':d'=>$description, ':ph'=>$photo_name
    ]);
    header('Location: my_items.php'); exit;
  }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Post Item</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/css/style.css" rel="stylesheet"></head><body>
<?php include 'partials/navbar.php'; ?>
<div class="container mt-4"><h3>Post an item</h3>
<?php if($errors): foreach($errors as $err): ?><div class="alert alert-danger"><?php echo htmlspecialchars($err);?></div><?php endforeach; endif; ?>
<form method="post" enctype="multipart/form-data">
  <div class="mb-3"><input class="form-control" name="title" placeholder="Item title" required></div>
  <div class="mb-3"><input class="form-control" name="category" placeholder="Category"></div>
  <div class="mb-3"><input class="form-control" name="price" placeholder="Price (e.g., 1500)" type="number" step="0.01" required></div>
  <div class="mb-3"><input class="form-control" name="location" placeholder="Location"></div>
  <div class="mb-3"><textarea class="form-control" name="description" placeholder="Description"></textarea></div>
  <div class="mb-3"><input class="form-control" name="photo" type="file" accept="image/*"></div>
  <button class="btn btn-success">Post Item</button>
</form>
</div>
<?php include 'partials/footer.php'; ?>
</body></html>
