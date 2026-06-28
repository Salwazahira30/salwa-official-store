<?php
$pageTitle = $pageTitle ?? 'Admin Dashboard';
$currentFile = basename(parse_url($_SERVER['SCRIPT_NAME'] ?? '', PHP_URL_PATH));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard admin Salwa Official Store.">
    <title><?= e($pageTitle); ?></title>
    <link rel="stylesheet" href="<?= asset_url('assets/css/style.css'); ?>">
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="admin-brand">
                <span class="brand-mark">S</span>
                <div>
                    <strong>Salwa Admin</strong>
                    <div class="meta">Dashboard modern</div>
                </div>
            </div>

            <div class="admin-note">
                Login sebagai: <?= e(admin_user()['username'] ?? 'admin'); ?>
            </div>

            <nav class="admin-menu">
                <a href="<?= asset_url('admin/dashboard.php'); ?>" class="<?= $currentFile === 'dashboard.php' ? 'active' : ''; ?>">Dashboard</a>
                <a href="<?= asset_url('admin/products.php'); ?>" class="<?= $currentFile === 'products.php' || $currentFile === 'product-form.php' ? 'active' : ''; ?>">CRUD Produk</a>
                <a href="<?= asset_url('index.php'); ?>">Lihat Website</a>
                <a href="<?= asset_url('logout.php'); ?>">Logout</a>
            </nav>
        </aside>

        <section class="admin-content">
            <div class="container" style="width:100%;max-width:none;padding:0;">
                <?php foreach (['success', 'warning', 'danger', 'auth'] as $flashKey): ?>
                    <?php if ($flash = flash($flashKey)): ?>
                        <div class="alert alert-<?= e($flash['type'] ?? 'success'); ?> reveal is-visible" style="margin-top:1rem;">
                            <?= e($flash['message'] ?? ''); ?>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
