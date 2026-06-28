<?php
require_once __DIR__ . '/config/init.php';

$pageTitle = 'Product | Salwa Official Store';
$search = trim((string) ($_GET['q'] ?? ''));
$products = fetch_products($search);

require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="section-title reveal is-visible">
            <span class="badge">Product Catalog</span>
            <h2>Katalog produk yang dirancang untuk menonjolkan kualitas dan nilai jual</h2>
            <p>Gunakan kolom pencarian untuk menemukan produk berdasarkan nama, kategori, atau deskripsi dengan tampilan yang tetap rapi dan premium.</p>
        </div>

        <form class="glass-card reveal is-visible" method="get" style="padding:1rem;display:flex;gap:0.75rem;align-items:center;flex-wrap:wrap;margin-bottom:1.5rem;">
            <input class="form-control" type="search" name="q" placeholder="Cari produk..." value="<?= e($search); ?>" style="flex:1;min-width:220px;">
            <button class="button button-primary" type="submit">Search</button>
            <?php if ($search !== ''): ?>
                <a class="button button-secondary" href="<?= asset_url('products.php'); ?>">Reset</a>
            <?php endif; ?>
        </form>

        <?php if ($products === []): ?>
            <div class="admin-panel reveal">
                <h3>Produk tidak ditemukan</h3>
                <p>Periksa kata kunci pencarian atau tambahkan produk baru di dashboard admin agar katalog tetap lengkap dan menarik.</p>
            </div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <article class="product-card reveal">
                        <div class="product-image">
                            <img src="<?= e(product_image_url_from_product($product)); ?>" alt="<?= e($product['nama_produk']); ?>">
                        </div>
                        <div class="product-body">
                            <div class="chip"><?= e($product['kategori']); ?></div>
                            <div class="product-top">
                                <h3><?= e($product['nama_produk']); ?></h3>
                                <div class="price">Rp <?= number_format((float) $product['harga'], 0, ',', '.'); ?></div>
                            </div>
                            <p class="muted"><?= e(mb_strimwidth($product['deskripsi'], 0, 120, '...')); ?></p>
                            <div class="card-actions">
                                <a class="button button-primary button-sm" href="<?= asset_url('product-detail.php?id=' . (int) $product['id']); ?>">Detail</a>
                                <a class="button button-secondary button-sm" href="<?= asset_url('contact.php'); ?>">Tanya Produk</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
