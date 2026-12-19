<?php
include 'config.php';

$db = new Database();

$hasil = $db->insert('users', [
    'username' => 'admin',
    'password' => password_hash('admin123', PASSWORD_DEFAULT),
    'role' => 'admin'
]);

if ($hasil) {
    echo "Admin berhasil dibuat!";
} else {
    echo "Gagal membuat admin!";
}
?>