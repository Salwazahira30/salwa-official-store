<?php
require_once __DIR__ . '/../config/init.php';
require_admin();

$pageTitle = 'Dashboard Admin | Salwa Official Store';
$totalValueResult = db()->query('SELECT COALESCE(SUM(harga), 0) AS total_value FROM produk');
$totalValue = (int) ($totalValueResult->fetch_assoc()['total_value'] ?? 0);
$latestProducts = fetch_products('', 5);
$latestProductTime = 'Belum ada data';
if ($latestProducts !== []) {
    $latestProductTime = date('d M Y, H:i', strtotime($latestProducts[0]['created_at']));
}

require_once __DIR__ . '/includes/header.php';
?>
<div class="admin-topbar">
    <div>
        <span class="badge">Dashboard</span>
        <h1>Selamat datang, <?= e(admin_user()['username'] ?? 'admin'); ?></h1>
        <div class="meta">Ringkasan performa katalog, nilai produk, dan update terbaru</div>
    </div>
    <a href="<?= asset_url('admin/product-form.php'); ?>" class="button button-primary">Tambah Produk</a>
</div>

<div class="admin-grid">
    <div class="admin-card kpi reveal is-visible">
        <span class="badge">Total Produk</span>
        <h3><?= count_products(); ?></h3>
        <p>Produk aktif yang tampil ke pelanggan</p>
    </div>
    <div class="admin-card kpi reveal is-visible">
        <span class="badge">Kategori</span>
        <h3><?= count_categories(); ?></h3>
        <p>Kategori yang membantu katalog terlihat lebih rapi</p>
    </div>
    <div class="admin-card kpi reveal is-visible">
        <span class="badge">Total Nilai</span>
        <h3>Rp <?= number_format($totalValue, 0, ',', '.'); ?></h3>
        <p>Gambaran nilai koleksi produk yang dikelola</p>
    </div>
    <div class="admin-card kpi reveal is-visible">
        <span class="badge">Update Terakhir</span>
        <h3 style="font-size:1.15rem;line-height:1.5;"><?= e($latestProductTime); ?></h3>
        <p>Waktu penambahan produk terakhir</p>
    </div>
</div>

<div class="admin-panel reveal is-visible">
    <div class="section-title" style="margin-bottom:1rem;">
        <span class="badge">Produk Terbaru</span>
        <h2 style="margin:0;">Daftar terbaru dari katalog</h2>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($latestProducts === []): ?>
                    <tr>
                        <td colspan="4">Belum ada produk. Tambahkan dari menu CRUD Produk.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($latestProducts as $product): ?>
                        <tr>
                            <td><?= e($product['nama_produk']); ?></td>
                            <td><?= e($product['kategori']); ?></td>
                            <td>Rp <?= number_format((float) $product['harga'], 0, ',', '.'); ?></td>
                            <td><?= e(date('d M Y, H:i', strtotime($product['created_at']))); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
