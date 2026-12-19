
<?php
$id = $_GET['id'];
$data = $db->get('pelanggan', ['id_pelanggan' => $id]);
$user = $db->get('users', ['id_user' => $data['id_user']]);

if (isset($_POST['simpan'])) {
    $hasil = $db->save('pelanggan', [
        'nama' => $_POST['nama'],
        'no_hp' => $_POST['no_hp'],
        'alamat' => $_POST['alamat']
    ], [
        'id_pelanggan' => $id
    ]);

    if ($hasil) {
        echo "<script>
            alert('Data pelanggan berhasil diubah!');
            window.location='./?page=pelanggan';
        </script>";
    } else {
        echo "<script>alert('Gagal mengubah data pelanggan!');</script>";
    }
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Edit Pelanggan</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <form method="POST">

                        <div class="mb-3">
                            <label>Nama Pelanggan</label>
                            <input type="text" name="nama"
                                class="form-control"
                                value="<?= htmlspecialchars($data['nama']); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" class="form-control"
                                value="<?= htmlspecialchars($user['username']); ?>"
                                disabled>
                        </div>

                        <div class="mb-3">
                            <label>Nomor HP</label>
                            <input type="text" name="no_hp"
                                class="form-control"
                                value="<?= htmlspecialchars($data['no_hp']); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat"
                                class="form-control"><?= htmlspecialchars($data['alamat'] ?? ''); ?></textarea>
                        </div>

                        <button type="submit" name="simpan"
                            class="btn btn-primary">Simpan Perubahan</button>

                        <a href="./?page=pelanggan"
                            class="btn btn-secondary">Kembali</a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
