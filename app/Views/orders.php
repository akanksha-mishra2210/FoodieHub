<?php /** @var array $orders */ /** @var array $itemsByOrder */ ?>
<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
$labels = [
    'placed'           => ['Order placed', 'primary'],
    'preparing'        => ['Preparing', 'warning'],
    'out_for_delivery' => ['Out for delivery', 'info'],
    'delivered'        => ['Delivered', 'success'],
    'failed'           => ['Payment failed', 'danger'],
];
?>
<h3>My orders</h3>
<?php if (! $orders): ?>
  <p>You haven't placed any orders yet.</p>
  <a href="<?= base_url() ?>" class="btn btn-danger">Browse restaurants</a>
<?php endif; ?>

<?php foreach ($orders as $o): ?>
  <?php [$text, $color] = $labels[$o['status']] ?? [$o['status'], 'secondary']; ?>
  <div class="card mb-3"><div class="card-body">
    <div class="d-flex justify-content-between">
      <div>
        <strong>Order #<?= $o['id'] ?></strong> · <?= esc($o['restaurant_name']) ?>
        <div class="text-muted small"><?= esc($o['created_at']) ?></div>
      </div>
      <span class="badge bg-<?= $color ?> status-badge align-self-start" data-id="<?= $o['id'] ?>"><?= $text ?></span>
    </div>
    <ul class="mb-2 mt-2">
      <?php foreach ($itemsByOrder[$o['id']] ?? [] as $it): ?>
        <li><?= esc($it['dish_name']) ?> × <?= $it['quantity'] ?> (₹<?= number_format($it['price'] * $it['quantity'], 2) ?>)</li>
      <?php endforeach; ?>
    </ul>
    <div class="small text-muted">Delivery: <?= nl2br(esc($o['address'])) ?></div>
    <div class="fw-bold mt-1">
      Total: ₹<?= number_format($o['total'], 2) ?>
      <span class="badge bg-secondary ms-2"><?= $o['payment_method'] === 'cod' ? 'Cash on Delivery' : 'Paid online' ?></span>
    </div>
  </div></div>
<?php endforeach; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
var labels = {
  placed: ['Order placed', 'primary'], preparing: ['Preparing', 'warning'],
  out_for_delivery: ['Out for delivery', 'info'], delivered: ['Delivered', 'success'],
  failed: ['Payment failed', 'danger']
};
function refreshStatus() {
  $.getJSON('<?= base_url('orders/status') ?>', function (rows) {
    rows.forEach(function (r) {
      var l = labels[r.status] || [r.status, 'secondary'];
      $('.status-badge[data-id=' + r.id + ']')
        .attr('class', 'badge bg-' + l[1] + ' status-badge align-self-start').text(l[0]);
    });
  });
}
setInterval(refreshStatus, 10000);
</script>
<?= $this->endSection() ?>