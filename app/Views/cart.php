<?php /** @var array $items */ /** @var float $subtotal */ /** @var float $fee */ /** @var int $freeAbove */ ?>
<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h3>Your cart</h3>

<?php if (! $items): ?>
  <p>Your cart is empty.</p>
  <a href="<?= base_url() ?>" class="btn btn-danger">Browse restaurants</a>
<?php else: ?>
<table class="table align-middle">
  <tr><th>Dish</th><th>Price</th><th style="width:140px">Qty</th><th>Total</th><th></th></tr>
  <?php foreach ($items as $i): ?>
  <tr>
    <td><?= esc($i['name']) ?></td>
    <td>₹<?= number_format($i['price'], 2) ?></td>
    <td><input type="number" min="1" max="20" class="form-control qty" data-id="<?= $i['id'] ?>" value="<?= $i['quantity'] ?>"></td>
    <td>₹<?= number_format($i['price'] * $i['quantity'], 2) ?></td>
    <td><button class="btn btn-sm btn-outline-danger remove" data-id="<?= $i['id'] ?>">Remove</button></td>
  </tr>
  <?php endforeach; ?>
</table>

<div class="d-flex justify-content-between align-items-start">
  <div>
    <a href="<?= base_url('restaurant/' . $items[0]['restaurant_id']) ?>" class="btn btn-outline-secondary">&larr; Add more items</a>
    <a href="<?= base_url() ?>" class="btn btn-outline-secondary">All restaurants</a>
  </div>
  <div class="text-end">
    <p class="mb-1">Subtotal: ₹<?= number_format($subtotal, 2) ?></p>
    <p class="mb-1">Delivery fee:
      <?php if ($fee > 0): ?>
        ₹<?= number_format($fee, 2) ?>
        <br><small class="text-success">Free delivery on orders above ₹<?= $freeAbove ?></small>
      <?php else: ?>
        <span class="text-success fw-bold">FREE</span>
      <?php endif; ?>
    </p>
    <h5>Total: ₹<?= number_format($subtotal + $fee, 2) ?></h5>
    <a href="<?= base_url('checkout') ?>" class="btn btn-danger">Proceed to checkout</a>
  </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$('.qty').on('change', function () {
  $.post('<?= base_url('cart/update') ?>', csrfData({id: $(this).data('id'), quantity: $(this).val()}), function () {
    location.reload();
  }, 'json');
});
$('.remove').on('click', function () {
  $.post('<?= base_url('cart/remove') ?>', csrfData({id: $(this).data('id')}), function () {
    location.reload();
  }, 'json');
});
</script>
<?= $this->endSection() ?>