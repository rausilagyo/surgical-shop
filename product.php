<?php
// ============================================================
// product.php — Single product detail page
// ============================================================
declare(strict_types=1);
require_once __DIR__ . '/db.php';

$pdo = get_pdo();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT * FROM products WHERE id = :id LIMIT 1'
);
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    // Inline 404 message rather than a separate file
    $notFound = true;
}

// Category icon SVG path data (same map as app.js)
$icons = [
    'Scalpels'   => 'M12 3v1m0 16v1M4.22 4.22l.7.7m12.16 12.16.7.7M3 12h1m16 0h1M4.22 19.78l.7-.7M18.36 5.64l.7-.7M9 12l2 2 4-4',
    'Scissors'   => 'M6 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm0 0l6 6m6-6a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0 0L6 18m0 3a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm6-12l6 6',
    'Forceps'    => 'M8 4v16M16 4v16M8 12h8M5 4h3m8 0h3M5 20h3m8 0h3',
    'Retractors' => 'M4 12h16M4 6l4 6-4 6M20 6l-4 6 4 6',
    'Sutures'    => 'M3 12c3-4 5-6 9-6s6 2 9 6c-3 4-5 6-9 6s-6-2-9-6zm9-2a2 2 0 1 1 0 4 2 2 0 0 1 0-4z',
    'Clamps'     => 'M12 5v14M5 12h14M5 5l14 14M19 5 5 19',
    'Needles'    => 'M12 2l-1 9 1 2 1-2-1-9zm0 11v9m-4-5h8',
    'Specula'    => 'M12 4C8 4 5 8 5 12s3 8 7 8 7-4 7-8-3-8-7-8zm0 5v6m-3-3h6',
];
$iconPath = $icons[$product['category'] ?? ''] ?? 'M20 7H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2zM12 11v2m-4 0h8';

$title = isset($notFound) ? '404 — Not Found' : htmlspecialchars($product['name']) . ' — SurgicalPro';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?></title>
  <link rel="stylesheet" href="style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>

<nav class="nav" role="navigation" aria-label="Main navigation">
  <a href="index.php" class="nav-logo">Surgical<span>Pro</span></a>
  <div class="nav-links">
    <a href="index.php#catalog">Catalog</a>
  </div>
</nav>

<?php if (isset($notFound)): ?>
  <main style="display:flex;align-items:center;justify-content:center;min-height:100vh;flex-direction:column;gap:1rem;text-align:center;padding:2rem;">
    <h1 style="font-family:var(--font-display);font-size:5rem;color:var(--accent);">404</h1>
    <p style="color:var(--muted);">Product not found.</p>
    <a href="index.php" class="hero-cta">Back to Catalog</a>
  </main>
<?php else: ?>
  <main>
    <div class="detail-wrap">
      <!-- Visual -->
      <div class="detail-visual">
        <?php if ($product['image_url']): ?>
          <img src="<?= htmlspecialchars($product['image_url'], ENT_QUOTES) ?>"
               alt="<?= htmlspecialchars($product['name'], ENT_QUOTES) ?>">
        <?php else: ?>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="<?= htmlspecialchars($iconPath) ?>"/>
          </svg>
        <?php endif; ?>
      </div>

      <!-- Info -->
      <div class="detail-info">
        <a href="index.php" class="detail-back" aria-label="Back to catalog">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
          </svg>
          Back to Catalog
        </a>

        <div class="detail-eyebrow">
          <span class="detail-category"><?= htmlspecialchars($product['category'] ?? '') ?></span>
        </div>

        <h1 class="detail-name"><?= htmlspecialchars($product['name']) ?></h1>

        <p class="detail-desc"><?= nl2br(htmlspecialchars($product['description'] ?? '')) ?></p>

        <div class="detail-price-row">
          <div class="detail-price">NPR <?= number_format((float)$product['price'], 2) ?></div>
          <?php
            $stockClass = $product['in_stock'] ? 'in-stock' : 'out-stock';
            $stockLabel = $product['in_stock'] ? 'In Stock' : 'Out of Stock';
          ?>
          <span class="badge-stock <?= $stockClass ?>"><?= $stockLabel ?></span>
          <?php if ($product['is_featured']): ?>
            <span class="badge-featured">★ Featured</span>
          <?php endif; ?>
        </div>

        <p style="font-size:0.78rem;color:var(--muted);margin-top:0.5rem;">
          SKU #<?= str_pad((string)$product['id'], 5, '0', STR_PAD_LEFT) ?> &nbsp;·&nbsp;
          Added <?= date('F j, Y', strtotime($product['created_at'])) ?>
        </p>
      </div>
    </div>
  </main>
<?php endif; ?>

<footer>
  <p>&copy; <?= date('Y') ?> SurgicalPro. For professional use only.</p>
</footer>

</body>
</html>
