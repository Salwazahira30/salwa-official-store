<?php
require_once __DIR__ . '/config/init.php';

$pageTitle = 'About | Salwa Official Store';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="section-title reveal is-visible">
            <span class="badge">About</span>
            <h2>Toko digital yang dibuat agar brand terlihat lebih profesional dan lebih mudah dipilih</h2>
            <p>Website ini dirancang untuk memaksimalkan promosi, memudahkan pengelolaan katalog, dan memberi pengalaman belanja yang terasa rapi sejak awal.</p>
        </div>

        <div class="grid-2">
            <div class="glass-card reveal is-visible" style="padding:1.4rem;">
                <h3>Visi</h3>
                <p class="muted">Menjadikan Salwa Official Store sebagai toko digital yang tampil kuat, mudah diingat, dan nyaman dijelajahi pelanggan.</p>
                <h3>Misi</h3>
                <p class="muted">Menghadirkan website yang responsive, mudah dikelola admin, dan siap tumbuh mengikuti kebutuhan bisnis yang lebih besar.</p>
            </div>
            <div class="glass-card reveal is-visible" style="padding:1.4rem;">
                <h3>Fitur Utama</h3>
                <div class="grid-2" style="margin-top:1rem;">
                    <div class="feature-card" style="padding:1rem;">
                        <strong>Frontend modern</strong>
                        <p class="muted">Halaman depan yang fokus menonjolkan produk, kepercayaan, dan identitas toko.</p>
                    </div>
                    <div class="feature-card" style="padding:1rem;">
                        <strong>Admin panel</strong>
                        <p class="muted">Panel pengelolaan produk yang cepat, ringkas, dan aman untuk operasional harian.</p>
                    </div>
                    <div class="feature-card" style="padding:1rem;">
                        <strong>Keamanan dasar</strong>
                        <p class="muted">Session login dan prepared statement MySQLi untuk kontrol data yang lebih aman.</p>
                    </div>
                    <div class="feature-card" style="padding:1rem;">
                        <strong>UX smooth</strong>
                        <p class="muted">Glassmorphism, blur navbar, hover animation, dan scroll reveal yang memberi kesan premium.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="grid-3">
            <div class="feature-card reveal">
                <h3>Modern</h3>
                <p>Palet dark mode biru-ungu dengan aksen cyan membantu brand terlihat elegan dan mudah dikenali.</p>
            </div>
            <div class="feature-card reveal">
                <h3>Responsive</h3>
                <p>Struktur grid, menu mobile, dan komponen admin disusun agar nyaman di desktop, tablet, dan smartphone.</p>
            </div>
            <div class="feature-card reveal">
                <h3>Mudah dikembangkan</h3>
                <p>Struktur file sederhana sehingga mudah ditambah fitur checkout, kategori, atau order history di tahap berikutnya.</p>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
