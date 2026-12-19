
<?php
$studio = $db->show('studio');

if (isset($_POST['simpan'])) {
    $hasil = $db->insert('ruangan', [
        'id_studio' => $_POST['id_studio'],
        'nama_ruangan' => $_POST['nama_ruangan'],
        'kapasitas' => $_POST['kapasitas'],
        'harga_per_jam' => $_POST['harga_per_jam'],
        'status' => $_POST['status']
    ]);

    if ($hasil) {
        echo "<script>
            alert('Data ruangan berhasil ditambahkan!');
            window.location='./?page=ruangan';
        </script>";
    } else {
        echo "<script>alert('Gagal menambahkan data ruangan!');</script>";
    }
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Tambah Ruangan</h3>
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
                                <option value="">Pilih Studio</option>
                                <?php foreach ($studio as $s) { ?>
                                    <option value="<?= $s['id_studio']; ?>">
                                        <?= htmlspecialchars($s['nama_studio']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Nama Ruangan</label>
                            <input type="text" name="nama_ruangan"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Kapasitas</label>
                            <input type="number" name="kapasitas"
                                class="form-control" min="1" required>
                        </div>

                        <div class="mb-3">
                            <label>Harga Per Jam</label>
                            <input type="number" name="harga_per_jam"
                                class="form-control" min="0" required>
                        </div>

                        <div class="mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="tersedia">Tersedia</option>
                                <option value="tidak tersedia">Tidak Tersedia</option>
                            </select>
                        </div>

                        <button type="submit" name="simpan"
                            class="btn btn-primary">Simpan</button>

                        <a href="./?page=ruangan"
                            class="btn btn-secondary">Kembali</a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
