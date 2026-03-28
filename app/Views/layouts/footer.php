</main><!-- end .container -->

<!-- ── FOOTER ────────────────────────────────────────────────── -->
<footer class="bg-dark text-light py-4 mt-5">
  <div class="container text-center">
    <p class="mb-1">
      <i class="bi bi-book-half me-1"></i>
      <strong>RecipeHub</strong> &mdash; Share the food you love
    </p>
    <p class="text-muted small mb-0">
      Built with CodeIgniter 4 &bull; Bootstrap 5 &bull; MySQL
    </p>
  </div>
</footer>

<!-- ── JS LIBRARIES ──────────────────────────────────────────── -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- ── LIVE SEARCH ───────────────────────────────────────────── -->
<script>
(function () {
  const input   = document.getElementById('nav-search');
  const results = document.getElementById('search-results');
  if (!input) return;

  let debounce;
  input.addEventListener('input', function () {
    clearTimeout(debounce);
    const q = this.value.trim();
    if (q.length < 2) { results.innerHTML = ''; return; }

    debounce = setTimeout(() => {
      fetch(`<?= base_url('api/search') ?>?q=${encodeURIComponent(q)}`)
        .then(r => r.json())
        .then(data => {
          if (!data.length) {
            results.innerHTML = '<div class="list-group-item text-muted small">No results found</div>';
            return;
          }
          results.innerHTML = data.map(r => `
            <a href="<?= base_url('recipe/') ?>${r.id}"
               class="list-group-item list-group-item-action d-flex align-items-center gap-2">
              <img src="${r.image_url}" width="36" height="36"
                   style="object-fit:cover;border-radius:4px;" onerror="this.src='<?= base_url('assets/img/placeholder.jpg') ?>'">
              <div>
                <div class="fw-semibold small">${r.title}</div>
                <div class="text-muted" style="font-size:11px;">${r.category_name}</div>
              </div>
            </a>`).join('');
        })
        .catch(() => { results.innerHTML = ''; });
    }, 300); // 300ms debounce — only fires after user stops typing
  });

  // Close dropdown when clicking outside
  document.addEventListener('click', function (e) {
    if (!input.contains(e.target)) results.innerHTML = '';
  });
})();
</script>

<!-- ── RECENTLY VIEWED (localStorage) ───────────────────────── -->
<script>
function loadRecentlyViewed() {
  const list = document.getElementById('recently-viewed-list');
  if (!list) return;
  const recent = JSON.parse(localStorage.getItem('recentRecipes') || '[]');
  if (!recent.length) {
    list.closest('.card').style.display = 'none';
    return;
  }
  list.innerHTML = recent.map(r =>
    `<a href="<?= base_url('recipe/') ?>${r.id}" class="list-group-item list-group-item-action small">${r.title}</a>`
  ).join('');
}
loadRecentlyViewed();
</script>

<!-- ── GEOLOCATION BANNER ────────────────────────────────────── -->
<script>
(function () {
  const banner = document.getElementById('location-banner');
  if (!banner || !navigator.geolocation) return;

  navigator.geolocation.getCurrentPosition(
    pos => {
      const { latitude, longitude } = pos.coords;
      fetch(`https://nominatim.openstreetmap.org/reverse?lat=${latitude}&lon=${longitude}&format=json`)
        .then(r => r.json())
        .then(loc => {
          const place = loc.address.city
                     || loc.address.town
                     || loc.address.village
                     || 'your area';
          banner.textContent = `Showing recipes popular near ${place}`;
          banner.classList.remove('d-none');
        })
        .catch(() => {});
    },
    () => {} // User denied — fail silently
  );
})();
</script>

</body>
</html>