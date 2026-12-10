
<?php
require_once __DIR__ . '/koneksi.php';

$barang = $db->getAllBarang();
?>

<section class="content">

    <h2>Data Barang</h2>

    <p>Daftar barang yang tersimpan dalam database.</p>

    <p>
        <a href="/lab10lanjutan/barang/add">
            + Tambah Barang
        </a>
    </p>

    <table border="1" cellpadding="10"
           cellspacing="0" width="100%">

        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php if (!empty($barang)): ?>

            <?php $no = 1; ?>

            <?php foreach ($barang as $row): ?>

                <tr>
                    <td><?= $no++; ?></td>

                    <td>
                        <?php if (!empty($row['gambar'])): ?>
                            <img
                                src="/lab10lanjutan/gambar/<?= htmlspecialchars($row['gambar']); ?>"
                                width="60"
                                alt="Gambar barang"
                            >
                        <?php else: ?>
                            Tidak ada gambar
                        <?php endif; ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['nama']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['kategori']); ?>
                    </td>

                    <td>
                        Rp <?= number_format($row['harga_beli'], 0, ',', '.'); ?>
                    </td>

                    <td>
                        Rp <?= number_format($row['harga_jual'], 0, ',', '.'); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars((string)$row['stok']); ?>
                    </td>

                    <td>
                        <a href="/lab10lanjutan/barang/edit?id=<?= (int)$row['id_barang']; ?>">
                            Ubah
                        </a>
                        |
                        <a href="/lab10lanjutan/barang/delete?id=<?= (int)$row['id_barang']; ?>"
                           onclick="return confirm('Yakin ingin menghapus barang ini?')">
                            Hapus
                        </a>
                    </td>
                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="8">Belum ada data barang.</td>
            </tr>

        <?php endif; ?>

        </tbody>
    </table>

</section>
