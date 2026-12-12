<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center"><div class="col-md-5">
  <h3>Register</h3>
  <form method="post" action="<?= base_url('register') ?>">
    <?= csrf_field() ?>
    <input class="form-control mb-2" name="name" placeholder="Name" value="<?= esc(old('name')) ?>">
    <input class="form-control mb-2" name="email" type="email" placeholder="Email" value="<?= esc(old('email')) ?>">
    <input class="form-control mb-2" name="password" type="password" placeholder="Password (min 8)">
    <input class="form-control mb-3" name="confirm" type="password" placeholder="Confirm password">
    <button class="btn btn-danger w-100">Create account</button>
  </form>
</div></div>
<?= $this->endSection() ?>