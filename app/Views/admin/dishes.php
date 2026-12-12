<?php /** @var array $restaurant */ ?>
<?php /** @var array $dishes */ ?>

<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<a href="<?= base_url('admin/restaurants') ?>">&larr; Back</a>
<h3 class="mt-2">Dishes: <?= esc($restaurant['name']) ?></h3>
<form method="post" action="<?= base_url('admin/dishes/save') ?>" enctype="multipart/form-data" class="row g-2 mb-4">
  <?= csrf_field() ?>
  <input type="hidden" name="restaurant_id" value="<?= $restaurant['id'] ?>">
  <div class="col-md-3"><input class="form-control" name="name" placeholder="Dish name" value="<?= esc(old('name')) ?>"></div>
  <div class="col-md-2"><input class="form-control" name="price" placeholder="Price" value="<?= esc(old('price')) ?>"></div>
  <div class="col-md-2 pt-2"><label><input type="checkbox" name="is_veg" value="1" checked> Veg</label></div>
  <div class="col-md-3"><input class="form-control" type="file" name="image"></div>
  <div class="col-md-2"><button class="btn btn-danger w-100">Add</button></div>
</form>

<table class="table align-middle">
  <tr><th>Dish</th><th>Price</th><th>Type</th><th></th></tr>
  <?php foreach ($dishes as $d): ?>
  <tr>
    <td><?= esc($d['name']) ?></td>
    <td>₹<?= number_format($d['price'], 2) ?></td>
    <td><?= $d['is_veg'] ? 'Veg' : 'Non-veg' ?></td>
    <td class="text-end">
      <form method="post" action="<?= base_url('admin/dishes/delete/' . $d['id']) ?>" onsubmit="return confirm('Delete dish?')">
        <?= csrf_field() ?>
        <button class="btn btn-sm btn-outline-danger">Delete</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<?= $this->endSection() ?>