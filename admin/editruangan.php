
<?php
$id = $_GET['id'];
$data = $db->get('ruangan', ['id_ruangan' => $id]);
$studio = $db->show('studio');

if (isset($_POST['simpan'])) {
    $hasil = $db->save('ruangan', [
        'id_studio' => $_POST['id_studio'],
        'nama_ruangan' => $_POST['nama_ruangan'],
        'kapasitas' => $_POST['kapasitas'],
        'harga_per_jam' => $_POST['harga_per_jam'],
        'status' => $_POST['status']
    ], [
        'id_ruangan' => $id
    ]);

    if ($hasil) {
        echo "<script>
            alert('Data ruangan berhasil diubah!');
            window.location='./?page=ruangan';
        </script>";
    } else {
        echo "<script>alert('Gagal mengubah data ruangan!');</script>";
    }
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Edit Ruangan</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <form method="POST">

                        <div class="mb-3">
                            <label>Studio</label>
                            <select name="id_studio" class="form-control" required>
                                <?php foreach ($studio as $s) { ?>
                                    <option value="<?= $s['id_studio']; ?>"
                                        <?= $data['id_studio'] == $s['id_studio'] ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($s['nama_studio']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Nama Ruangan</label>
                            <input type="text" name="nama_ruangan"
                                class="form-control"
                                value="<?= htmlspecialchars($data['nama_ruangan']); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Kapasitas</label>
                            <input type="number" name="kapasitas"
                                class="form-control" min="1"
                                value="<?= htmlspecialchars($data['kapasitas']); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Harga Per Jam</label>
                            <input type="number" name="harga_per_jam"
                                class="form-control" min="0"
                                value="<?= htmlspecialchars($data['harga_per_jam']); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="tersedia" <?= $data['status'] == 'tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                                <option value="tidak tersedia" <?= $data['status'] == 'tidak tersedia' ? 'selected' : ''; ?>>Tidak Tersedia</option>
                            </select>
                        </div>

                        <button type="submit" name="simpan"
                            class="btn btn-primary">Simpan Perubahan</button>

                        <a href="./?page=ruangan"
                            class="btn btn-secondary">Kembali</a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
