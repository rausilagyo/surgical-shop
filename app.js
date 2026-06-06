/* ============================================================
   Surgical Shop — Public Frontend JS
   Live search, category filter, stagger animations
   ============================================================ */

(function () {
  'use strict';

  // ── State ─────────────────────────────────────────────────
  let currentCategory = 'all';
  let currentSearch   = '';
  let debounceTimer   = null;

  // ── DOM refs ──────────────────────────────────────────────
  const grid        = document.getElementById('product-grid');
  const searchInput = document.getElementById('search-input');
  const pills       = document.querySelectorAll('.pill[data-category]');

  if (!grid) return; // not on a page with a grid

  // ── Fetch products from api.php ───────────────────────────
  async function fetchProducts() {
    showSpinner();
    const params = new URLSearchParams();
    params.set('action', 'list');
    if (currentSearch)   params.set('q', currentSearch);
    if (currentCategory !== 'all') params.set('category', currentCategory);

    try {
      const res  = await fetch('api.php?' + params.toString());
      if (!res.ok) throw new Error('Network response was not ok');
      const data = await res.json();
      renderCards(data.products || []);
    } catch (err) {
      console.error('Fetch error:', err);
      grid.innerHTML = '<div class="no-results"><p>Unable to load products. Please try again.</p></div>';
    }
  }

  // ── Render cards ──────────────────────────────────────────
  function renderCards(products) {
    if (products.length === 0) {
      grid.innerHTML = `
        <div class="no-results">
          <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
          </svg>
          <p>No products found. Try a different search or category.</p>
        </div>`;
      return;
    }

    const fragment = document.createDocumentFragment();
    products.forEach((p, i) => {
      const card = buildCard(p, i);
      fragment.appendChild(card);
    });
    grid.innerHTML = '';
    grid.appendChild(fragment);
  }

  // ── Build a single card element ───────────────────────────
  function buildCard(p, index) {
    const a = document.createElement('a');
    a.className = 'product-card';
    a.href = `product.php?id=${p.id}`;
    a.style.animationDelay = `${index * 80}ms`;
    a.setAttribute('aria-label', p.name);

    const stockClass  = p.in_stock ? 'in-stock'  : 'out-stock';
    const stockLabel  = p.in_stock ? 'In Stock'  : 'Out of Stock';
    const featuredBadge = p.is_featured
      ? '<span class="badge-featured">★ Featured</span>'
      : '';

    const iconHtml = p.image_url
      ? `<img src="${escHtml(p.image_url)}" alt="${escHtml(p.name)}" loading="lazy">`
      : `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">${getCategoryIcon(p.category)}</svg>`;

    a.innerHTML = `
      <div class="card-icon">${iconHtml}</div>
      <div class="card-badges">
        <span class="badge-stock ${stockClass}">${stockLabel}</span>
        ${featuredBadge}
      </div>
      <div class="card-body">
        <p class="card-category">${escHtml(p.category || '')}</p>
        <h3 class="card-name">${escHtml(p.name)}</h3>
        <p class="card-desc">${escHtml(p.description || '')}</p>
      </div>
      <div class="card-footer">
        <div class="card-price">NPR ${parseFloat(p.price).toFixed(2)}<span></span></div>
        <div class="card-arrow">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
          </svg>
        </div>
      </div>`;
    return a;
  }

  // ── Show loading spinner ──────────────────────────────────
  function showSpinner() {
    grid.innerHTML = '<div class="spinner" role="status" aria-label="Loading products"></div>';
  }

  // ── Category pill clicks ──────────────────────────────────
  pills.forEach(pill => {
    pill.addEventListener('click', () => {
      pills.forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
      currentCategory = pill.dataset.category;
      fetchProducts();
    });
  });

  // ── Live search ───────────────────────────────────────────
  if (searchInput) {
    searchInput.addEventListener('input', () => {
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(() => {
        currentSearch = searchInput.value.trim();
        fetchProducts();
      }, 280);
    });
  }

  // ── Category SVG icons ────────────────────────────────────
  function getCategoryIcon(category) {
    const icons = {
      Scalpels: `<path stroke-linecap="round" stroke-linejoin="round"
        d="M12 3v1m0 16v1M4.22 4.22l.7.7m12.16 12.16.7.7M3 12h1m16 0h1M4.22 19.78l.7-.7M18.36 5.64l.7-.7
           M9 12l2 2 4-4"/>`,
      Scissors: `<path stroke-linecap="round" stroke-linejoin="round"
        d="M6 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm0 0l6 6m6-6a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0 0L6 18m0 3a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm6-12l6 6"/>`,
      Forceps: `<path stroke-linecap="round" stroke-linejoin="round"
        d="M8 4v16M16 4v16M8 12h8M5 4h3m8 0h3M5 20h3m8 0h3"/>`,
      Retractors: `<path stroke-linecap="round" stroke-linejoin="round"
        d="M4 12h16M4 6l4 6-4 6M20 6l-4 6 4 6"/>`,
      Sutures: `<path stroke-linecap="round" stroke-linejoin="round"
        d="M3 12c3-4 5-6 9-6s6 2 9 6c-3 4-5 6-9 6s-6-2-9-6zm9-2a2 2 0 1 1 0 4 2 2 0 0 1 0-4z"/>`,
      Clamps: `<path stroke-linecap="round" stroke-linejoin="round"
        d="M12 5v14M5 12h14M5 5l14 14M19 5 5 19"/>`,
      Needles: `<path stroke-linecap="round" stroke-linejoin="round"
        d="M12 2l-1 9 1 2 1-2-1-9zm0 11v9m-4-5h8"/>`,
      Specula: `<path stroke-linecap="round" stroke-linejoin="round"
        d="M12 4C8 4 5 8 5 12s3 8 7 8 7-4 7-8-3-8-7-8zm0 5v6m-3-3h6"/>`,
    };
    return icons[category] || `<path stroke-linecap="round" stroke-linejoin="round"
      d="M20 7H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2zM12 11v2m-4 0h8"/>`;
  }

  // ── XSS escape ────────────────────────────────────────────
  function escHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  // ── Initial load ──────────────────────────────────────────
  fetchProducts();

  // ── Typewriter effect (hero) ──────────────────────────────
  const taglineEl = document.getElementById('hero-tagline');
  if (taglineEl) {
    const phrases = [
      'Instruments engineered for precision.',
      'Trusted by surgeons worldwide.',
      'Quality that saves lives.',
      'Every procedure. Every time.',
    ];
    let phraseIdx = 0;
    let charIdx   = 0;
    let deleting  = false;
    let paused    = false;

    function typewriter() {
      if (paused) return;
      const phrase = phrases[phraseIdx];

      if (!deleting) {
        taglineEl.textContent = phrase.slice(0, charIdx + 1);
        charIdx++;
        if (charIdx === phrase.length) {
          paused = true;
          setTimeout(() => { paused = false; deleting = true; setTimeout(typewriter, 60); }, 2200);
          return;
        }
      } else {
        taglineEl.textContent = phrase.slice(0, charIdx - 1);
        charIdx--;
        if (charIdx === 0) {
          deleting = false;
          phraseIdx = (phraseIdx + 1) % phrases.length;
        }
      }
      setTimeout(typewriter, deleting ? 40 : 70);
    }

    typewriter();
  }

})();
