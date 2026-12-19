
<?php
$data = $db->show('booking');
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Data Booking</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Booking</h3>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Pelanggan</th>
                                <th>Ruangan</th>
                                <th>Tanggal</th>
                                <th>Jam Mulai</th>
                                <th>Jam Selesai</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($data as $row) {
                                $pelanggan = $db->get('pelanggan', [
                                    'id_pelanggan' => $row['id_pelanggan']
                                ]);

                                $ruangan = $db->get('ruangan', [
                                    'id_ruangan' => $row['id_ruangan']
                                ]);
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($pelanggan['nama'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($ruangan['nama_ruangan'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($row['tanggal_booking']); ?></td>
                                <td><?= htmlspecialchars($row['jam_mulai']); ?></td>
                                <td><?= htmlspecialchars($row['jam_selesai']); ?></td>
                                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                <td><?= htmlspecialchars($row['status_booking']); ?></td>
                                <td>
                                    <a href="./?page=editbooking&id=<?= $row['id_booking']; ?>"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    <a href="./?page=hapusbooking&id=<?= $row['id_booking']; ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin ingin menghapus booking ini?')">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
