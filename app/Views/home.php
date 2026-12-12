<?php /** @var array $restaurants */ /** @var string $q */ ?>

<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<form class="mb-4" method="get" action="<?= base_url() ?>">
  <div class="input-group">
    <input class="form-control" name="q" placeholder="Search restaurant or cuisine" value="<?= esc($q) ?>">
    <button class="btn btn-danger">Search</button>
  </div>
</form>

<div class="row">
  <?php foreach ($restaurants as $r): ?>
  <div class="col-md-4 mb-4">
    <div class="card h-100">
      <?php if ($r['image']): ?>
        <img src="<?= base_url('uploads/' . $r['image']) ?>" class="card-img-top" style="height:180px;object-fit:cover">
      <?php endif; ?>
      <div class="card-body">
        <h5><?= esc($r['name']) ?></h5>
        <p class="text-muted mb-2"><?= esc($r['cuisine']) ?></p>
        <a class="btn btn-outline-danger btn-sm" href="<?= base_url('restaurant/' . $r['id']) ?>">View menu</a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
  <?php if (! $restaurants): ?><p>No restaurants found.</p><?php endif; ?>
</div>
<?= $this->endSection() ?>