<?php
require_once __DIR__ . '/../config/init.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$product = $id > 0 ? fetch_product($id) : null;
$isEdit = $product !== null;
$pageTitle = $isEdit ? 'Edit Produk | Salwa Official Store' : 'Tambah Produk | Salwa Official Store';

if ($id > 0 && !$product) {
    flash('danger', 'Produk tidak ditemukan.', 'danger');
    redirect('admin/products.php');
}

$values = [
    'nama_produk' => $product['nama_produk'] ?? '',
    'harga' => $product['harga'] ?? '',
    'deskripsi' => $product['deskripsi'] ?? '',
    'kategori' => $product['kategori'] ?? '',
];

if (is_post()) {
    $values = [
        'nama_produk' => trim((string) ($_POST['nama_produk'] ?? '')),
        'harga' => trim((string) ($_POST['harga'] ?? '')),
        'deskripsi' => trim((string) ($_POST['deskripsi'] ?? '')),
        'kategori' => trim((string) ($_POST['kategori'] ?? '')),
    ];

    if ($values['nama_produk'] === '' || $values['harga'] === '' || $values['deskripsi'] === '' || $values['kategori'] === '') {
        flash('danger', 'Semua field wajib diisi.', 'danger');
    } elseif (!is_numeric($values['harga']) || (float) $values['harga'] < 0) {
        flash('danger', 'Harga harus berupa angka yang valid.', 'danger');
    } else {
        try {
            $imageName = $product['gambar'] ?? null;

            if (!empty($_FILES['gambar']['name'] ?? '')) {
                $imageName = upload_product_image($_FILES['gambar'] ?? [], $product['gambar'] ?? null);
            } elseif (!$isEdit) {
                $imageName = upload_product_image($_FILES['gambar'] ?? [], null);
            }

            if ($isEdit) {
                $statement = db()->prepare('UPDATE produk SET nama_produk = ?, harga = ?, deskripsi = ?, kategori = ?, gambar = ? WHERE id = ?');
                $price = (int) $values['harga'];
                $statement->bind_param('sisssi', $values['nama_produk'], $price, $values['deskripsi'], $values['kategori'], $imageName, $id);
                $statement->execute();
                flash('success', 'Produk berhasil diperbarui.', 'success');
            } else {
                $statement = db()->prepare('INSERT INTO produk (nama_produk, harga, deskripsi, kategori, gambar) VALUES (?, ?, ?, ?, ?)');
                $price = (int) $values['harga'];
                $statement->bind_param('sisss', $values['nama_produk'], $price, $values['deskripsi'], $values['kategori'], $imageName);
                $statement->execute();
                flash('success', 'Produk berhasil ditambahkan.', 'success');
            }

            redirect('admin/products.php');
        } catch (Throwable $exception) {
            flash('danger', $exception->getMessage(), 'danger');
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<div class="admin-topbar">
    <div>
        <span class="badge"><?= $isEdit ? 'Edit Produk' : 'Tambah Produk'; ?></span>
        <h1><?= $isEdit ? 'Perbarui data produk' : 'Tambahkan produk baru'; ?></h1>
        <div class="meta">Gunakan form ini untuk menjaga katalog terlihat lengkap, informatif, dan menarik</div>
    </div>
    <a href="<?= asset_url('admin/products.php'); ?>" class="button button-secondary">Kembali</a>
</div>

<div class="grid-2">
    <div class="form-card reveal is-visible">
        <?php if ($flash = flash('danger')): ?>
            <div class="alert alert-<?= e($flash['type'] ?? 'danger'); ?>"><?= e($flash['message'] ?? ''); ?></div>
        <?php endif; ?>

        <p class="muted">Isi detail produk dengan deskripsi yang jelas agar calon pembeli lebih cepat memahami keunggulan dan nilai jualnya.</p>

        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nama_produk">Nama Produk</label>
                <input class="form-control" type="text" id="nama_produk" name="nama_produk" value="<?= e($values['nama_produk']); ?>" placeholder="Nama produk">
            </div>
            <div class="form-group">
                <label for="harga">Harga</label>
                <input class="form-control" type="number" id="harga" name="harga" value="<?= e((string) $values['harga']); ?>" placeholder="0">
            </div>
            <div class="form-group">
                <label for="kategori">Kategori</label>
                <input class="form-control" type="text" id="kategori" name="kategori" value="<?= e($values['kategori']); ?>" placeholder="Kategori produk">
            </div>
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" placeholder="Deskripsi produk"><?= e($values['deskripsi']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="gambar">Gambar Produk <?= $isEdit ? '(opsional jika tidak diganti)' : ''; ?></label>
                <input class="form-control" type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/webp">
            </div>
            <button class="button button-primary" type="submit"><?= $isEdit ? 'Update Produk' : 'Simpan Produk'; ?></button>
        </form>
    </div>

    <div class="glass-card reveal is-visible" style="padding:1.4rem;">
        <h3>Preview</h3>
        <p class="muted">Preview ini membantu memastikan visual produk tetap menarik sebelum tampil di katalog utama.</p>
        <div class="hero-product" style="min-height:360px;">
            <img src="<?= e(product_image_url_from_product($product ?? [])); ?>" alt="Preview produk">
        </div>
        <div class="admin-note" style="margin-top:1rem;">
            Format yang didukung: JPG, JPEG, PNG, WEBP. Maksimal 2MB. Gambar yang rapi akan membuat produk lebih mudah dilirik.
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
