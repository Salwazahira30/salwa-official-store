<?php
require_once __DIR__ . '/config/init.php';

$pageTitle = 'Testimoni | Salwa Official Store';
$testimonials = [
    ['name' => 'Alya', 'role' => 'Pelanggan', 'text' => 'Website ini terlihat sangat profesional dan mudah digunakan di HP.', 'rating' => 5],
    ['name' => 'Rizky', 'role' => 'Reseller', 'text' => 'Dashboard adminnya rapi dan membuat proses input produk jadi cepat.', 'rating' => 5],
    ['name' => 'Nadia', 'role' => 'Customer', 'text' => 'Animasi scroll dan hover-nya memberikan kesan modern yang kuat.', 'rating' => 5],
    ['name' => 'Fajar', 'role' => 'Owner UMKM', 'text' => 'Tampilan dark mode dan glassmorphism-nya sangat cocok untuk brand modern.', 'rating' => 5],
    ['name' => 'Sinta', 'role' => 'Pembeli', 'text' => 'Navigasinya jelas, katalog produk mudah dicari, dan tampilannya enak dilihat.', 'rating' => 5],
    ['name' => 'Dimas', 'role' => 'Pelanggan', 'text' => 'Responsive di tablet dan mobile. Cocok untuk promosi produk secara digital.', 'rating' => 5],
];

require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="section-title reveal is-visible">
            <span class="badge">Testimoni</span>
            <h2>Ulasan pelanggan yang memperkuat kepercayaan terhadap toko</h2>
            <p>Card testimonial dibuat dengan gaya modern dan rating bintang agar reputasi toko terasa lebih meyakinkan bagi calon pembeli.</p>
        </div>

        <div class="grid-3">
            <?php foreach ($testimonials as $testimonial): ?>
                <article class="testimonial-card reveal is-visible">
                    <div class="rating"><?= str_repeat('★', (int) $testimonial['rating']); ?></div>
                    <p><?= e($testimonial['text']); ?></p>
                    <div style="display:flex;align-items:center;gap:0.8rem;margin-top:1rem;">
                        <div class="avatar"><?= e(mb_substr($testimonial['name'], 0, 1)); ?></div>
                        <div>
                            <strong><?= e($testimonial['name']); ?></strong>
                            <div class="meta"><?= e($testimonial['role']); ?></div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
