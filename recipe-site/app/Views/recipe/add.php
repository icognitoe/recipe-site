<?= view('layouts/header') ?>

<div class="row justify-content-center">
<div class="col-lg-8">

  <h2 class="mb-4"><i class="bi bi-plus-circle me-2"></i>Add a Recipe</h2>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul class="mb-0">
        <?php foreach ($errors as $e): ?>
          <li><?= esc($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form action="<?= base_url('recipe/add') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <!-- ── BASIC DETAILS ────────────────────────────────────── -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-white fw-semibold">Basic Details</div>
      <div class="card-body">

        <div class="mb-3">
          <label class="form-label">Recipe Title <span class="text-danger">*</span></label>
          <input type="text" name="title" class="form-control"
                 value="<?= esc(old('title')) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Category <span class="text-danger">*</span></label>
          <select name="category_id" class="form-select" required>
            <option value="">— Select a category —</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>"
                <?= old('category_id') == $cat['id'] ? 'selected' : '' ?>>
                <?= esc($cat['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Short Description</label>
          <textarea name="description" class="form-control" rows="2"
                    placeholder="A quick summary of the dish..."><?= esc(old('description')) ?></textarea>
        </div>

        <div class="row g-3">
          <div class="col-sm-4">
            <label class="form-label">Prep Time (min) <span class="text-danger">*</span></label>
            <input type="number" name="prep_time" class="form-control" min="1"
                   value="<?= esc(old('prep_time')) ?>" required>
          </div>
          <div class="col-sm-4">
            <label class="form-label">Cook Time (min) <span class="text-danger">*</span></label>
            <input type="number" name="cook_time" class="form-control" min="1"
                   value="<?= esc(old('cook_time')) ?>" required>
          </div>
          <div class="col-sm-4">
            <label class="form-label">Servings <span class="text-danger">*</span></label>
            <input type="number" name="servings" class="form-control" min="1"
                   value="<?= esc(old('servings')) ?>" required>
          </div>
        </div>

      </div>
    </div>

    <!-- ── INGREDIENTS ──────────────────────────────────────── -->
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
          <!-- First row (always present) -->
          <div class="ingredient-row row gx-2 mb-2 align-items-center">
            <div class="col">
              <input type="text" name="ingredient_name[]" class="form-control ingredient-name"
                     placeholder="e.g. Plain flour" autocomplete="off">
              <div class="autocomplete-suggestions list-group shadow-sm"
                   style="position:absolute;z-index:999;display:none;"></div>
            </div>
            <div class="col-3">
              <input type="text" name="ingredient_qty[]" class="form-control" placeholder="200">
            </div>
            <div class="col-3">
              <input type="text" name="ingredient_unit[]" class="form-control" placeholder="g">
            </div>
            <div class="col-1 text-center">
              <button type="button" class="btn btn-sm btn-outline-danger remove-row"
                      style="display:none;">✕</button>
            </div>
          </div>
        </div>

        <button type="button" id="add-ingredient" class="btn btn-outline-secondary btn-sm mt-1">
          <i class="bi bi-plus me-1"></i>Add ingredient
        </button>

      </div>
    </div>

    <!-- ── INSTRUCTIONS ─────────────────────────────────────── -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-white fw-semibold">Instructions <span class="text-danger">*</span></div>
      <div class="card-body">
        <textarea name="instructions" class="form-control" rows="8"
                  placeholder="Write each step on a new line..." required><?= esc(old('instructions')) ?></textarea>
        <div class="form-text">Each new line will appear as a separate step.</div>
      </div>
    </div>

    <!-- ── PHOTO ─────────────────────────────────────────────── -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-white fw-semibold">Photo (optional)</div>
      <div class="card-body">

        <!-- Tab: Upload vs Camera -->
        <ul class="nav nav-pills mb-3" id="photoTabs">
          <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#upload-tab">
              <i class="bi bi-upload me-1"></i>Upload
            </button>
          </li>
          <li class="nav-item">
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#camera-tab">
              <i class="bi bi-camera me-1"></i>Use Camera
            </button>
          </li>
        </ul>

        <div class="tab-content">
          <!-- File upload -->
          <div class="tab-pane fade show active" id="upload-tab">
            <input type="file" name="image" class="form-control" accept="image/*">
          </div>

          <!-- Camera capture -->
          <div class="tab-pane fade" id="camera-tab">
            <div class="d-flex flex-column align-items-start gap-2">
              <button type="button" id="start-camera" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-camera me-1"></i>Start Camera
              </button>
              <video id="camera-preview" autoplay playsinline
                     class="rounded border" style="display:none;max-width:320px;"></video>
              <canvas id="camera-canvas" width="640" height="480"
                      style="display:none;"></canvas>
              <button type="button" id="capture-btn" class="btn btn-success btn-sm"
                      style="display:none;">
                <i class="bi bi-camera-fill me-1"></i>Capture Photo
              </button>
              <img id="capture-preview" class="rounded border mt-1"
                   style="display:none;max-width:240px;" alt="Captured photo">
              <!-- Hidden field sends the base64 data to PHP -->
              <input type="hidden" name="captured_image" id="captured-image-data">
            </div>
          </div>
        </div>

      </div>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-dark px-4">
        <i class="bi bi-check-lg me-1"></i>Save Recipe
      </button>
      <a href="<?= base_url('recipes') ?>" class="btn btn-outline-secondary">Cancel</a>
    </div>

  </form>
</div>
</div>

<!-- ── JAVASCRIPT FOR THIS PAGE ──────────────────────────────── -->
<script>
// ── Dynamic ingredient rows ───────────────────────────────────────
function makeRow() {
  const row = document.querySelector('.ingredient-row').cloneNode(true);
  row.querySelectorAll('input').forEach(i => i.value = '');
  row.querySelector('.remove-row').style.display = '';
  row.querySelector('.remove-row').addEventListener('click', () => row.remove());
  return row;
}

document.getElementById('add-ingredient').addEventListener('click', () => {
  document.getElementById('ingredients-container').appendChild(makeRow());
  attachAutocomplete(document.querySelector('#ingredients-container .ingredient-row:last-child .ingredient-name'));
});

// ── Ingredient autocomplete ───────────────────────────────────────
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

// Attach autocomplete to the first row on page load
attachAutocomplete(document.querySelector('.ingredient-name'));

// ── Camera capture ────────────────────────────────────────────────
let stream;
document.getElementById('start-camera').addEventListener('click', async () => {
  try {
    stream = await navigator.mediaDevices.getUserMedia({ video: true });
    const video = document.getElementById('camera-preview');
    video.srcObject = stream;
    video.style.display = 'block';
    document.getElementById('capture-btn').style.display = 'inline-block';
  } catch (err) {
    alert('Camera access denied or not available.');
  }
});

document.getElementById('capture-btn').addEventListener('click', () => {
  const canvas  = document.getElementById('camera-canvas');
  const video   = document.getElementById('camera-preview');
  const preview = document.getElementById('capture-preview');
  canvas.getContext('2d').drawImage(video, 0, 0, 640, 480);
  const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
  document.getElementById('captured-image-data').value = dataUrl;
  preview.src     = dataUrl;
  preview.style.display = 'block';
  // Stop camera stream
  if (stream) stream.getTracks().forEach(t => t.stop());
  video.style.display = 'none';
  document.getElementById('capture-btn').style.display = 'none';
});
</script>

<?= view('layouts/footer') ?>