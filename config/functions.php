<?php

declare(strict_types=1);

function base_url(string $path = ''): string
{
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $root = rtrim(dirname($scriptName), '/');

    if ($root === '.' || $root === '') {
        $root = '';
    }

    if (str_ends_with($root, '/admin')) {
        $root = substr($root, 0, -6);
    }

    $root = rtrim($root, '/');
    $root = $root === '' ? '/' : $root . '/';

    return $root . ltrim($path, '/');
}

function asset_url(string $path = ''): string
{
    return base_url($path);
}

function redirect(string $path): never
{
    header('Location: ' . base_url($path));
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function is_post(): bool
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function flash(string $key, ?string $message = null, string $type = 'success'): mixed
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = [
            'message' => $message,
            'type' => $type,
        ];
        return null;
    }

    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }

    $data = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);

    return $data;
}

function is_admin_logged_in(): bool
{
    return isset($_SESSION['admin']);
}

function require_admin(): void
{
    if (!is_admin_logged_in()) {
        flash('auth', 'Silakan login terlebih dahulu.', 'warning');
        redirect('login.php');
    }
}

function admin_user(): ?array
{
    return $_SESSION['admin'] ?? null;
}

function count_products(): int
{
    $result = db()->query('SELECT COUNT(*) AS total FROM produk');
    return (int) ($result->fetch_assoc()['total'] ?? 0);
}

function count_categories(): int
{
    $result = db()->query('SELECT COUNT(DISTINCT kategori) AS total FROM produk');
    return (int) ($result->fetch_assoc()['total'] ?? 0);
}

function count_testimonials(): int
{
    return 18;
}

function fetch_products(string $search = '', int $limit = 0): array
{
    $sql = 'SELECT id, nama_produk, harga, deskripsi, kategori, gambar, created_at FROM produk';
    $params = [];
    $types = '';

    if ($search !== '') {
        $sql .= ' WHERE nama_produk LIKE ? OR deskripsi LIKE ? OR kategori LIKE ?';
        $keyword = '%' . $search . '%';
        $params = [$keyword, $keyword, $keyword];
        $types = 'sss';
    }

    $sql .= ' ORDER BY created_at DESC, id DESC';

    if ($limit > 0) {
        $sql .= ' LIMIT ' . (int) $limit;
    }

    $statement = db()->prepare($sql);

    if ($params !== []) {
        $statement->bind_param($types, ...$params);
    }

    $statement->execute();
    $result = $statement->get_result();

    return $result->fetch_all(MYSQLI_ASSOC);
}

function fetch_product(int $id): ?array
{
    $statement = db()->prepare('SELECT id, nama_produk, harga, deskripsi, kategori, gambar, created_at FROM produk WHERE id = ? LIMIT 1');
    $statement->bind_param('i', $id);
    $statement->execute();
    $result = $statement->get_result();

    return $result->fetch_assoc() ?: null;
}

function product_image_url(?string $filename): string
{
    if ($filename !== null && $filename !== '') {
        $uploadPath = __DIR__ . '/../uploads/' . $filename;
        if (file_exists($uploadPath)) {
            return asset_url('uploads/' . rawurlencode($filename));
        }

        $imagePath = __DIR__ . '/../assets/images/' . $filename;
        if (file_exists($imagePath)) {
            return asset_url('assets/images/' . rawurlencode($filename));
        }

        $baseName = pathinfo($filename, PATHINFO_FILENAME);
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
            $candidate = $baseName . '.' . $extension;
            if (file_exists(__DIR__ . '/../assets/images/' . $candidate)) {
                return asset_url('assets/images/' . rawurlencode($candidate));
            }
        }
    }

    return asset_url('assets/images/product-placeholder.jpg');
}

function product_image_url_from_product(array $product): string
{
    $filename = trim((string) ($product['gambar'] ?? ''));
    if ($filename !== '' && $filename !== 'product-placeholder.jpg') {
        $resolvedUrl = product_image_url($filename);
        if ($resolvedUrl !== asset_url('assets/images/product-placeholder.jpg')) {
            return $resolvedUrl;
        }
    }

    $name = strtolower(trim((string) ($product['nama_produk'] ?? '')));
    $category = strtolower(trim((string) ($product['kategori'] ?? '')));

    $imageMap = [
        'dress serenity' => 'fashion-dress.jpg',
        'hijab silk premium' => 'hijab-silk.jpg',
        'tas mini aura' => 'mini-bag.jpg',
        'parfum glow mist' => 'perfume.jpg',
        'set outer softline' => 'outer-softline.jpg',
        'gift box premium' => 'gift-box.jpg',
    ];

    if (isset($imageMap[$name])) {
        return asset_url('assets/images/' . rawurlencode($imageMap[$name]));
    }

    $categoryMap = [
        'fashion' => 'fashion-dress.jpg',
        'aksesoris' => 'mini-bag.jpg',
        'beauty' => 'perfume.jpg',
        'packaging' => 'gift-box.jpg',
    ];

    if (isset($categoryMap[$category])) {
        return asset_url('assets/images/' . rawurlencode($categoryMap[$category]));
    }

    return product_image_url($filename !== '' ? $filename : null);
}

function upload_product_image(array $file, ?string $existingFile = null): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        if ($existingFile !== null && $existingFile !== '') {
            return $existingFile;
        }

        throw new RuntimeException('Gambar produk wajib diupload.');
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gambar gagal.');
    }

    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        throw new RuntimeException('Ukuran gambar maksimal 2MB.');
    }

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
    $originalName = (string) ($file['name'] ?? '');
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions, true)) {
        throw new RuntimeException('Format gambar harus JPG, JPEG, PNG, atau WEBP.');
    }

    $mimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
    $detectedMime = mime_content_type($file['tmp_name'] ?? '');

    if ($detectedMime !== false && !in_array($detectedMime, $mimeTypes, true)) {
        throw new RuntimeException('File yang diupload bukan gambar valid.');
    }

    $newName = bin2hex(random_bytes(12)) . '.' . $extension;
    $target = __DIR__ . '/../uploads/' . $newName;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('Gagal menyimpan file upload.');
    }

    if ($existingFile !== null && $existingFile !== '' && file_exists(__DIR__ . '/../uploads/' . $existingFile)) {
        @unlink(__DIR__ . '/../uploads/' . $existingFile);
    }

    return $newName;
}
