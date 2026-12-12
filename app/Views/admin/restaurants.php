<?php /** @var array $restaurants */ ?>


<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h3>Restaurants</h3>
<form method="post" action="<?= base_url('admin/restaurants/save') ?>" enctype="multipart/form-data" class="row g-2 mb-4">
  <?= csrf_field() ?>
  <div class="col-md-3"><input class="form-control" name="name" placeholder="Name" value="<?= esc(old('name')) ?>"></div>
  <div class="col-md-2"><input class="form-control" name="cuisine" placeholder="Cuisine" value="<?= esc(old('cuisine')) ?>"></div>
  <div class="col-md-3"><input class="form-control" name="description" placeholder="Description"></div>
  <div class="col-md-2"><input class="form-control" type="file" name="image"></div>
  <div class="col-md-2"><button class="btn btn-danger w-100">Add</button></div>
</form>

<table class="table align-middle">
  <tr><th>Name</th><th>Cuisine</th><th></th></tr>
  <?php foreach ($restaurants as $r): ?>
  <tr>
    <td><?= esc($r['name']) ?></td>
    <td><?= esc($r['cuisine']) ?></td>
    <td class="text-end">
      <a class="btn btn-sm btn-outline-primary" href="<?= base_url('admin/dishes/' . $r['id']) ?>">Manage dishes</a>
      <form class="d-inline" method="post" action="<?= base_url('admin/restaurants/delete/' . $r['id']) ?>"
            onsubmit="return confirm('Delete this restaurant and its dishes?')">
        <?= csrf_field() ?>
        <button class="btn btn-sm btn-outline-danger">Delete</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<?= $this->endSection() ?>