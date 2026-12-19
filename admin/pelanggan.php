
<?php
$data = $db->show('pelanggan');
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Data Pelanggan</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Pelanggan</h3>
                    <a href="./?page=tambahpelanggan"
                       class="btn btn-primary float-end">
                        Tambah Pelanggan
                    </a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pelanggan</th>
                                <th>Username</th>
                                <th>No HP</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($data as $row) {
                                $user = $db->get('users', [
                                    'id_user' => $row['id_user']
                                ]);
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nama']); ?></td>
                                <td><?= htmlspecialchars($user['username'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($row['no_hp']); ?></td>
                                <td><?= htmlspecialchars($row['alamat'] ?? ''); ?></td>
                                <td>
                                    <a href="./?page=editpelanggan&id=<?= $row['id_pelanggan']; ?>"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    <a href="./?page=hapuspelanggan&id=<?= $row['id_pelanggan']; ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin ingin menghapus pelanggan ini?')">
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
