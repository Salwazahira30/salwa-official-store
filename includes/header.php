<?php
$pageTitle = $pageTitle ?? 'Salwa Official Store';
$currentFile = basename(parse_url($_SERVER['SCRIPT_NAME'] ?? '', PHP_URL_PATH));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Personal selling website modern untuk produk Salwa Official Store.">
    <title><?= e($pageTitle); ?></title>
    <link rel="stylesheet" href="<?= asset_url('assets/css/style.css'); ?>">
</head>
<body>
    <header class="navbar">
        <div class="container navbar-inner">
            <a class="brand" href="<?= asset_url('index.php'); ?>">
                <span class="brand-mark">S</span>
                <span>Salwa Official Store</span>
            </a>

            <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-label="Toggle navigation">☰</button>

            <nav class="nav-links" data-nav-links>
                <a href="<?= asset_url('index.php'); ?>" class="<?= $currentFile === 'index.php' ? 'active' : ''; ?>">Home</a>
                <a href="<?= asset_url('about.php'); ?>" class="<?= $currentFile === 'about.php' ? 'active' : ''; ?>">About</a>
                <a href="<?= asset_url('products.php'); ?>" class="<?= $currentFile === 'products.php' || $currentFile === 'product-detail.php' ? 'active' : ''; ?>">Product</a>
                <a href="<?= asset_url('testimoni.php'); ?>" class="<?= $currentFile === 'testimoni.php' ? 'active' : ''; ?>">Testimoni</a>
                <a href="<?= asset_url('contact.php'); ?>" class="<?= $currentFile === 'contact.php' ? 'active' : ''; ?>">Contact</a>
                <a href="<?= asset_url('login.php'); ?>">Admin</a>
            </nav>
        </div>
    </header>
    <main>
        <div class="container" style="padding-top:1rem;">
            <?php foreach (['success', 'warning', 'danger', 'auth'] as $flashKey): ?>
                <?php if ($flash = flash($flashKey)): ?>
                    <div class="alert alert-<?= e($flash['type'] ?? 'success'); ?> reveal is-visible" style="margin-top:1rem;">
                        <?= e($flash['message'] ?? ''); ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
