<?php

class Database
{
    protected $conn;

    public function __construct($dbName = null)
    {
        require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config['host'],
            $config['username'],
            $config['password'],
            $dbName ?? $config['db_name']
        );

        if ($this->conn->connect_error) {
            throw new RuntimeException('Koneksi database gagal. Periksa config.php dan layanan MySQL.');
        }

        $this->conn->set_charset('utf8mb4');
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function getAllUsers()
    {
        $result = $this->conn->query('SELECT id, nama, email FROM users');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare('INSERT INTO users (nama, email) VALUES (?, ?)');
        $stmt->bind_param('ss', $nama, $email);
        return $stmt->execute();
    }

    public function getAllBarang()
    {
        $result = $this->conn->query('SELECT * FROM data_barang ORDER BY id_barang DESC');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarangById($id)
    {
        $stmt = $this->conn->prepare('SELECT * FROM data_barang WHERE id_barang = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertBarang($kategori, $nama, $gambar, $harga_beli, $harga_jual, $stok)
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('sssddi', $kategori, $nama, $gambar, $harga_beli, $harga_jual, $stok);
        return $stmt->execute();
    }

    public function updateBarang($id, $kategori, $nama, $gambar, $harga_beli, $harga_jual, $stok)
    {
        $stmt = $this->conn->prepare(
            'UPDATE data_barang SET kategori = ?, nama = ?, gambar = ?, harga_beli = ?, harga_jual = ?, stok = ? WHERE id_barang = ?'
        );
        $stmt->bind_param('sssddii', $kategori, $nama, $gambar, $harga_beli, $harga_jual, $stok, $id);
        return $stmt->execute();
    }

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare('DELETE FROM data_barang WHERE id_barang = ?');
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    // Praktikum 11: mencari akun berdasarkan email.
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            'SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1'
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    // Praktikum 11: menyimpan akun baru. Role publik selalu user.
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = 'user';
        $stmt = $this->conn->prepare(
            'INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)'
        );
        $stmt->bind_param('ssss', $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }
}
