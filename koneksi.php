
<?php
include 'config.php';

$db = new Database();

$data = $db->show('pelanggan');

echo "Koneksi database berhasil!";

?>
