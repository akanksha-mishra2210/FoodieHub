<?php /** @var array $orders */ /** @var array $itemsByOrder */ ?>
<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php $statuses = ['placed' => 'Placed', 'preparing' => 'Preparing', 'out_for_delivery' => 'Out for delivery', 'delivered' => 'Delivered']; ?>
<h3>Orders</h3>
<table class="table align-middle">
  <tr><th>#</th><th>Customer / address</th><th>Restaurant</th><th>Items</th><th>Total</th><th style="min-width:230px">Status</th></tr>
  <?php foreach ($orders as $o): ?>
  <tr>
    <td><?= $o['id'] ?></td>
    <td><strong><?= esc($o['customer']) ?></strong><br><small><?= nl2br(esc($o['address'])) ?></small></td>
    <td><?= esc($o['restaurant_name']) ?></td>
    <td>
      <?php foreach ($itemsByOrder[$o['id']] ?? [] as $it): ?>
        <?= esc($it['dish_name']) ?> × <?= $it['quantity'] ?><br>
      <?php endforeach; ?>
    </td>
    <td>₹<?= number_format($o['total'], 2) ?><br>
      <span class="badge bg-secondary"><?= $o['payment_method'] === 'cod' ? 'Collect cash' : 'Paid online' ?></span>
    </td>
    <td>
      <?php if ($o['status'] === 'failed'): ?>
        <span class="badge bg-danger">Payment failed</span>
      <?php else: ?>
        <form method="post" action="<?= base_url('admin/orders/status') ?>" class="d-flex gap-2">
          <?= csrf_field() ?>
          <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
          <select name="status" class="form-select form-select-sm">
            <?php foreach ($statuses as $val => $label): ?>
              <option value="<?= $val ?>" <?= $o['status'] === $val ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn btn-sm btn-danger">Update</button>
        </form>
      <?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (! $orders): ?><tr><td colspan="6">No orders yet.</td></tr><?php endif; ?>
</table>
<?= $this->endSection() ?>