<?php

require_once __DIR__ . "/koneksi.php";

try {
    $barang = $db->getAllBarang();

    echo "Koneksi database barang berhasil!<br>";
    echo "Jumlah data barang: " . count($barang);
} catch (Throwable $e) {
    echo "Terjadi kesalahan: " . htmlspecialchars($e->getMessage());
}