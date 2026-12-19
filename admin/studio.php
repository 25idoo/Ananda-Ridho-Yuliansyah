
<?php
require_once __DIR__ . '/../config.php';
$data = $db->show('studio');
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Data Studio</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Studio</h3>
                    <a href="./?page=tambahstudio"
                       class="btn btn-primary float-end">
                        Tambah Studio
                    </a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Studio</th>
                                <th>Deskripsi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($data as $row) { ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nama_studio']); ?></td>
                                <td><?= htmlspecialchars($row['deskripsi'] ?? ''); ?></td>
                                <td><?= htmlspecialchars($row['status']); ?></td>
                                <td>
                                    <a href="./?page=editstudio&id=<?= $row['id_studio']; ?>"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    <a href="./?page=hapusstudio&id=<?= $row['id_studio']; ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin ingin menghapus studio ini?')">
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
