<?= view('layouts/header') ?>

<div class="row g-4">

  <!-- ── LEFT: Main recipe content ───────────────────────────── -->
  <div class="col-lg-8">

    <!-- Hero image -->
    <img src="<?= $recipe['image']
                  ? base_url('uploads/' . esc($recipe['image']))
                  : base_url('assets/img/placeholder.jpg') ?>"
         class="img-fluid rounded-3 mb-4 w-100"
         style="max-height:400px;object-fit:cover;"
         alt="<?= esc($recipe['title']) ?>">

    <!-- Title + meta row -->
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
      <div>
        <span class="badge bg-secondary mb-2"><?= esc($recipe['category_name']) ?></span>
        <h1 class="h2 mb-1"><?= esc($recipe['title']) ?></h1>
        <p class="text-muted small">
          By <strong><?= esc($recipe['username']) ?></strong>
          &bull; <?= date('d M Y', strtotime($recipe['created_at'])) ?>
        </p>
      </div>

      <!-- Favourite button (Ajax — no page reload) -->
      <?php if (session()->get('logged_in')): ?>
        <button id="fav-btn"
                data-id="<?= $recipe['id'] ?>"
                class="btn <?= $isFavourite ? 'btn-danger' : 'btn-outline-danger' ?> align-self-start">
          <i class="bi <?= $isFavourite ? 'bi-heart-fill' : 'bi-heart' ?> me-1"></i>
          <span id="fav-label"><?= $isFavourite ? 'Saved' : 'Save' ?></span>
        </button>
      <?php endif; ?>
    </div>

    <!-- Quick stats bar -->
    <div class="d-flex flex-wrap gap-4 mb-4 p-3 bg-light rounded-3">
      <div class="text-center">
        <div class="fw-bold"><?= esc($recipe['prep_time']) ?> min</div>
        <div class="text-muted small">Prep</div>
      </div>
      <div class="text-center">
        <div class="fw-bold"><?= esc($recipe['cook_time']) ?> min</div>
        <div class="text-muted small">Cook</div>
      </div>
      <div class="text-center">
        <div class="fw-bold"><?= esc($recipe['prep_time'] + $recipe['cook_time']) ?> min</div>
        <div class="text-muted small">Total</div>
      </div>
      <div class="text-center">
        <div class="fw-bold"><?= esc($recipe['servings']) ?></div>
        <div class="text-muted small">Servings</div>
      </div>
    </div>

    <!-- Description -->
    <?php if ($recipe['description']): ?>
      <p class="lead mb-4"><?= esc($recipe['description']) ?></p>
    <?php endif; ?>

    <!-- Ingredients -->
    <h3 class="h5 mb-3"><i class="bi bi-list-check me-2"></i>Ingredients</h3>
    <?php if (empty($ingredients)): ?>
      <p class="text-muted">No ingredients listed.</p>
    <?php else: ?>
      <ul class="list-group list-group-flush mb-4">
        <?php foreach ($ingredients as $ing): ?>
          <li class="list-group-item px-0">
            <span class="fw-semibold"><?= esc($ing['quantity']) ?> <?= esc($ing['unit']) ?></span>
            <?= esc($ing['name']) ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <!-- Instructions -->
    <h3 class="h5 mb-3"><i class="bi bi-card-text me-2"></i>Instructions</h3>
    <div class="recipe-instructions">
      <?= nl2br(esc($recipe['instructions'])) ?>
    </div>

    <!-- Edit / Delete buttons (owner only) -->
    <?php if (session()->get('user_id') == $recipe['user_id']): ?>
      <div class="d-flex gap-2 mt-4 pt-4 border-top">
        <a href="<?= base_url('recipe/edit/' . $recipe['id']) ?>"
           class="btn btn-outline-primary">
          <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="<?= base_url('recipe/delete/' . $recipe['id']) ?>"
           class="btn btn-outline-danger"
           onclick="return confirm('Are you sure you want to delete this recipe?')">
          <i class="bi bi-trash me-1"></i>Delete
        </a>
      </div>
    <?php endif; ?>

  </div><!-- end col-lg-8 -->

  <!-- ── RIGHT: Sidebar ───────────────────────────────────────── -->
  <div class="col-lg-4">

    <!-- Nutrition (Spoonacular via server proxy) -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-white fw-semibold">
        <i class="bi bi-heart-pulse me-2 text-danger"></i>Nutrition info
        <span class="text-muted small fw-normal ms-1">(estimate per serving)</span>
      </div>
      <div class="card-body" id="nutrition-panel">
        <div class="text-center text-muted py-3">
          <div class="spinner-border spinner-border-sm me-2" role="status"></div>
          Loading nutrition data…
        </div>
      </div>
    </div>

    <!-- Recently viewed (populated from localStorage by footer.php) -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-white fw-semibold">
        <i class="bi bi-clock-history me-2"></i>Recently Viewed
      </div>
      <div class="list-group list-group-flush" id="recently-viewed-list"></div>
    </div>

  </div><!-- end col-lg-4 -->

