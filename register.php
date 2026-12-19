
<?php
require_once 'config.php';
$db = new Database();

$pesan = '';

if (isset($_POST['daftar'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $nama = trim($_POST['nama']);
    $no_hp = trim($_POST['no_hp']);
    $alamat = trim($_POST['alamat']);

    if ($username == '' || $password == '' || $nama == '' || $no_hp == '') {
        $pesan = 'Semua data wajib diisi!';
    } else {
        $cek = $db->get('users', ['username' => $username]);

        if ($cek) {
            $pesan = 'Username sudah digunakan!';
        } else {
            $dataUser = [
                'username' => $username,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role' => 'user'
            ];

            if ($db->insert('users', $dataUser)) {
                $user = $db->get('users', ['username' => $username]);

                $dataPelanggan = [
                    'id_user' => $user['id_user'],
                    'nama' => $nama,
                    'no_hp' => $no_hp,
                    'alamat' => $alamat
                ];

                if ($db->insert('pelanggan', $dataPelanggan)) {
                    header('Location: login.php');
                    exit;
                } else {
                    $pesan = 'Gagal menyimpan data pelanggan!';
                }
            } else {
                $pesan = 'Gagal membuat akun!';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun | Studio Musik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header text-center">
                    <h4>Registrasi Pelanggan</h4>
                </div>

                <div class="card-body">

                    <?php if ($pesan != ''): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($pesan); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Nomor HP</label>
                            <input type="text" name="no_hp" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control"></textarea>
                        </div>

                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" name="daftar" class="btn btn-primary w-100">
                            Daftar
                        </button>
                    </form>

                    <p class="text-center mt-3">
                        Sudah punya akun?
                        <a href="login.php">Login di sini</a>
                    </p>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
