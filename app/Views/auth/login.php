<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center"><div class="col-md-5">
  <h3>Login</h3>
  <form method="post" action="<?= base_url('login') ?>">
    <?= csrf_field() ?>
    <input class="form-control mb-2" name="email" type="email" placeholder="Email" value="<?= esc(old('email')) ?>">
    <input class="form-control mb-3" name="password" type="password" placeholder="Password">
    <button class="btn btn-danger w-100">Login</button>
  </form>
</div></div>
<?= $this->endSection() ?>