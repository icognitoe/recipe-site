<?= view('layouts/header') ?>

<div class="row justify-content-center">
<div class="col-lg-8">

  <h2 class="mb-4"><i class="bi bi-pencil me-2"></i>Edit Recipe</h2>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul class="mb-0">
        <?php foreach ($errors as $e): ?>
          <li><?= esc($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form action="<?= base_url('recipe/edit/' . $recipe['id']) ?>"
        method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <!-- Basic Details -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-white fw-semibold">Basic Details</div>
      <div class="card-body">

        <div class="mb-3">
          <label class="form-label">Recipe Title <span class="text-danger">*</span></label>
          <input type="text" name="title" class="form-control"
                 value="<?= esc($recipe['title']) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Category <span class="text-danger">*</span></label>
          <select name="category_id" class="form-select" required>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>"
                <?= $recipe['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                <?= esc($cat['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Short Description</label>
          <textarea name="description" class="form-control" rows="2"><?= esc($recipe['description']) ?></textarea>
        </div>

        <div class="row g-3">
          <div class="col-sm-4">
            <label class="form-label">Prep Time (min)</label>
            <input type="number" name="prep_time" class="form-control" min="1"
                   value="<?= esc($recipe['prep_time']) ?>" required>
          </div>
          <div class="col-sm-4">
            <label class="form-label">Cook Time (min)</label>
            <input type="number" name="cook_time" class="form-control" min="1"
                   value="<?= esc($recipe['cook_time']) ?>" required>
          </div>
          <div class="col-sm-4">
            <label class="form-label">Servings</label>
            <input type="number" name="servings" class="form-control" min="1"
                   value="<?= esc($recipe['servings']) ?>" required>
          </div>
        </div>

      </div>
    </div>

    <!-- Ingredients (pre-filled from DB) -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-white fw-semibold">Ingredients</div>
      <div class="card-body">

        <div class="row gx-2 mb-1 text-muted small">
          <div class="col">Name</div>
          <div class="col-3">Quantity</div>
          <div class="col-3">Unit</div>
          <div class="col-1"></div>
        </div>

        <div id="ingredients-container">
          <?php foreach ($ingredients as $i => $ing): ?>
            <div class="ingredient-row row gx-2 mb-2 align-items-center">
              <div class="col">
                <input type="text" name="ingredient_name[]" class="form-control ingredient-name"
                       value="<?= esc($ing['name']) ?>" autocomplete="off">
                <div class="autocomplete-suggestions list-group shadow-sm"
                     style="position:absolute;z-index:999;display:none;"></div>
              </div>
              <div class="col-3">
                <input type="text" name="ingredient_qty[]" class="form-control"
                       value="<?= esc($ing['quantity']) ?>">
              </div>
              <div class="col-3">
                <input type="text" name="ingredient_unit[]" class="form-control"
                       value="<?= esc($ing['unit']) ?>">
              </div>
              <div class="col-1 text-center">
                <?php if ($i > 0): ?>
                  <button type="button" class="btn btn-sm btn-outline-danger remove-row">✕</button>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>

          <?php if (empty($ingredients)): ?>
            <div class="ingredient-row row gx-2 mb-2 align-items-center">
              <div class="col">
                <input type="text" name="ingredient_name[]" class="form-control ingredient-name"
                       placeholder="e.g. Plain flour" autocomplete="off">
                <div class="autocomplete-suggestions list-group shadow-sm"
                     style="position:absolute;z-index:999;display:none;"></div>
              </div>
              <div class="col-3"><input type="text" name="ingredient_qty[]" class="form-control" placeholder="200"></div>
              <div class="col-3"><input type="text" name="ingredient_unit[]" class="form-control" placeholder="g"></div>
              <div class="col-1"></div>
            </div>
          <?php endif; ?>
        </div>

        <button type="button" id="add-ingredient" class="btn btn-outline-secondary btn-sm mt-1">
          <i class="bi bi-plus me-1"></i>Add ingredient
        </button>

      </div>
    </div>

    <!-- Instructions -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-white fw-semibold">Instructions <span class="text-danger">*</span></div>
      <div class="card-body">
        <textarea name="instructions" class="form-control" rows="8" required><?= esc($recipe['instructions']) ?></textarea>
      </div>
    </div>

    <!-- Photo -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-white fw-semibold">Photo</div>
      <div class="card-body">
        <?php if ($recipe['image']): ?>
          <img src="<?= base_url('uploads/' . esc($recipe['image'])) ?>"
               class="img-thumbnail mb-3" style="max-height:160px;">
          <p class="text-muted small">Upload a new image to replace the current one.</p>
        <?php endif; ?>
        <input type="file" name="image" class="form-control" accept="image/*">
      </div>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-dark px-4">
        <i class="bi bi-check-lg me-1"></i>Update Recipe
      </button>
      <a href="<?= base_url('recipe/' . $recipe['id']) ?>"
         class="btn btn-outline-secondary">Cancel</a>
    </div>

  </form>
</div>
</div>

<script>
// Same dynamic rows + autocomplete as add.php
function makeRow() {
  const row = document.querySelector('.ingredient-row').cloneNode(true);
  row.querySelectorAll('input').forEach(i => i.value = '');
  let removeBtn = row.querySelector('.remove-row');
  if (!removeBtn) {
    const col = document.createElement('div');
    col.className = 'col-1 text-center';
    removeBtn = document.createElement('button');
    removeBtn.type = 'button';
    removeBtn.className = 'btn btn-sm btn-outline-danger remove-row';
    removeBtn.textContent = '✕';
    col.appendChild(removeBtn);
    row.appendChild(col);
  }
  removeBtn.style.display = '';
  removeBtn.addEventListener('click', () => row.remove());
  return row;
}

document.getElementById('add-ingredient').addEventListener('click', () => {
  const container = document.getElementById('ingredients-container');
  container.appendChild(makeRow());
  attachAutocomplete(container.querySelector('.ingredient-row:last-child .ingredient-name'));
});

document.querySelectorAll('.remove-row').forEach(btn => {
  btn.addEventListener('click', () => btn.closest('.ingredient-row').remove());
});

function attachAutocomplete(input) {
  const box = input.closest('.col').querySelector('.autocomplete-suggestions');
  let debounce;
  input.addEventListener('input', function () {
    clearTimeout(debounce);
    const q = this.value.trim();
    if (q.length < 2) { box.style.display = 'none'; return; }
    debounce = setTimeout(() => {
      fetch(`<?= base_url('api/autocomplete') ?>?q=${encodeURIComponent(q)}`)
        .then(r => r.json())
        .then(names => {
          if (!names.length) { box.style.display = 'none'; return; }
          box.style.display = '';
          box.innerHTML = names.map(n =>
            `<button type="button" class="list-group-item list-group-item-action py-1 small">${n}</button>`
          ).join('');
          box.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', () => {
              input.value = btn.textContent;
              box.style.display = 'none';
            });
          });
        });
    }, 250);
  });
  document.addEventListener('click', e => {
    if (!input.contains(e.target)) box.style.display = 'none';
  });
}

document.querySelectorAll('.ingredient-name').forEach(attachAutocomplete);
</script>

<?= view('layouts/footer') ?>