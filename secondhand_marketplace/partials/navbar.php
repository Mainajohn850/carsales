<?php
$logged_in = isset($_SESSION['user_id']);
$user_name = $logged_in ? ($_SESSION['user_name'] ?? '') : '';
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
  <div class="container">
    <a class="navbar-brand" href="index.php">SecondHand Market</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navmenu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navmenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <?php if($logged_in): ?>
          <li class="nav-item"><a class="nav-link" href="post_item.php">Post Item</a></li>
          <li class="nav-item"><a class="nav-link" href="my_items.php">My Listings</a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php">Logout (<?php echo htmlspecialchars($user_name);?>)</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="register.php">Sign Up</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
