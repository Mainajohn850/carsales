<?php
require 'db.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare('SELECT items.*, users.name AS seller_name, users.phone AS seller_phone FROM items JOIN users ON items.user_id = users.id WHERE items.id = :id LIMIT 1');
$stmt->execute([':id'=>$id]);
$it = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$it) { echo 'Item not found'; exit; }
?>
<!doctype html>
<html><head><meta charset="utf-8"><title><?php echo htmlspecialchars($it['title']);?></title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/css/style.css" rel="stylesheet"></head><body>
<?php include 'partials/navbar.php'; ?>
<div class="container mt-4">
  <div class="row">
    <div class="col-md-6">
      <?php if($it['photo'] && file_exists('uploads/'.$it['photo'])): ?>
        <img src="uploads/<?php echo htmlspecialchars($it['photo']);?>" class="img-fluid">
      <?php else: ?>
        <div style="height:300px;background:#f0f0f0;display:flex;align-items:center;justify-content:center">No image</div>
      <?php endif; ?>
    </div>
    <div class="col-md-6">
      <h2><?php echo htmlspecialchars($it['title']);?></h2>
      <p class="lead">Ksh <?php echo number_format($it['price'],2);?></p>
      <p><strong>Location:</strong> <?php echo htmlspecialchars($it['location']);?></p>
      <p><strong>Seller:</strong> <?php echo htmlspecialchars($it['seller_name']);?></p>
      <p><strong>Contact:</strong> <a href="tel:<?php echo htmlspecialchars($it['seller_phone']);?>"><?php echo htmlspecialchars($it['seller_phone']);?></a>
      <?php if($it['seller_phone']): ?> | <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/','',$it['seller_phone']);?>" target="_blank">WhatsApp</a><?php endif; ?></p>
      <hr>
      <p><?php echo nl2br(htmlspecialchars($it['description']));?></p>
    </div>
  </div>
</div>
<?php include 'partials/footer.php'; ?>
</body></html>
