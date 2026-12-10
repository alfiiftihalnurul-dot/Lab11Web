<nav class="sidebar">
    <h3>Menu Navigasi</h3>
    <ul>
        <li><a href="/lab10lanjutan/barang/list">Daftar Barang</a></li>
        <?php if (Auth::check()): ?>
            <li><a href="/lab10lanjutan/barang/add">Tambah Barang</a></li>
            <li><a href="/lab10lanjutan/dashboard/index">Dashboard</a></li>
            <li><a href="/lab10lanjutan/auth/logout">Logout</a></li>
        <?php else: ?>
            <li><a href="/lab10lanjutan/auth/login">Login</a></li>
            <li><a href="/lab10lanjutan/auth/register">Registrasi</a></li>
        <?php endif; ?>
    </ul>
</nav>
