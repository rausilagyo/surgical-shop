<?php
// ============================================================
// admin/_sidebar.php — Shared sidebar partial
// ============================================================
$current = basename($_SERVER['PHP_SELF']);
function nav_active(string $file, string $current): string {
    return $file === $current ? ' active' : '';
}
?>
<aside class="sidebar" role="navigation" aria-label="Admin navigation">
  <div class="sidebar-logo">
    Surgical<span>Pro</span>
    <small>Admin Panel</small>
  </div>

  <nav class="sidebar-nav">
    <a href="index.php" class="sidebar-link<?= nav_active('index.php', $current) ?>">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round"
          d="M3 12l9-9 9 9M5 10v9a1 1 0 0 0 1 1h4v-4h4v4h4a1 1 0 0 0 1-1v-9"/>
      </svg>
      Dashboard
    </a>

    <div class="sidebar-divider"></div>

    <a href="index.php" class="sidebar-link<?= nav_active('products', $current) ?>">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round"
          d="M20 7H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2zM12 11v2"/>
      </svg>
      Products
    </a>

    <a href="add.php" class="sidebar-link<?= nav_active('add.php', $current) ?>">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
      </svg>
      Add Product
    </a>
  </nav>

  <div class="sidebar-logout">
    <a href="logout.php" class="sidebar-link" style="color:var(--danger);">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round"
          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h5a2 2 0 0 1 2 2v1"/>
      </svg>
      Logout
    </a>
  </div>
</aside>
