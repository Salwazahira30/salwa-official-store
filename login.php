<?php
require_once __DIR__ . '/config/init.php';

if (is_admin_logged_in()) {
    redirect('admin/dashboard.php');
}

$pageTitle = 'Login Admin | Salwa Official Store';

if (is_post()) {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = trim((string) ($_POST['password'] ?? ''));

    if ($username === '' || $password === '') {
        flash('auth', 'Username dan password wajib diisi.', 'warning');
        redirect('login.php');
    }

    $hashedPassword = hash('sha256', $password);
    $statement = db()->prepare('SELECT id, username FROM admin WHERE username = ? AND password = ? LIMIT 1');
    $statement->bind_param('ss', $username, $hashedPassword);
    $statement->execute();
    $result = $statement->get_result();
    $admin = $result->fetch_assoc();

    if ($admin) {
        session_regenerate_id(true);
        $_SESSION['admin'] = [
            'id' => (int) $admin['id'],
            'username' => $admin['username'],
        ];

        flash('success', 'Login berhasil. Selamat datang di dashboard.', 'success');
        redirect('admin/dashboard.php');
    }

    flash('auth', 'Login gagal. Periksa username dan password.', 'danger');
    redirect('login.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle); ?></title>
    <link rel="stylesheet" href="<?= asset_url('assets/css/style.css'); ?>">
</head>
<body>
    <div class="auth-shell">
        <div class="auth-card">
            <div class="auth-header">
                <span class="badge">Admin Access</span>
                <h1>Login ke Dashboard</h1>
                <p class="muted">Gunakan akun admin untuk mengelola produk dan melihat statistik toko.</p>
            </div>

            <?php foreach (['success', 'warning', 'danger', 'auth'] as $flashKey): ?>
                <?php if ($flash = flash($flashKey)): ?>
                    <div class="alert alert-<?= e($flash['type'] ?? 'warning'); ?>"><?= e($flash['message'] ?? ''); ?></div>
                <?php endif; ?>
            <?php endforeach; ?>

            <form method="post" class="glass-card" style="padding:1.25rem;">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input class="form-control" type="text" id="username" name="username" placeholder="admin">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input class="form-control" type="password" id="password" name="password" placeholder="admin123">
                </div>
                <button class="button button-primary" type="submit" style="width:100%;">Login</button>
            </form>

            <div class="admin-note" style="margin-top:1rem;">
                Akun demo: <strong>admin</strong> / <strong>admin123</strong>
            </div>
            <div style="margin-top:1rem;text-align:center;">
                <a href="<?= asset_url('index.php'); ?>">Kembali ke website</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= asset_url('assets/js/main.js'); ?>"></script>
</body>
</html>
