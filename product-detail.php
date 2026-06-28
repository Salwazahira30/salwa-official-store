<?php
require_once __DIR__ . '/config/init.php';

$id = (int) ($_GET['id'] ?? 0);
$product = $id > 0 ? fetch_product($id) : null;
$pageTitle = $product ? $product['nama_produk'] . ' | Salwa Official Store' : 'Detail Produk | Salwa Official Store';

require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <?php if (!$product): ?>
            <div class="admin-panel reveal is-visible">
                <h2>Produk tidak ditemukan</h2>
                <p>Data produk yang Anda cari tidak tersedia atau sudah dihapus dari katalog.</p>
                <a href="<?= asset_url('products.php'); ?>" class="button button-primary">Kembali ke Product</a>
            </div>
        <?php else: ?>
            <div class="grid-2">
                <div class="glass-card reveal is-visible" style="padding:0;overflow:hidden;">
                    <img src="<?= e(product_image_url_from_product($product)); ?>" alt="<?= e($product['nama_produk']); ?>" style="width:100%;height:100%;object-fit:cover;min-height:420px;">
                </div>
                <div class="glass-card reveal is-visible" style="padding:1.4rem;">
                    <span class="badge"><?= e($product['kategori']); ?></span>
                    <h1 style="margin:1rem 0 0.5rem;">&nbsp;<?= e($product['nama_produk']); ?></h1>
                    <div class="price" style="font-size:1.8rem;margin-bottom:1rem;">Rp <?= number_format((float) $product['harga'], 0, ',', '.'); ?></div>
                    <p class="muted" style="line-height:1.9;"><?= nl2br(e($product['deskripsi'])); ?></p>
                    <p class="muted" style="line-height:1.9;">Produk ini ditampilkan untuk membantu calon pembeli memahami keunggulan, kategori, dan nilai yang Anda tawarkan secara lebih jelas sebelum melakukan order.</p>
                    <div class="card-actions">
                        <a href="<?= asset_url('contact.php'); ?>" class="button button-primary">Order Sekarang</a>
                        <a href="<?= asset_url('products.php'); ?>" class="button button-secondary">Lihat Produk Lain</a>
                    </div>
                    <div class="admin-note" style="margin-top:1rem;">
                        Ditambahkan pada: <?= e(date('d M Y, H:i', strtotime($product['created_at']))); ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
