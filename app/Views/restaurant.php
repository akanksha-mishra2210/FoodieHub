<?php /** @var array $restaurant */ /** @var array $dishes */ ?>

<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-2">
  <a href="<?= base_url() ?>" class="btn btn-outline-secondary btn-sm">&larr; All restaurants</a>
  <?php if (session('user_id')): ?>
    <a href="<?= base_url('cart') ?>" class="btn btn-dark btn-sm">View cart</a>
  <?php endif; ?>
</div>
<h3><?= esc($restaurant['name']) ?></h3>
<p class="text-muted"><?= esc($restaurant['cuisine']) ?> · <?= esc($restaurant['description']) ?></p>


<div class="list-group mb-4">
  <?php foreach ($dishes as $d): ?>
  <div class="list-group-item d-flex justify-content-between align-items-center">
    <div>
      <span class="badge <?= $d['is_veg'] ? 'bg-success' : 'bg-danger' ?>"><?= $d['is_veg'] ? 'Veg' : 'Non-veg' ?></span>
      <strong><?= esc($d['name']) ?></strong> · ₹<?= number_format($d['price'], 2) ?>
    </div>
    <?php if (session('user_id')): ?>
      <button class="btn btn-sm btn-danger add-cart" data-id="<?= $d['id'] ?>">Add</button>
    <?php else: ?>
      <a class="btn btn-sm btn-outline-secondary" href="<?= base_url('login') ?>">Login to order</a>
    <?php endif; ?>
  </div>
  <?php endforeach; ?>
  <?php if (! $dishes): ?>
    <div class="list-group-item">No dishes available yet.</div>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function showMsg(text, type, withCartLink) {
  var el = $('<div class="alert alert-' + type + ' shadow d-flex align-items-center gap-3 position-fixed bottom-0 start-50 translate-middle-x mb-4" style="z-index:9999"></div>');
  el.append($('<span></span>').text(text));
  if (withCartLink) {
    el.append('<a class="btn btn-sm btn-dark" href="<?= base_url('cart') ?>">View cart</a>');
  }
  $('body').append(el);
  setTimeout(function () { el.fadeOut(300, function () { el.remove(); }); }, 4000);
}

function addToCart(id, force) {
  $.ajax({
    url: '<?= base_url('cart/add') ?>',
    type: 'POST',
    dataType: 'json',
    data: csrfData({dish_id: id, force: force ? 1 : 0}),
    success: function (res) {
      if (res.status === 'conflict') {
        if (confirm('Your cart has items from another restaurant. Clear it and add this dish?')) {
          addToCart(id, true);
        }
      } else if (res.status === 'ok') {
        $('#cartCount').text(res.count);
        showMsg('Added to cart', 'success', true);
      } else {
        showMsg(res.message || 'Something went wrong', 'danger');
      }
    },
    error: function (xhr) {
      showMsg('Request failed (status ' + xhr.status + ')', 'danger');
      console.log(xhr.responseText);
    }
  });
}

$('.add-cart').on('click', function () { addToCart($(this).data('id'), false); });
</script>
<?= $this->endSection() ?>