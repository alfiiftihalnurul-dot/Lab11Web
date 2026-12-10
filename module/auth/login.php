<?php
$pesan = '';
if (Auth::check()) {
    header('Location: /lab10lanjutan/dashboard/index');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    try {
        $db = new Database();
        $user = $db->findUserByEmail($email);
        $db->close();

        if ($user && !empty($user['password_hash']) && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'nama' => $user['nama'],
                'email' => $user['email'],
                'role' => $user['role'],
            ];
            header('Location: /lab10lanjutan/dashboard/index');
            exit;
        }
        $pesan = 'Email atau password tidak sesuai.';
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = 'Terjadi kesalahan saat login. Periksa konfigurasi database.';
    }
}
?>
<section class="auth-card">
    <h2>Login</h2>
    <?php if ($pesan !== ''): ?><p class="notice error"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    <form method="post" action="/lab10lanjutan/auth/login" class="form-grid">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" required>
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
    <p>Belum punya akun? <a href="/lab10lanjutan/auth/register">Registrasi</a></p>
</section>
