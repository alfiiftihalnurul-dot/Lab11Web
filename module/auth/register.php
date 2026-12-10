<?php
$pesan = '';
$jenisPesan = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = 'Nama dan email yang valid wajib diisi.';
        $jenisPesan = 'error';
    } elseif (strlen($password) < 8) {
        $pesan = 'Password minimal 8 karakter.';
        $jenisPesan = 'error';
    } elseif ($password !== $konfirmasi) {
        $pesan = 'Konfirmasi password tidak sama.';
        $jenisPesan = 'error';
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = 'Email sudah terdaftar.';
                $jenisPesan = 'error';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($db->registerUser($nama, $email, $hash)) {
                    $pesan = 'Registrasi berhasil. Silakan login.';
                    $jenisPesan = 'success';
                } else {
                    $pesan = 'Registrasi gagal. Silakan coba kembali.';
                    $jenisPesan = 'error';
                }
            }
            $db->close();
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = 'Terjadi kesalahan pada proses registrasi. Periksa skema tabel users.';
            $jenisPesan = 'error';
        }
    }
}
?>
<section class="auth-card">
    <h2>Registrasi Pengguna</h2>
    <?php if ($pesan !== ''): ?><p class="notice <?= htmlspecialchars($jenisPesan) ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    <form method="post" action="/lab10lanjutan/auth/register" class="form-grid">
        <label for="nama">Nama</label>
        <input id="nama" type="text" name="nama" value="<?= htmlspecialchars($_POST['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
        <label for="password">Password</label>
        <input id="password" type="password" name="password" minlength="8" required>
        <label for="konfirmasi">Konfirmasi Password</label>
        <input id="konfirmasi" type="password" name="konfirmasi" minlength="8" required>
        <button type="submit">Daftar</button>
    </form>
    <p>Sudah punya akun? <a href="/lab10lanjutan/auth/login">Login</a></p>
</section>
