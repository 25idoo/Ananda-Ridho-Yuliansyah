
<?php
$id = $_GET['id'];
$data = $db->get('studio', ['id_studio' => $id]);

if (isset($_POST['simpan'])) {
    $hasil = $db->save('studio', [
        'nama_studio' => $_POST['nama_studio'],
        'deskripsi' => $_POST['deskripsi'],
        'status' => $_POST['status']
    ], [
        'id_studio' => $id
    ]);

    if ($hasil) {
        echo "<script>
            alert('Data studio berhasil diubah!');
            window.location='./?page=studio';
        </script>";
    } else {
        echo "<script>alert('Gagal mengubah data!');</script>";
    }
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Edit Studio</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">

                    <form method="POST">
                        <div class="mb-3">
                            <label>Nama Studio</label>
                            <input type="text" name="nama_studio"
                                class="form-control"
                                value="<?= htmlspecialchars($data['nama_studio']); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi"
                                class="form-control"><?= htmlspecialchars($data['deskripsi'] ?? ''); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="aktif" <?= $data['status'] == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="nonaktif" <?= $data['status'] == 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                            </select>
                        </div>

                        <button type="submit" name="simpan"
                            class="btn btn-primary">Simpan Perubahan</button>

                        <a href="./?page=studio"
                            class="btn btn-secondary">Kembali</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</main>
