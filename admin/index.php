<?php
// ============================================================
// admin/index.php — Dashboard: stats + product table
// ============================================================
declare(strict_types=1);
require_once __DIR__ . '/../db.php';

if (session_status() === PHP_SESSION_NONE) session_start();
require_admin();

$pdo = get_pdo();

// Stats
$total    = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$inStock  = (int)$pdo->query('SELECT COUNT(*) FROM products WHERE in_stock = 1')->fetchColumn();
$outStock = $total - $inStock;

// All products
$products = $pdo->query(
    'SELECT id, name, category, price, in_stock, is_featured, image_url
     FROM products ORDER BY created_at DESC'
)->fetchAll();

$flash = get_flash();

$iconPaths = [
    'Scalpels'   => 'M12 3v1m0 16v1M4.22 4.22l.7.7m12.16 12.16.7.7M3 12h1m16 0h1M4.22 19.78l.7-.7M18.36 5.64l.7-.7M9 12l2 2 4-4',
    'Scissors'   => 'M6 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm0 0l6 6m6-6a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0 0L6 18m0 3a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm6-12l6 6',
    'Forceps'    => 'M8 4v16M16 4v16M8 12h8M5 4h3m8 0h3M5 20h3m8 0h3',
    'Retractors' => 'M4 12h16M4 6l4 6-4 6M20 6l-4 6 4 6',
    'Sutures'    => 'M3 12c3-4 5-6 9-6s6 2 9 6c-3 4-5 6-9 6s-6-2-9-6zm9-2a2 2 0 1 1 0 4 2 2 0 0 1 0-4z',
    'Clamps'     => 'M12 5v14M5 12h14M5 5l14 14M19 5 5 19',
    'Needles'    => 'M12 2l-1 9 1 2 1-2-1-9zm0 11v9m-4-5h8',
    'Specula'    => 'M12 4C8 4 5 8 5 12s3 8 7 8 7-4 7-8-3-8-7-8zm0 5v6m-3-3h6',
];
$defaultIcon = 'M20 7H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2zM12 11v2m-4 0h8';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — SurgicalPro Admin</title>
  <link rel="stylesheet" href="style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>

<div class="admin-layout">
  <?php include __DIR__ . '/_sidebar.php'; ?>

  <div class="admin-main">
    <header class="topbar">
      <h1 class="topbar-title">Dashboard</h1>
      <div class="topbar-user">
        <div class="avatar"><?= strtoupper(substr($_SESSION['admin_username'] ?? 'A', 0, 1)) ?></div>
        <span><?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></span>
      </div>
    </header>

    <main class="content-area">

      <?php if ($flash): ?>
        <div class="flash <?= htmlspecialchars($flash['type']) ?>" role="alert">
          <?php if ($flash['type'] === 'success'): ?>
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
          <?php else: ?>
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
            </svg>
          <?php endif; ?>
          <?= htmlspecialchars($flash['message']) ?>
        </div>
      <?php endif; ?>

      <!-- Stats -->
      <div class="stat-cards">
        <div class="stat-card accent">
          <p class="stat-label">Total Products</p>
          <p class="stat-value"><?= $total ?></p>
        </div>
        <div class="stat-card success">
          <p class="stat-label">In Stock</p>
          <p class="stat-value"><?= $inStock ?></p>
        </div>
        <div class="stat-card danger">
          <p class="stat-label">Out of Stock</p>
          <p class="stat-value"><?= $outStock ?></p>
        </div>
      </div>

      <!-- Product table -->
      <div class="panel">
        <div class="panel-header">
          <h2 class="panel-title">All Products</h2>
          <a href="add.php" class="btn btn-primary btn-sm">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
            </svg>
            Add Product
          </a>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th></th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Featured</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($products)): ?>
                <tr>
                  <td colspan="7" style="text-align:center;color:var(--text-2);padding:2rem;">
                    No products yet. <a href="add.php" style="color:var(--accent);">Add one now.</a>
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($products as $p): ?>
                  <?php $iconPath = $iconPaths[$p['category']] ?? $defaultIcon; ?>
                  <tr>
                    <td>
                      <div class="td-icon">
                        <?php if ($p['image_url']): ?>
                          <img src="<?= htmlspecialchars($p['image_url'], ENT_QUOTES) ?>"
                               alt=""
                               style="width:40px;height:40px;object-fit:cover;border-radius:6px;">
                        <?php else: ?>
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="<?= htmlspecialchars($iconPath) ?>"/>
                          </svg>
                        <?php endif; ?>
                      </div>
                    </td>
                    <td class="td-name"><?= htmlspecialchars($p['name']) ?></td>
                    <td class="td-muted"><?= htmlspecialchars($p['category'] ?? '—') ?></td>
                    <td>NPR <?= number_format((float)$p['price'], 2) ?></td>
                    <td>
                      <span class="badge <?= $p['in_stock'] ? 'badge-success' : 'badge-danger' ?>">
                        <?= $p['in_stock'] ? 'In Stock' : 'Out of Stock' ?>
                      </span>
                    </td>
                    <td>
                      <?php if ($p['is_featured']): ?>
                        <span class="badge" style="background:rgba(201,168,76,.12);color:#92610a;border:1px solid rgba(201,168,76,.25);">★ Yes</span>
                      <?php else: ?>
                        <span class="td-muted">—</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <div class="actions">
                        <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                        <button
                          class="btn btn-danger btn-sm"
                          onclick="openDeleteModal(<?= $p['id'] ?>, <?= htmlspecialchars(json_encode($p['name'])) ?>)"
                          type="button"
                        >Delete</button>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </main>
  </div>
</div>

<!-- Delete confirmation modal -->
<div class="modal-overlay" id="delete-overlay" role="dialog" aria-modal="true" aria-labelledby="modal-title">
  <div class="modal">
    <h3 id="modal-title">Delete Product?</h3>
    <p id="modal-desc">This action cannot be undone.</p>
    <form method="POST" action="delete.php" id="delete-form">
      <input type="hidden" name="id" id="modal-product-id">
      <div class="modal-actions">
        <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Cancel</button>
        <button type="submit" class="btn btn-danger">Yes, Delete</button>
      </div>
    </form>
  </div>
</div>

<script>
function openDeleteModal(id, name) {
  document.getElementById('modal-product-id').value = id;
  document.getElementById('modal-desc').textContent =
    'Are you sure you want to delete "' + name + '"? This action cannot be undone.';
  document.getElementById('delete-overlay').classList.add('open');
}
function closeDeleteModal() {
  document.getElementById('delete-overlay').classList.remove('open');
}
document.getElementById('delete-overlay').addEventListener('click', function(e) {
  if (e.target === this) closeDeleteModal();
});
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closeDeleteModal();
});
</script>

</body>
</html>
