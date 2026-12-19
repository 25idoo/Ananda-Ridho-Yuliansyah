
<?php
if (isset($_POST['simpan'])) {
    $hasil = $db->insert('studio', [
        'nama_studio' => $_POST['nama_studio'],
        'deskripsi' => $_POST['deskripsi'],
        'status' => $_POST['status']
    ]);

    if ($hasil) {
        echo "<script>
            alert('Data studio berhasil ditambahkan!');
            window.location='./?page=studio';
        </script>";
    } else {
        echo "<script>alert('Gagal menambahkan data!');</script>";
    }
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Tambah Studio</h3>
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
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi"
                                class="form-control"></textarea>
                        </div>

                        <div class="mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>

                        <button type="submit" name="simpan"
                            class="btn btn-primary">Simpan</button>

                        <a href="./?page=studio"
                            class="btn btn-secondary">Kembali</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</main>
