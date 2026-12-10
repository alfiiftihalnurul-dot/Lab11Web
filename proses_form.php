
<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $tanggal = $_POST["tanggal_lahir"] ?? "";
    $jenisKelamin = $_POST["jenis_kelamin"] ?? "";
    $agama = $_POST["agama"] ?? "";
    $hobi = $_POST["hobi"] ?? [];
    $alamat = trim($_POST["alamat"] ?? "");

    function aman($data) {
        return htmlspecialchars(
            (string)$data,
            ENT_QUOTES,
            "UTF-8"
        );
    }

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Nama wajib diisi dan email harus valid.");
    }

    echo "<h2>Data Mahasiswa Berhasil Diterima</h2>";

    echo "Nama: " . aman($nama) . "<br>";
    echo "Email: " . aman($email) . "<br>";
    echo "Tanggal Lahir: " . aman($tanggal) . "<br>";
    echo "Jenis Kelamin: " . aman($jenisKelamin) . "<br>";
    echo "Agama: " . aman($agama) . "<br>";

    echo "Hobi: ";

    if (is_array($hobi)) {
        echo aman(implode(", ", $hobi));
    }

    echo "<br>";
    echo "Alamat: " . aman($alamat);

} else {
    echo "Tidak ada data yang dikirim.";
}

?>
