<?= view('layouts/header') ?>

<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">

        <h2 class="card-title mb-4 text-center">
          <i class="bi bi-person-plus me-2"></i>Create an Account
        </h2>

        <!-- Show validation errors clearly -->
        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <strong>Please fix the following:</strong>
            <ul class="mb-0 mt-2">
              <?php foreach ($errors as $field => $error): ?>
                <li><strong><?= esc($field) ?>:</strong> <?= esc($error) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form action="<?= base_url('user/register') ?>" method="post">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label class="form-label fw-semibold">Username</label>
            <input type="text"
                   name="username"
                   class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>"
                   value="<?= esc(old('username')) ?>"
                   placeholder="e.g. johnsmith"
                   required>
            <?php if (isset($errors['username'])): ?>
              <div class="invalid-feedback"><?= esc($errors['username']) ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Email address</label>
            <input type="email"
                   name="email"
                   class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                   value="<?= esc(old('email')) ?>"
                   placeholder="you@example.com"
                   required>
            <?php if (isset($errors['email'])): ?>
              <div class="invalid-feedback"><?= esc($errors['email']) ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>
            <input type="password"
                   name="password"
                   class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                   placeholder="Minimum 6 characters"
                   required>
            <?php if (isset($errors['password'])): ?>
              <div class="invalid-feedback"><?= esc($errors['password']) ?></div>
            <?php endif; ?>
            <div class="form-text">At least 6 characters.</div>
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold">Confirm Password</label>
            <input type="password"
                   name="confirm"
                   class="form-control <?= isset($errors['confirm']) ? 'is-invalid' : '' ?>"
                   placeholder="Repeat your password"
                   required>
            <?php if (isset($errors['confirm'])): ?>
              <div class="invalid-feedback"><?= esc($errors['confirm']) ?></div>
            <?php endif; ?>
          </div>

          <button type="submit" class="btn btn-dark w-100 py-2">
            <i class="bi bi-person-check me-2"></i>Create Account
          </button>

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