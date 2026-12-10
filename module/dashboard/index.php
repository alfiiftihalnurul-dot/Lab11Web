<?php
$user = Auth::user();
?>
<section class="panel">
    <h2>Dashboard</h2>
    <p>Selamat datang, <strong><?= htmlspecialchars($user['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>.</p>
    <p>Email: <?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
    <p>Role: <span class="role"><?= htmlspecialchars($user['role'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></p>
    <?php if (($user['role'] ?? '') === 'admin'): ?>
        <p><a class="button-link" href="/lab10lanjutan/admin/kelola">Halaman Pengelolaan Admin</a></p>
    <?php endif; ?>
    <p><a class="button-link secondary" href="/lab10lanjutan/auth/logout">Logout</a></p>
</section>
