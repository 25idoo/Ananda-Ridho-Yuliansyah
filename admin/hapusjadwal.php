
<?php
$id = $_GET['id'];

$hasil = $db->del('jadwal_operasional', [
    'id_jadwal' => $id
]);

if ($hasil) {
    echo "<script>
        alert('Jadwal berhasil dihapus!');
        window.location='./?page=jadwal';
    </script>";
} else {
    echo "<script>
        alert('Gagal menghapus jadwal!');
        window.location='./?page=jadwal';
    </script>";
}
?>
