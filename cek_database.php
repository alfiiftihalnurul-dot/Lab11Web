
<?php

require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();

    echo "<h2>Koneksi database berhasil.</h2>";

    $db->close();

} catch (RuntimeException $e) {
    echo $e->getMessage();
}

?>
