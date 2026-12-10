
<?php

class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

// Membuat tiga object mahasiswa
$mahasiswa1 = new Mahasiswa("23001", "Andi", "Informatika");
$mahasiswa2 = new Mahasiswa("23002", "Budi", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("23003", "Citra", "Manajemen");

// Menampilkan data mahasiswa pertama
echo "<h3>Mahasiswa 1</h3>";
$mahasiswa1->tampilkanData();

// Menampilkan data mahasiswa kedua
echo "<h3>Mahasiswa 2</h3>";
$mahasiswa2->tampilkanData();

// Menampilkan data mahasiswa ketiga
echo "<h3>Mahasiswa 3</h3>";
$mahasiswa3->tampilkanData();

// Mengubah program studi mahasiswa pertama
$mahasiswa1->ubahProgramStudi("Teknik Informatika");

echo "<h3>Mahasiswa 1 Setelah Perubahan</h3>";
$mahasiswa1->tampilkanData();

?>
