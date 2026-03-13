<?php
require 'db.php';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$location = isset($_GET['location']) ? trim($_GET['location']) : '';
$min_price = isset($_GET['min_price']) ? floatval($_GET['min_price']) : 0;
$max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 0;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'title LIKE :search';
    $params[':search'] = "%$search%";
}
if ($category !== '') {
    $where[] = 'category = :category';
    $params[':category'] = $category;
}
if ($location !== '') {
    $where[] = 'location = :location';
    $params[':location'] = $location;
}
if ($min_price > 0) {
    $where[] = 'price >= :min_price';
    $params[':min_price'] = $min_price;
}
if ($max_price > 0) {
    $where[] = 'price <= :max_price';
    $params[':max_price'] = $max_price;
}

$sql = 'SELECT items.*, users.name AS seller_name FROM items JOIN users ON items.user_id = users.id';
if (count($where)) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY items.created_at DESC LIMIT 60';

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Thrift Hub</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<?php include 'partials/navbar.php'; ?>
<div class="container mt-4">
  <div class="jumbotron p-4 rounded bg-light">
    <h1>Buy & Sell Second-Hand Items</h1>
    <p class="lead">Search for items or post what you want to sell.</p>
    <form class="row g-2" method="get" action="index.php">
      <div class="col-md-5"><input name="search" class="form-control" placeholder="Search items" value="<?php echo htmlspecialchars($search);?>"></div>
      <div class="col-md-2"><input name="location" class="form-control" placeholder="Location" value="<?php echo htmlspecialchars($location);?>"></div>
      <div class="col-md-2"><input name="min_price" type="number" class="form-control" placeholder="Min price" value="<?php echo htmlspecialchars($min_price);?>"></div>
      <div class="col-md-2"><input name="max_price" type="number" class="form-control" placeholder="Max price" value="<?php echo htmlspecialchars($max_price);?>"></div>
      <div class="col-md-1"><button class="btn btn-primary w-100">Search</button></div>
    </form>
  </div>

  <div class="my-3">
    <a href="post_item.php" class="btn btn-success">+ Post Your Item for Free</a>
  </div>

  <h3>Recent Listings</h3>
  <div class="row">
    <?php foreach($items as $it): ?>
      <div class="col-md-3 col-sm-6 mb-4">
        <div class="card h-100">
          <?php if($it['photo'] && file_exists('uploads/'.$it['photo'])): ?>
            <img src="uploads/<?php echo htmlspecialchars($it['photo']);?>" class="card-img-top" style="height:200px;object-fit:cover">
          <?php else: ?>
            <div style="height:200px;background:#f0f0f0;display:flex;align-items:center;justify-content:center">No image</div>
          <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title"><?php echo htmlspecialchars($it['title']);?></h5>
            <p class="card-text">Ksh <?php echo number_format($it['price'],2);?> • <?php echo htmlspecialchars($it['location']);?></p>
            <p class="card-text small text-muted">Seller: <?php echo htmlspecialchars($it['seller_name']);?></p>
            <a href="view_item.php?id=<?php echo $it['id'];?>" class="btn btn-outline-primary btn-sm">View</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php include 'partials/footer.php'; ?>
</body>
</html>
