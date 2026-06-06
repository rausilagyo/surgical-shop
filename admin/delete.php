<?php
// ============================================================
// admin/delete.php — Delete handler (POST only)
// ============================================================
declare(strict_types=1);
require_once __DIR__ . '/../db.php';

if (session_status() === PHP_SESSION_NONE) session_start();
require_admin();

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    set_flash('error', 'Invalid product ID.');
    header('Location: index.php');
    exit;
}

$pdo = get_pdo();

// Get product name before deleting (for flash message)
$stmt = $pdo->prepare('SELECT name FROM products WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    set_flash('error', 'Product not found.');
    header('Location: index.php');
    exit;
}

$del = $pdo->prepare('DELETE FROM products WHERE id = :id');
$del->execute([':id' => $id]);

set_flash('success', 'Product "' . $product['name'] . '" deleted successfully.');
header('Location: index.php');
exit;
