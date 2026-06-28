<?php
require_once __DIR__ . '/config/init.php';

$pageTitle = 'Contact | Salwa Official Store';

if (is_post()) {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));

    if ($name === '' || $email === '' || $message === '') {
        flash('danger', 'Nama, email, dan pesan wajib diisi.', 'danger');
        redirect('contact.php');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('danger', 'Format email tidak valid.', 'danger');
        redirect('contact.php');
    }

    flash('success', 'Pesan berhasil dikirim. Kami akan segera menghubungi Anda.', 'success');
    redirect('contact.php');
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="section-title reveal is-visible">
            <span class="badge">Contact</span>
            <h2>Hubungi kami untuk tanya produk, stok, atau kerja sama penjualan</h2>
            <p>Gunakan form di bawah, cek sosial media resmi, atau lihat lokasi melalui peta Google Maps untuk terhubung lebih cepat dengan toko.</p>
        </div>

        <div class="contact-layout">
            <div class="form-card reveal is-visible">
                <h3>Form Kontak</h3>
                <p class="muted">Sampaikan kebutuhan Anda agar tim toko bisa merespons lebih cepat dan lebih tepat.</p>
                <form method="post">
                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input class="form-control" type="text" id="name" name="name" placeholder="Nama Anda">
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input class="form-control" type="email" id="email" name="email" placeholder="email@domain.com">
                        </div>
                        <div class="form-group">
                            <label for="phone">No. WhatsApp</label>
                            <input class="form-control" type="text" id="phone" name="phone" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="message">Pesan</label>
                        <textarea id="message" name="message" placeholder="Tulis pesan Anda..."></textarea>
                    </div>
                    <button class="button button-primary" type="submit">Kirim Pesan</button>
                </form>
            </div>

            <div class="grid-2">
                <div class="contact-card reveal is-visible">
                    <h3>Sosial Media</h3>
                    <p>Ikuti kanal resmi untuk update produk, promo, dan tampilan koleksi terbaru.</p>
                    <p><strong>Instagram:</strong> @salwaofficialstore</p>
                    <p><strong>TikTok:</strong> @salwaofficialstore</p>
                    <p><strong>WhatsApp:</strong> +62 812-3456-7890</p>
                </div>
                <div class="contact-card reveal is-visible">
                    <h3>Lokasi</h3>
                    <p>Peta berikut bisa diganti sesuai alamat toko Anda agar pelanggan lebih mudah menemukan lokasi.</p>
                    <iframe title="Google Maps" src="https://www.google.com/maps?q=Indonesia&output=embed" width="100%" height="260" style="border:0;border-radius:18px;" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
