
<?php
$data = $db->show('ruangan');
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Data Ruangan</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Ruangan</h3>
                    <a href="./?page=tambahruangan"
                       class="btn btn-primary float-end">
                        Tambah Ruangan
                    </a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Ruangan</th>
                                <th>Kapasitas</th>
                                <th>Harga Per Jam</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($data as $row) { ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nama_ruangan']); ?></td>
                                <td><?= htmlspecialchars($row['kapasitas']); ?></td>
                                <td>Rp <?= number_format($row['harga_per_jam'], 0, ',', '.'); ?></td>
                                <td><?= htmlspecialchars($row['status']); ?></td>
                                <td>
                                    <a href="./?page=editruangan&id=<?= $row['id_ruangan']; ?>"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    <a href="./?page=hapusruangan&id=<?= $row['id_ruangan']; ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin ingin menghapus ruangan ini?')">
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
