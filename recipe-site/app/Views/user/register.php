<?= view('layouts/header') ?>

<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">

        <h2 class="card-title mb-4 text-center">Create an Account</h2>

        <!-- Show any validation errors -->
        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <ul class="mb-0">
              <?php foreach ($errors as $error): ?>
                <li><?= esc($error) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form action="<?= base_url('user/register') ?>" method="post">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control"
                   value="<?= esc(old('username')) ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" name="email" class="form-control"
                   value="<?= esc(old('email')) ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control"
                   minlength="6" required>
            <div class="form-text">At least 6 characters.</div>
          </div>

          <div class="mb-4">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="confirm" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-dark w-100">Register</button>
        </form>

        <p class="text-center mt-3 mb-0 small">
          Already have an account?
          <a href="<?= base_url('user/login') ?>">Log in here</a>
        </p>

      </div>
    </div>
  </div>
</div>

<?= view('layouts/footer') ?>