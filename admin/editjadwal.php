
<?php
$id = $_GET['id'];
$data = $db->get('jadwal_operasional', ['id_jadwal' => $id]);
$studio = $db->show('studio');

if (isset($_POST['simpan'])) {
    $hasil = $db->save('jadwal_operasional', [
        'id_studio' => $_POST['id_studio'],
        'hari' => $_POST['hari'],
        'jam_buka' => $_POST['jam_buka'],
        'jam_tutup' => $_POST['jam_tutup']
    ], [
        'id_jadwal' => $id
    ]);

    if ($hasil) {
        echo "<script>
            alert('Jadwal berhasil diubah!');
            window.location='./?page=jadwal';
        </script>";
    } else {
        echo "<script>alert('Gagal mengubah jadwal!');</script>";
    }
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Edit Jadwal Operasional</h3>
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
                            <label>Hari</label>
                            <select name="hari" class="form-control" required>
                                <?php
                                $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                                foreach ($hari as $h) {
                                ?>
                                    <option value="<?= $h; ?>"
                                        <?= $data['hari'] == $h ? 'selected' : ''; ?>>
                                        <?= $h; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Jam Buka</label>
                            <input type="time" name="jam_buka"
                                class="form-control"
                                value="<?= substr($data['jam_buka'], 0, 5); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Jam Tutup</label>
                            <input type="time" name="jam_tutup"
                                class="form-control"
                                value="<?= substr($data['jam_tutup'], 0, 5); ?>"
                                required>
                        </div>

                        <button type="submit" name="simpan"
                            class="btn btn-primary">Simpan Perubahan</button>

                        <a href="./?page=jadwal"
                            class="btn btn-secondary">Kembali</a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
