<?php
// ============================================================
// index.php — Public homepage
// ============================================================
declare(strict_types=1);
require_once __DIR__ . '/db.php';

$pdo = get_pdo();

// Fetch distinct categories for filter pills
$cats = $pdo->query('SELECT DISTINCT category FROM products ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SurgicalPro — Precision Surgical Instruments</title>
  <meta name="description" content="Professional surgical instruments for medical professionals. Browse our catalog of scalpels, scissors, forceps, retractors, and more.">
  <link rel="stylesheet" href="style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>

<!-- ── Navigation ─────────────────────────────────────── -->
<nav class="nav" role="navigation" aria-label="Main navigation">
  <a href="index.php" class="nav-logo">Surgical<span>Pro</span></a>
  <div class="nav-links">
    <a href="#catalog">Catalog</a>
    <a href="#catalog">Categories</a>
  </div>
</nav>

<!-- ── Hero ───────────────────────────────────────────── -->
<section class="hero" aria-label="Hero">
  <div class="hero-bg" aria-hidden="true"></div>
  <div class="hero-content">
    <span class="hero-eyebrow">Medical Grade Instruments</span>
    <h1>Precision.<br><em>Quality.</em> Trust.</h1>
    <p class="hero-tagline" id="hero-tagline" aria-live="polite"></p><span class="cursor" aria-hidden="true"></span>
    <a href="#catalog" class="hero-cta">
      Browse Catalog
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
      </svg>
    </a>
  </div>
  <div class="hero-scroll-hint" aria-hidden="true">
    <span>Scroll</span>
    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
    </svg>
  </div>
</section>

<!-- ── Catalog ────────────────────────────────────────── -->
<main id="catalog">
  <div class="section">
    <div class="section-header">
      <h2 class="section-title">Our <span>Catalog</span></h2>
    </div>

    <!-- Search & filter -->
    <div class="search-bar-wrap" role="search">
      <div class="search-input-wrap">
        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
        </svg>
        <input
          type="search"
          id="search-input"
          placeholder="Search instruments…"
          aria-label="Search surgical instruments"
          autocomplete="off"
          spellcheck="false"
        >
      </div>
      <div class="filter-pills" role="group" aria-label="Filter by category">
        <button class="pill active" data-category="all">All</button>
        <?php foreach ($cats as $cat): ?>
          <button class="pill" data-category="<?= htmlspecialchars($cat, ENT_QUOTES) ?>">
            <?= htmlspecialchars($cat, ENT_QUOTES) ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Product grid (populated by app.js) -->
    <div id="product-grid" role="list" aria-label="Product catalog" aria-live="polite">
      <div class="spinner" role="status" aria-label="Loading products"></div>
    </div>
  </div>
</main>

<!-- ── Footer ─────────────────────────────────────────── -->
<footer>
  <p>&copy; <?= date('Y') ?> SurgicalPro. For professional use only.</p>
</footer>

<script src="app.js"></script>
</body>
</html>
