
<?php
$pelanggan = $db->show('pelanggan');
$ruangan = $db->show('ruangan');

if (isset($_POST['simpan'])) {
    $mulai = strtotime($_POST['jam_mulai']);
    $selesai = strtotime($_POST['jam_selesai']);

    if ($selesai <= $mulai) {
        echo "<script>alert('Jam selesai harus lebih besar dari jam mulai!');</script>";
    } else {
        $id_ruangan = $_POST['id_ruangan'];
        $dataRuangan = $db->get('ruangan', [
            'id_ruangan' => $id_ruangan
        ]);

        $durasi = ($selesai - $mulai) / 3600;
        $total = $durasi * $dataRuangan['harga_per_jam'];

        $hasil = $db->insert('booking', [
            'id_pelanggan' => $_POST['id_pelanggan'],
            'id_ruangan' => $id_ruangan,
            'tanggal_booking' => $_POST['tanggal_booking'],
            'jam_mulai' => $_POST['jam_mulai'],
            'jam_selesai' => $_POST['jam_selesai'],
            'total_harga' => $total,
            'status_booking' => 'menunggu'
        ]);

        if ($hasil) {
            echo "<script>
                alert('Booking berhasil ditambahkan!');
                window.location='./?page=booking';
            </script>";
        } else {
            echo "<script>alert('Gagal menambahkan booking!');</script>";
        }
    }
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Tambah Booking</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <form method="POST">

                        <div class="mb-3">
                            <label>Pelanggan</label>
                            <select name="id_pelanggan" class="form-control" required>
                                <option value="">Pilih Pelanggan</option>
                                <?php foreach ($pelanggan as $p) { ?>
                                    <option value="<?= $p['id_pelanggan']; ?>">
                                        <?= htmlspecialchars($p['nama']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Ruangan</label>
                            <select name="id_ruangan" class="form-control" required>
                                <option value="">Pilih Ruangan</option>
                                <?php foreach ($ruangan as $r) { ?>
                                    <option value="<?= $r['id_ruangan']; ?>">
                                        <?= htmlspecialchars($r['nama_ruangan']); ?>
                                        (Rp <?= number_format($r['harga_per_jam'], 0, ',', '.'); ?>/jam)
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Tanggal Booking</label>
                            <input type="date" name="tanggal_booking"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Jam Mulai</label>
                            <input type="time" name="jam_mulai"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Jam Selesai</label>
                            <input type="time" name="jam_selesai"
                                class="form-control" required>
                        </div>

                        <button type="submit" name="simpan"
                            class="btn btn-primary">Simpan</button>

                        <a href="./?page=booking"
                            class="btn btn-secondary">Kembali</a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
