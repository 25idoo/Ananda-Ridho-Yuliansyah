
<?php
$data = $db->show('jadwal_operasional');
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Jadwal Operasional</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Jadwal Operasional</h3>
                    <a href="./?page=tambahjadwal"
                       class="btn btn-primary float-end">
                        Tambah Jadwal
                    </a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Studio</th>
                                <th>Hari</th>
                                <th>Jam Buka</th>
                                <th>Jam Tutup</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($data as $row) {
                                $studio = $db->get('studio', [
                                    'id_studio' => $row['id_studio']
                                ]);
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($studio['nama_studio'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($row['hari']); ?></td>
                                <td><?= htmlspecialchars($row['jam_buka']); ?></td>
                                <td><?= htmlspecialchars($row['jam_tutup']); ?></td>
                                <td>
                                    <a href="./?page=editjadwal&id=<?= $row['id_jadwal']; ?>"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    <a href="./?page=hapusjadwal&id=<?= $row['id_jadwal']; ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin ingin menghapus jadwal ini?')">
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
