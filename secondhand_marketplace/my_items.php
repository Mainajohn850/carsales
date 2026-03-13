<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$stmt = $conn->prepare('SELECT * FROM items WHERE user_id = :uid ORDER BY created_at DESC');
$stmt->execute([':uid'=>$_SESSION['user_id']]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>My Listings</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/css/style.css" rel="stylesheet"></head><body>
<?php include 'partials/navbar.php'; ?>
<div class="container mt-4">
  <h3>My Listings</h3>
  <a href="post_item.php" class="btn btn-success mb-3">Post New Item</a>
  <div class="row">
    <?php foreach($items as $it): ?>
      <div class="col-md-4 mb-3">
        <div class="card">
          <?php if($it['photo'] && file_exists('uploads/'.$it['photo'])): ?>
            <img src="uploads/<?php echo htmlspecialchars($it['photo']);?>" class="card-img-top" style="height:180px;object-fit:cover">
          <?php endif; ?>
          <div class="card-body">
            <h5><?php echo htmlspecialchars($it['title']);?></h5>
            <p>Ksh <?php echo number_format($it['price'],2);?></p>
            <a href="view_item.php?id=<?php echo $it['id'];?>" class="btn btn-sm btn-primary">View</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php include 'partials/footer.php'; ?>
</body></html>
