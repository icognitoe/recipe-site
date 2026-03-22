<?= view('layouts/header') ?>

<!-- ── HERO ──────────────────────────────────────────────────── -->
<div class="p-5 mb-4 bg-light rounded-3 text-center">
  <h1 class="display-5 fw-bold">Welcome to RecipeHub</h1>
  <p class="lead text-muted">Discover, save, and share recipes you love.</p>

  <!-- Geolocation banner — hidden until JS fills it in -->
  <div id="location-banner"
       class="d-none alert alert-info d-inline-block mt-2 py-1 px-3 small">
  </div>
</div>

<!-- ── CATEGORY FILTER PILLS ─────────────────────────────────── -->
<div class="d-flex flex-wrap gap-2 mb-4">
  <a href="<?= base_url('recipes') ?>"
     class="btn btn-sm btn-outline-secondary">All</a>
  <?php foreach ($categories as $cat): ?>
    <a href="<?= base_url('recipes?category=' . $cat['id']) ?>"
       class="btn btn-sm btn-outline-secondary">
      <?= esc($cat['name']) ?>
    </a>
  <?php endforeach; ?>
</div>

<!-- ── RECIPE GRID ────────────────────────────────────────────── -->
<?php if (empty($recipes)): ?>
  <div class="text-center text-muted py-5">
    <i class="bi bi-journal-x" style="font-size:3rem;"></i>
    <p class="mt-3">No recipes yet. <a href="<?= base_url('recipe/add') ?>">Be the first to add one!</a></p>
  </div>
<?php else: ?>
  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    <?php foreach ($recipes as $recipe): ?>
      <div class="col">
        <div class="card h-100 shadow-sm recipe-card">

          <!-- Recipe image -->
          <img src="<?= $recipe['image']
                        ? base_url('uploads/' . esc($recipe['image']))
                        : base_url('assets/img/placeholder.jpg') ?>"
               class="card-img-top"
               style="height:200px;object-fit:cover;"
               alt="<?= esc($recipe['title']) ?>"
               onerror="this.src='<?= base_url('assets/img/placeholder.jpg') ?>'">

          <div class="card-body d-flex flex-column">
            <!-- Category badge -->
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
              <?= esc(substr($recipe['description'] ?? '', 0, 100)) ?>
              <?= strlen($recipe['description'] ?? '') > 100 ? '...' : '' ?>
            </p>

            <!-- Time / servings meta -->
            <div class="d-flex gap-3 text-muted small mt-auto pt-2 border-top">
              <span><i class="bi bi-clock"></i> <?= esc($recipe['prep_time'] + $recipe['cook_time']) ?> min</span>
              <span><i class="bi bi-people"></i> <?= esc($recipe['servings']) ?> servings</span>
              <span class="ms-auto">by <?= esc($recipe['username']) ?></span>
            </div>
          </div>

        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?= view('layouts/footer') ?>