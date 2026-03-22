<?= view('layouts/header') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="mb-0">
    <i class="bi bi-person-circle me-2"></i>
    <?= esc(session()->get('username')) ?>'s Profile
  </h2>
  <a href="<?= base_url('recipe/add') ?>" class="btn btn-dark btn-sm">
    <i class="bi bi-plus-circle me-1"></i>Add Recipe
  </a>
</div>

<!-- ── TABS ──────────────────────────────────────────────────── -->
<ul class="nav nav-tabs mb-4" id="profileTabs">
  <li class="nav-item">
    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#my-recipes">
      My Recipes <span class="badge bg-secondary ms-1"><?= count($recipes) ?></span>
    </button>
  </li>
  <li class="nav-item">
    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#my-favourites">
      Saved <span class="badge bg-secondary ms-1"><?= count($favourites) ?></span>
    </button>
  </li>
</ul>

<div class="tab-content">

  <!-- My Recipes tab -->
  <div class="tab-pane fade show active" id="my-recipes">
    <?php if (empty($recipes)): ?>
      <p class="text-muted">You haven't added any recipes yet.</p>
    <?php else: ?>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
        <?php foreach ($recipes as $recipe): ?>
          <div class="col">
            <div class="card h-100 shadow-sm">
              <img src="<?= $recipe['image']
                            ? base_url('uploads/' . esc($recipe['image']))
                            : base_url('assets/img/placeholder.jpg') ?>"
                   class="card-img-top" style="height:160px;object-fit:cover;"
                   alt="<?= esc($recipe['title']) ?>">
              <div class="card-body">
                <h6 class="card-title"><?= esc($recipe['title']) ?></h6>
              </div>
              <div class="card-footer d-flex gap-2">
                <a href="<?= base_url('recipe/' . $recipe['id']) ?>"
                   class="btn btn-sm btn-outline-secondary flex-fill">View</a>
                <a href="<?= base_url('recipe/edit/' . $recipe['id']) ?>"
                   class="btn btn-sm btn-outline-primary flex-fill">Edit</a>
                <a href="<?= base_url('recipe/delete/' . $recipe['id']) ?>"
                   class="btn btn-sm btn-outline-danger flex-fill"
                   onclick="return confirm('Delete this recipe?')">Delete</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Saved Favourites tab -->
  <div class="tab-pane fade" id="my-favourites">
    <?php if (empty($favourites)): ?>
      <p class="text-muted">You haven't saved any recipes yet. Browse and click the heart!</p>
    <?php else: ?>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
        <?php foreach ($favourites as $recipe): ?>
          <div class="col">
            <div class="card h-100 shadow-sm">
              <img src="<?= $recipe['image']
                            ? base_url('uploads/' . esc($recipe['image']))
                            : base_url('assets/img/placeholder.jpg') ?>"
                   class="card-img-top" style="height:160px;object-fit:cover;"
                   alt="<?= esc($recipe['title']) ?>">
              <div class="card-body">
                <span class="badge bg-secondary small mb-1"><?= esc($recipe['category_name']) ?></span>
                <h6 class="card-title"><?= esc($recipe['title']) ?></h6>
              </div>
              <div class="card-footer">
                <a href="<?= base_url('recipe/' . $recipe['id']) ?>"
                   class="btn btn-sm btn-outline-secondary w-100">View Recipe</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

</div>

<?= view('layouts/footer') ?>