</div><!-- end row -->

<!-- ── PAGE-SPECIFIC JAVASCRIPT ──────────────────────────────── -->
<script>
// ── Save this recipe to recently viewed ──────────────────────────
(function () {
  const id    = <?= (int) $recipe['id'] ?>;
  const title = <?= json_encode($recipe['title']) ?>;
  let recent  = JSON.parse(localStorage.getItem('recentRecipes') || '[]');
  recent      = recent.filter(r => r.id !== id);
  recent.unshift({ id, title });
  recent      = recent.slice(0, 5);
  localStorage.setItem('recentRecipes', JSON.stringify(recent));
})();

// Nutrition from Spoonacular (PHP proxy — keeps API key on server)
fetch('<?= base_url('api/nutrition/' . (int) $recipe['id']) ?>')
  .then(r => r.json())
  .then(data => {
    const panel = document.getElementById('nutrition-panel');
    if (!panel) return;
    if (data.error) {
      panel.innerHTML = '<p class="text-muted small mb-0">' + escapeHtml(data.error) + '</p>';
      return;
    }
    if (!Array.isArray(data) || !data.length) {
      panel.innerHTML = '<p class="text-muted small mb-0">Nutrition data not available.</p>';
      return;
    }
    const wanted = ['Calories', 'Protein', 'Fat', 'Carbohydrates', 'Fiber'];
    const rows = data
      .filter(n => wanted.includes(n.name))
      .map(n => {
        const amt = typeof n.amount === 'number' ? Math.round(n.amount * 10) / 10 : n.amount;
        const unit = n.unit || '';
        return '<div class="d-flex justify-content-between py-1 border-bottom">' +
          '<span class="text-muted small">' + escapeHtml(n.name) + '</span>' +
          '<span class="fw-semibold small">' + escapeHtml(String(amt)) + escapeHtml(unit) + '</span></div>';
      }).join('');
    panel.innerHTML = rows || '<p class="text-muted small mb-0">No matching nutrients returned.</p>';
  })
  .catch(() => {
    const panel = document.getElementById('nutrition-panel');
    if (panel) {
      panel.innerHTML = '<p class="text-muted small mb-0">Could not load nutrition data.</p>';
    }
  });

function escapeHtml(s) {
  const d = document.createElement('div');
  d.textContent = s;
  return d.innerHTML;
}

// Favourite button toggle
const favBtn = document.getElementById('fav-btn');
if (favBtn) {
  favBtn.addEventListener('click', function () {
    this.disabled = true;

    fetch('<?= base_url('api/favourite') ?>', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'recipe_id=' + this.dataset.id
    })
    .then(r => r.json())
    .then(data => {
      const saved  = data.status === 'saved';
      const icon   = this.querySelector('i');
      const label  = document.getElementById('fav-label');
      this.className = saved ? 'btn btn-danger align-self-start' : 'btn btn-outline-danger align-self-start';
      icon.className = saved ? 'bi bi-heart-fill me-1' : 'bi bi-heart me-1';
      label.textContent = saved ? 'Saved' : 'Save';
      this.disabled = false;
    })
    .catch(() => { this.disabled = false; });
  });
}
</script>

<?= view('layouts/footer') ?>