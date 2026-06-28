<?php
require_once __DIR__ . '/../config/init.php';
require_admin();

if (is_post() && isset($_POST['delete_id'])) {
    $deleteId = (int) $_POST['delete_id'];

    $statement = db()->prepare('SELECT gambar FROM produk WHERE id = ? LIMIT 1');
    $statement->bind_param('i', $deleteId);
    $statement->execute();
    $product = $statement->get_result()->fetch_assoc();

    if ($product) {
        $deleteStatement = db()->prepare('DELETE FROM produk WHERE id = ?');
        $deleteStatement->bind_param('i', $deleteId);
        $deleteStatement->execute();

        if (!empty($product['gambar']) && file_exists(__DIR__ . '/../uploads/' . $product['gambar'])) {
            @unlink(__DIR__ . '/../uploads/' . $product['gambar']);
        }

        flash('success', 'Produk berhasil dihapus.', 'success');
    } else {
        flash('danger', 'Produk tidak ditemukan.', 'danger');
    }

    redirect('admin/products.php');
}

$pageTitle = 'CRUD Produk | Salwa Official Store';
$search = trim((string) ($_GET['q'] ?? ''));
$products = fetch_products($search);

require_once __DIR__ . '/includes/header.php';
?>
<div class="admin-topbar">
    <div>
        <span class="badge">CRUD Produk</span>
        <h1>Kelola katalog produk</h1>
        <div class="meta">Tambah, edit, hapus, dan cari data produk agar katalog tetap kuat dan teratur</div>
    </div>
    <a href="<?= asset_url('admin/product-form.php'); ?>" class="button button-primary">Tambah Produk</a>
</div>

<div class="admin-panel reveal is-visible" style="margin-bottom:1rem;">
    <form method="get" style="display:flex;gap:0.75rem;flex-wrap:wrap;align-items:center;">
        <input class="form-control" type="search" name="q" placeholder="Cari produk..." value="<?= e($search); ?>" style="flex:1;min-width:220px;">
        <button class="button button-primary" type="submit">Search</button>
        <?php if ($search !== ''): ?>
            <a class="button button-secondary" href="<?= asset_url('admin/products.php'); ?>">Reset</a>
        <?php endif; ?>
    </form>
</div>

<div class="admin-table reveal is-visible">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($products === []): ?>
                    <tr>
                        <td colspan="6">Tidak ada produk yang ditemukan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <img src="<?= e(product_image_url_from_product($product)); ?>" alt="<?= e($product['nama_produk']); ?>" style="width:72px;height:54px;object-fit:cover;border-radius:14px;">
                            </td>
                            <td><?= e($product['nama_produk']); ?></td>
                            <td><?= e($product['kategori']); ?></td>
                            <td>Rp <?= number_format((float) $product['harga'], 0, ',', '.'); ?></td>
                            <td><?= e(date('d M Y, H:i', strtotime($product['created_at']))); ?></td>
                            <td>
                                <div class="actions">
                                    <a class="button button-secondary button-sm" href="<?= asset_url('admin/product-form.php?id=' . (int) $product['id']); ?>">Edit</a>
                                    <form method="post" data-delete-form>
                                        <input type="hidden" name="delete_id" value="<?= (int) $product['id']; ?>">
                                        <button class="button button-sm" type="submit" style="background:rgba(239,68,68,0.16);color:#fecaca;border:1px solid rgba(239,68,68,0.24);">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
