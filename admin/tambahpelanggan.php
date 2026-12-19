
<?php
if (isset($_POST['simpan'])) {
    $username = $_POST['username'];

    $cek = $db->get('users', [
        'username' => $username
    ]);

    if ($cek) {
        echo "<script>alert('Username sudah digunakan!');</script>";
    } else {
        $hasil = $db->insert('users', [
            'username' => $username,
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'role' => 'user'
        ]);

        if ($hasil) {
            $user = $db->get('users', [
                'username' => $username
            ]);

            $hasilPelanggan = $db->insert('pelanggan', [
                'id_user' => $user['id_user'],
                'nama' => $_POST['nama'],
                'no_hp' => $_POST['no_hp'],
                'alamat' => $_POST['alamat']
            ]);

            if ($hasilPelanggan) {
                echo "<script>
                    alert('Pelanggan berhasil ditambahkan!');
                    window.location='./?page=pelanggan';
                </script>";
            } else {
                echo "<script>alert('Gagal menambahkan data pelanggan!');</script>";
            }
        }
    }
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Tambah Pelanggan</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <form method="POST">

                        <div class="mb-3">
                            <label>Nama Pelanggan</label>
                            <input type="text" name="nama"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Nomor HP</label>
                            <input type="text" name="no_hp"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat"
                                class="form-control"></textarea>
                        </div>

                        <button type="submit" name="simpan"
                            class="btn btn-primary">Simpan</button>

                        <a href="./?page=pelanggan"
                            class="btn btn-secondary">Kembali</a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
