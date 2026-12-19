
<?php
$id = $_GET['id'];

$hasil = $db->del('ruangan', [
    'id_ruangan' => $id
]);

if ($hasil) {
    echo "<script>
        alert('Data ruangan berhasil dihapus!');
        window.location='./?page=ruangan';
    </script>";
} else {
    echo "<script>
        alert('Gagal menghapus data ruangan!');
        window.location='./?page=ruangan';
    </script>";
}
?>
