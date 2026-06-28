<?php
require_once __DIR__ . '/config/init.php';

$pageTitle = 'Home | Salwa Official Store';
$featuredProducts = fetch_products('', 6);
$stats = [
    ['label' => 'Produk Aktif', 'value' => count_products() . '+'],
    ['label' => 'Kategori', 'value' => count_categories() . '+'],
    ['label' => 'Testimoni', 'value' => count_testimonials() . '+'],
];

require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy reveal is-visible">
            <span class="badge">Salwa Official Store</span>
            <h1>Temukan produk pilihan yang tampil premium, nyaman dilihat, dan siap menarik pembeli.</h1>
            <p>Salwa Official Store menghadirkan katalog produk yang dibuat dengan tampilan modern, harga yang bersahabat, dan pengalaman belanja yang terasa profesional.</p>

            <div class="hero-actions">
                <a href="<?= asset_url('products.php'); ?>" class="button button-primary">Lihat Produk</a>
                <a href="<?= asset_url('contact.php'); ?>" class="button button-secondary">Hubungi Kami</a>
            </div>

            <div class="stats-grid">
                <?php foreach ($stats as $stat): ?>
                    <div class="stat-card">
                        <h3><?= e($stat['value']); ?></h3>
                        <p><?= e($stat['label']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="hero-visual reveal is-visible">
            <div class="glass-card hero-bubble">
                <div class="hero-badge">Live Catalog • Fast Loading • Responsive</div>
                <div class="hero-product">
                    <img src="<?= e(asset_url('assets/images/product-placeholder.jpg')); ?>" alt="Featured product">
                </div>
            </div>
            <!-- <div class="glass-card hero-panel">
                <h3 style="margin-top:0;">Dashboard admin modern</h3>
                <p class="muted">Sidebar fixed, statistik singkat, CRUD produk, upload gambar, dan notifikasi SweetAlert untuk alur kerja yang lebih nyaman.</p>
            </div> -->
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="section-title reveal">
            <span class="badge">Keunggulan</span>
            <h2>Mengapa toko ini lebih meyakinkan calon pembeli</h2>
            <p>Setiap elemen dirancang untuk membangun trust, menonjolkan produk, dan memperkuat citra brand agar toko terlihat lebih siap jual.</p>
        </div>

        <div class="grid-3">
            <div class="feature-card reveal">
                <h3>Brand look yang lebih premium</h3>
                <p>Card transparan, blur lembut, shadow elegan, dan border radius 20px memberi kesan toko yang rapi, modern, dan mudah dipercaya.</p>
            </div>
            <div class="feature-card reveal">
                <h3>Experience yang mulus</h3>
                <p>Reveal on scroll, hover naik pada kartu produk, serta transisi 0.3s–0.5s membuat katalog terasa hidup dan enak dijelajahi.</p>
            </div>
            <div class="feature-card reveal">
                <h3>Operasional toko lebih cepat</h3>
                <p>Login session, dashboard statistik, CRUD produk, validasi form, dan upload gambar membantu Anda update katalog tanpa ribet.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title reveal">
            <span class="badge">Produk Unggulan</span>
            <h2>Produk yang tampil meyakinkan sejak pertama kali dilihat</h2>
            <p>Data diambil dari database MySQL dan ditata agar setiap produk terlihat jelas, menarik, serta mudah dipahami calon pembeli.</p>
        </div>

        <?php if ($featuredProducts === []): ?>
            <div class="admin-panel reveal">
                <h3>Belum ada produk</h3>
                <p>Masuk ke dashboard admin untuk menambahkan produk pertama Anda.</p>
                <a href="<?= asset_url('login.php'); ?>" class="button button-primary button-sm">Masuk Admin</a>
            </div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($featuredProducts as $product): ?>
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
                            <p class="muted"><?= e(mb_strimwidth($product['deskripsi'], 0, 110, '...')); ?></p>
                            <div class="card-actions">
                                <a class="button button-primary button-sm" href="<?= asset_url('product-detail.php?id=' . (int) $product['id']); ?>">Detail</a>
                                <a class="button button-secondary button-sm" href="<?= asset_url('contact.php'); ?>">Order Sekarang</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="section-title reveal">
            <span class="badge">Testimoni</span>
            <h2>Ulasan yang membantu toko terlihat lebih kredibel</h2>
        </div>

        <div class="grid-3">
            <?php
            $testimonials = [
                ['name' => 'Alya', 'role' => 'Pelanggan', 'text' => 'Tampilannya modern dan proses lihat produk jadi terasa profesional.'],
                ['name' => 'Rizky', 'role' => 'Reseller', 'text' => 'Dashboard admin sangat membantu untuk menambah produk dengan cepat.'],
                ['name' => 'Nadia', 'role' => 'Customer', 'text' => 'Navigasi responsif dan animasinya halus di mobile.'],
            ];
            foreach ($testimonials as $testimonial):
            ?>
                <div class="testimonial-card reveal">
                    <div class="rating">★★★★★</div>
                    <p><?= e($testimonial['text']); ?></p>
                    <div style="display:flex;align-items:center;gap:0.8rem;margin-top:1rem;">
                        <div class="avatar"><?= e(mb_substr($testimonial['name'], 0, 1)); ?></div>
                        <div>
                            <strong><?= e($testimonial['name']); ?></strong>
                            <div class="meta"><?= e($testimonial['role']); ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="admin-panel reveal" style="display:flex;justify-content:space-between;gap:1rem;align-items:center;flex-wrap:wrap;">
            <div>
                <span class="badge">Siap Dijalankan</span>
                <h2 style="margin:0.75rem 0 0.35rem;">Website yang dirancang untuk membantu toko terlihat lebih serius dan lebih siap jual.</h2>
                <p class="muted" style="margin:0;max-width:760px;">Struktur sederhana, mudah dirawat, dan bisa dikembangkan menjadi sistem penjualan yang lebih besar tanpa mengubah fondasi utamanya.</p>
            </div>
            <a href="<?= asset_url('products.php'); ?>" class="button button-primary">Masuk Catalog</a>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
