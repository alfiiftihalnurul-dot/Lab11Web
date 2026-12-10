
<?php
require_once __DIR__ . '/koneksi.php';

// Mengambil ID barang dari URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    echo "<section class='content'>";
    echo "<h2>ID barang tidak valid.</h2>";
    echo "<a href='/lab10lanjutan/barang/list'>Kembali</a>";
    echo "</section>";
    return;
}

// Mengambil data barang
$barang = $db->getBarangById($id);

if (!$barang) {
    echo "<section class='content'>";
    echo "<h2>Data barang tidak ditemukan.</h2>";
    echo "<a href='/lab10lanjutan/barang/list'>Kembali</a>";
    echo "</section>";
    return;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($db->deleteBarang($id)) {

        // Hapus gambar jika data berhasil dihapus
        if (!empty($barang['gambar'])) {
            $fileGambar = __DIR__ . '/../../gambar/'
                . basename($barang['gambar']);

            if (is_file($fileGambar)) {
                unlink($fileGambar);
            }
        }

        echo "<section class='content'>";
        echo "<h2>Data barang berhasil dihapus!</h2>";
        echo "<a href='/lab10lanjutan/barang/list'>";
        echo "Kembali ke Data Barang";
        echo "</a>";
        echo "</section>";

        return;

    } else {
        $error = 'Gagal menghapus data barang.';
    }
}
?>

<section class="content">

    <h2>Konfirmasi Hapus Barang</h2>

    <?php if ($error !== ''): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <p>Apakah kamu yakin ingin menghapus barang berikut?</p>

    <p>
        <strong>
            <?= htmlspecialchars($barang['nama']); ?>
        </strong>
    </p>

    <form method="POST">
        <button type="submit"
                onclick="return confirm('Yakin ingin menghapus barang ini?')">
            Ya, Hapus Barang
        </button>
    </form>

    <br>

    <a href="/lab10lanjutan/barang/list">
        Batal
    </a>

</section>
