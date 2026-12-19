
<?php
$id = $_GET['id'];

$hasil = $db->del('studio', [
    'id_studio' => $id
]);

if ($hasil) {
    echo "<script>
        alert('Data studio berhasil dihapus!');
        window.location='./?page=studio';
    </script>";
} else {
    echo "<script>
        alert('Gagal menghapus data studio!');
        window.location='./?page=studio';
    </script>";
}
?>
