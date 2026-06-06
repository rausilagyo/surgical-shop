<?php
// ============================================================
// api.php — JSON endpoints: list, search, filter, single
// ============================================================
declare(strict_types=1);
require_once __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$pdo    = get_pdo();
$action = $_GET['action'] ?? 'list';

try {
    match ($action) {
        'list'    => handle_list($pdo),
        'product' => handle_product($pdo),
        default   => json_error('Unknown action', 400),
    };
} catch (Throwable $e) {
    json_error('Server error: ' . $e->getMessage(), 500);
}

// ── List / search / filter ────────────────────────────────
function handle_list(PDO $pdo): void {
    $q        = trim($_GET['q']        ?? '');
    $category = trim($_GET['category'] ?? '');

    $where  = [];
    $params = [];

    if ($q !== '') {
        $where[]        = '(p.name LIKE :q OR p.description LIKE :q2 OR p.category LIKE :q3)';
        $params[':q']   = '%' . $q . '%';
        $params[':q2']  = '%' . $q . '%';
        $params[':q3']  = '%' . $q . '%';
    }

    if ($category !== '' && $category !== 'all') {
        $where[]             = 'p.category = :category';
        $params[':category'] = $category;
    }

    $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $sql = "SELECT p.id, p.name, p.description, p.category,
                   p.price, p.in_stock, p.is_featured, p.image_url
            FROM products p
            {$whereClause}
            ORDER BY p.is_featured DESC, p.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();

    // Cast types
    foreach ($products as &$product) {
        $product['in_stock']   = (bool)$product['in_stock'];
        $product['is_featured'] = (bool)$product['is_featured'];
        $product['price']      = (float)$product['price'];
    }
    unset($product);

    echo json_encode(['products' => $products], JSON_UNESCAPED_UNICODE);
}

// ── Single product ────────────────────────────────────────
function handle_product(PDO $pdo): void {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id) { json_error('Invalid product id', 400); return; }

    $stmt = $pdo->prepare(
        'SELECT id, name, description, category, price, in_stock, is_featured, image_url, created_at
         FROM products WHERE id = :id LIMIT 1'
    );
    $stmt->execute([':id' => $id]);
    $product = $stmt->fetch();

    if (!$product) { json_error('Product not found', 404); return; }

    $product['in_stock']    = (bool)$product['in_stock'];
    $product['is_featured'] = (bool)$product['is_featured'];
    $product['price']       = (float)$product['price'];

    echo json_encode(['product' => $product], JSON_UNESCAPED_UNICODE);
}

// ── Helpers ───────────────────────────────────────────────
function json_error(string $message, int $code = 400): void {
    http_response_code($code);
    echo json_encode(['error' => $message]);
}
