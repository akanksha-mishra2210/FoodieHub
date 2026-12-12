<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-name" content="<?= csrf_token() ?>">
  <meta name="csrf-hash" content="<?= csrf_hash() ?>">
  <title>FoodNow</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php
$cartCount = 0;
if (session('user_id')) {
    $r = (new \App\Models\CartModel())->selectSum('quantity', 'total')->where('user_id', session('user_id'))->first();
    $cartCount = (int) ($r['total'] ?? 0);
}
?>
<nav class="navbar navbar-expand navbar-dark bg-danger mb-4">
  <div class="container">
    <a class="navbar-brand" href="<?= base_url() ?>">FoodNow</a>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>">Home</a></li>
      <?php if (session('user_id')): ?>
        <?php if (session('role') === 'admin'): ?>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/restaurants') ?>">Restaurants</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/orders') ?>">Orders</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('orders') ?>">My Orders</a></li>
        <?php endif; ?>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('cart') ?>">Cart (<span id="cartCount"><?= $cartCount ?></span>)</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('logout') ?>">Logout (<?= esc(session('name')) ?>)</a></li>
      <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('login') ?>">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('register') ?>">Register</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>

<div class="container">
  <?php if (session('success')): ?><div class="alert alert-success"><?= esc(session('success')) ?></div><?php endif; ?>
  <?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif; ?>
  <?php if (session('errors')): ?>
    <div class="alert alert-danger"><ul class="mb-0">
      <?php foreach (session('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
    </ul></div>
  <?php endif; ?>

  <?= $this->renderSection('content') ?>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
function csrfData(extra) {
  var d = extra || {};
  d[$('meta[name=csrf-name]').attr('content')] = $('meta[name=csrf-hash]').attr('content');
  return d;
}
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>