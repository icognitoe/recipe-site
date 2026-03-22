<?= view('layouts/header') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="mb-0">Browse Recipes</h2>
  <?php if (session()->get('logged_in')): ?>
    <a href="<?= base_url('recipe/add') ?>" class="btn btn-dark btn-sm">
      <i class="bi bi-plus-circle me-1"></i>Add Recipe
    </a>
  <?php endif; ?>
</div>

<!-- Category filter pills -->
<div class="d-flex flex-wrap gap-2 mb-4">
  <a href="<?= base_url('recipes') ?>"
     class="btn btn-sm <?= empty($selected_category) ? 'btn-dark' : 'btn-outline-secondary' ?>">
    All
  </a>
  <?php foreach ($categories as $cat): ?>
    <a href="<?= base_url('recipes?category=' . $cat['id']) ?>"
       class="btn btn-sm <?= $selected_category == $cat['id'] ? 'btn-dark' : 'btn-outline-secondary' ?>">
      <?= esc($cat['name']) ?>
    </a>
  <?php endforeach; ?>
</div>

<!-- Recipe grid -->
<?php if (empty($recipes)): ?>
  <div class="text-center text-muted py-5">
    <i class="bi bi-journal-x" style="font-size:3rem;"></i>
    <p class="mt-3">No recipes in this category yet.</p>
  </div>
<?php else: ?>
  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    <?php foreach ($recipes as $recipe): ?>
      <div class="col">
        <div class="card h-100 shadow-sm recipe-card">
          <img src="<?= $recipe['image']
                        ? base_url('uploads/' . esc($recipe['image']))
                        : base_url('assets/img/placeholder.jpg') ?>"
               class="card-img-top" style="height:200px;object-fit:cover;"
               alt="<?= esc($recipe['title']) ?>"
               onerror="this.src='<?= base_url('assets/img/placeholder.jpg') ?>'">

          <div class="card-body d-flex flex-column">
            <span class="badge bg-secondary mb-2" style="width:fit-content;">
              <?= esc($recipe['category_name']) ?>
            </span>
            <h5 class="card-title">
              <a href="<?= base_url('recipe/' . $recipe['id']) ?>"
                 class="text-decoration-none text-dark stretched-link">
                <?= esc($recipe['title']) ?>
              </a>
            </h5>
            <p class="card-text text-muted small flex-grow-1">
              <?= esc(substr($recipe['description'] ?? '', 0, 90)) ?>...
            </p>
            <div class="d-flex gap-3 text-muted small mt-auto pt-2 border-top">
              <span><i class="bi bi-clock"></i> <?= esc($recipe['prep_time'] + $recipe['cook_time']) ?> min</span>
              <span><i class="bi bi-people"></i> <?= esc($recipe['servings']) ?></span>
              <span class="ms-auto">by <?= esc($recipe['username']) ?></span>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?= view('layouts/footer') ?>