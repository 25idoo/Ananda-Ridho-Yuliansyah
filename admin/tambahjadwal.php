
<?php
$studio = $db->show('studio');

if (isset($_POST['simpan'])) {
    $hasil = $db->insert('jadwal_operasional', [
        'id_studio' => $_POST['id_studio'],
        'hari' => $_POST['hari'],
        'jam_buka' => $_POST['jam_buka'],
        'jam_tutup' => $_POST['jam_tutup']
    ]);

    if ($hasil) {
        echo "<script>
            alert('Jadwal berhasil ditambahkan!');
            window.location='./?page=jadwal';
        </script>";
    } else {
        echo "<script>alert('Gagal menambahkan jadwal!');</script>";
    }
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Tambah Jadwal Operasional</h3>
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
                            <label>Hari</label>
                            <select name="hari" class="form-control" required>
                                <option value="">Pilih Hari</option>
                                <option>Senin</option>
                                <option>Selasa</option>
                                <option>Rabu</option>
                                <option>Kamis</option>
                                <option>Jumat</option>
                                <option>Sabtu</option>
                                <option>Minggu</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Jam Buka</label>
                            <input type="time" name="jam_buka"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Jam Tutup</label>
                            <input type="time" name="jam_tutup"
                                class="form-control" required>
                        </div>

                        <button type="submit" name="simpan"
                            class="btn btn-primary">Simpan</button>

                        <a href="./?page=jadwal"
                            class="btn btn-secondary">Kembali</a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
