<?= view('layouts/header') ?>

<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">

        <h2 class="card-title mb-4 text-center">Welcome Back</h2>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <?= esc($errors['login'] ?? 'Invalid credentials.') ?>
          </div>
        <?php endif; ?>

        <form action="<?= base_url('user/login') ?>" method="post">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" name="email" class="form-control"
                   value="<?= esc(old('email')) ?>" required autofocus>
          </div>

          <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-dark w-100">Log In</button>
        </form>

        <p class="text-center mt-3 mb-0 small">
          No account yet?
          <a href="<?= base_url('user/register') ?>">Register here</a>
        </p>

      </div>
    </div>
  </div>
</div>

<?= view('layouts/footer') ?>