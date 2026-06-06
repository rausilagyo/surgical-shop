<?php
// ============================================================
// admin/edit.php — Edit existing product
// ============================================================
declare(strict_types=1);
require_once __DIR__ . '/../db.php';

if (session_status() === PHP_SESSION_NONE) session_start();
require_admin();

$pdo = get_pdo();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
   ?? filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    set_flash('error', 'Invalid product ID.');
    header('Location: index.php');
    exit;
}

// Load existing product
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    set_flash('error', 'Product not found.');
    header('Location: index.php');
    exit;
}

$categories = ['Scalpels','Scissors','Forceps','Retractors','Sutures','Clamps','Needles','Specula'];
$errors = [];

// Populate values (from POST on re-render, else from DB)
$values = [
    'name'        => $product['name'],
    'description' => $product['description'],
    'category'    => $product['category'],
    'price'       => $product['price'],
    'in_stock'    => (int)$product['in_stock'],
    'is_featured' => (int)$product['is_featured'],
    'image_url'   => $product['image_url'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['name']        = trim($_POST['name'] ?? '');
    $values['description'] = trim($_POST['description'] ?? '');
    $values['category']    = trim($_POST['category'] ?? '');
    $values['price']       = trim($_POST['price'] ?? '');
    $values['in_stock']    = isset($_POST['in_stock']) ? 1 : 0;
    $values['is_featured'] = isset($_POST['is_featured']) ? 1 : 0;
    $values['image_url']   = trim($_POST['image_url'] ?? '');

    if ($values['name'] === '') $errors[] = 'Product name is required.';
    if (!in_array($values['category'], $categories, true)) $errors[] = 'Please select a valid category.';
    if (!is_numeric($values['price']) || (float)$values['price'] < 0)
        $errors[] = 'Price must be a non-negative number.';

    if (empty($errors)) {
        $upd = $pdo->prepare(
            'UPDATE products
             SET name = :name, description = :description, category = :category,
                 price = :price, in_stock = :in_stock, is_featured = :is_featured,
                 image_url = :image_url
             WHERE id = :id'
        );
        $upd->execute([
            ':name'        => $values['name'],
            ':description' => $values['description'],
            ':category'    => $values['category'],
            ':price'       => (float)$values['price'],
            ':in_stock'    => $values['in_stock'],
            ':is_featured' => $values['is_featured'],
            ':image_url'   => $values['image_url'] !== '' ? $values['image_url'] : null,
            ':id'          => $id,
        ]);
        set_flash('success', 'Product "' . $values['name'] . '" updated successfully.');
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Product — SurgicalPro Admin</title>
  <link rel="stylesheet" href="style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>

<div class="admin-layout">
  <?php include __DIR__ . '/_sidebar.php'; ?>

  <div class="admin-main">
    <header class="topbar">
      <h1 class="topbar-title">Edit Product</h1>
      <div class="topbar-user">
        <div class="avatar"><?= strtoupper(substr($_SESSION['admin_username'] ?? 'A', 0, 1)) ?></div>
        <span><?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></span>
      </div>
    </header>

    <main class="content-area">

      <?php if (!empty($errors)): ?>
        <div class="flash error" role="alert">
          <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
          </svg>
          <div><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div>
        </div>
      <?php endif; ?>

      <div class="panel">
        <div class="panel-header">
          <h2 class="panel-title">
            Editing: <?= htmlspecialchars($product['name']) ?>
            <small style="font-weight:400;color:var(--text-2);font-size:0.8rem;"> — SKU #<?= str_pad((string)$id, 5, '0', STR_PAD_LEFT) ?></small>
          </h2>
          <a href="index.php" class="btn btn-secondary btn-sm">← Back</a>
        </div>
        <div class="panel-body">
          <form method="POST" action="edit.php?id=<?= $id ?>" novalidate>
            <input type="hidden" name="id" value="<?= $id ?>">
            <div class="form-grid">

              <div class="form-group">
                <label for="name">Product Name <span style="color:var(--danger)">*</span></label>
                <input type="text" id="name" name="name" class="form-control"
                  value="<?= htmlspecialchars($values['name'], ENT_QUOTES) ?>" required>
              </div>

              <div class="form-group">
                <label for="category">Category <span style="color:var(--danger)">*</span></label>
                <select id="category" name="category" class="form-control" required>
                  <option value="">— Select category —</option>
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat, ENT_QUOTES) ?>"
                      <?= $values['category'] === $cat ? 'selected' : '' ?>>
                      <?= htmlspecialchars($cat) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="form-group col-full">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control"><?= htmlspecialchars($values['description'] ?? '', ENT_QUOTES) ?></textarea>
              </div>

              <div class="form-group">
                <label for="price">Price (NPR) <span style="color:var(--danger)">*</span></label>
                <input type="number" id="price" name="price" class="form-control"
                  value="<?= htmlspecialchars((string)$values['price'], ENT_QUOTES) ?>"
                  min="0" step="0.01" required>
              </div>

              <div class="form-group">
                <label for="image_url">Image URL</label>
                <input type="url" id="image_url" name="image_url" class="form-control"
                  value="<?= htmlspecialchars($values['image_url'], ENT_QUOTES) ?>"
                  placeholder="https://…" oninput="previewImage(this.value)">
                <div class="img-placeholder <?= $values['image_url'] ? 'hidden' : '' ?>" id="img-placeholder">No image — icon will be shown</div>
                <img id="img-preview"
                  class="img-preview <?= $values['image_url'] ? 'visible' : '' ?>"
                  src="<?= htmlspecialchars($values['image_url'], ENT_QUOTES) ?>"
                  alt="Image preview">
              </div>

              <div class="form-group">
                <label>In Stock</label>
                <div class="toggle-wrap">
                  <input type="checkbox" id="in_stock" name="in_stock"
                    <?= $values['in_stock'] ? 'checked' : '' ?>>
                  <label class="toggle" for="in_stock" aria-label="Toggle in stock"></label>
                  <span class="toggle-label" id="stock-label"><?= $values['in_stock'] ? 'In Stock' : 'Out of Stock' ?></span>
                </div>
              </div>

              <div class="form-group">
                <label>Featured Product</label>
                <div class="toggle-wrap">
                  <input type="checkbox" id="is_featured" name="is_featured"
                    <?= $values['is_featured'] ? 'checked' : '' ?>>
                  <label class="toggle" for="is_featured" aria-label="Toggle featured"></label>
                  <span class="toggle-label" id="featured-label"><?= $values['is_featured'] ? 'Featured' : 'Not Featured' ?></span>
                </div>
              </div>

              <div class="col-full" style="display:flex;gap:0.75rem;margin-top:0.5rem;">
                <button type="submit" class="btn btn-primary">
                  <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                  </svg>
                  Update Product
                </button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
              </div>

            </div>
          </form>
        </div>
      </div>

    </main>
  </div>
</div>

<script>
function previewImage(url) {
  const img = document.getElementById('img-preview');
  const ph  = document.getElementById('img-placeholder');
  if (url && url.trim() !== '') {
    img.src = url;
    img.onload  = () => { img.classList.add('visible'); ph.classList.add('hidden'); };
    img.onerror = () => { img.classList.remove('visible'); ph.classList.remove('hidden'); };
  } else {
    img.classList.remove('visible');
    img.src = '';
    ph.classList.remove('hidden');
  }
}

document.getElementById('in_stock').addEventListener('change', function() {
  document.getElementById('stock-label').textContent = this.checked ? 'In Stock' : 'Out of Stock';
});
document.getElementById('is_featured').addEventListener('change', function() {
  document.getElementById('featured-label').textContent = this.checked ? 'Featured' : 'Not Featured';
});
</script>

</body>
</html>
