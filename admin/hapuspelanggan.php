
<?php
$id = $_GET['id'];

$data = $db->get('pelanggan', [
    'id_pelanggan' => $id
]);

$booking = $db->getWhere('booking', [
    'id_pelanggan' => $id
]);

if (count($booking) > 0) {
    echo "<script>
        alert('Pelanggan tidak bisa dihapus karena memiliki riwayat booking!');
        window.location='./?page=pelanggan';
    </script>";
    exit;
}

if ($data) {
    $hasil = $db->del('pelanggan', [
        'id_pelanggan' => $id
    ]);

    if ($hasil) {
        $db->del('users', [
            'id_user' => $data['id_user']
        ]);

        echo "<script>
            alert('Pelanggan berhasil dihapus!');
            window.location='./?page=pelanggan';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus pelanggan!');
            window.location='./?page=pelanggan';
        </script>";
    }
}
?>
