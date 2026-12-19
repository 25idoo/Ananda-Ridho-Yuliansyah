
<?php
session_start();
require_once 'config.php';

$db = new Database();

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $data = $db->get('users', [
        'username' => $username
    ]);

    if ($data && password_verify($password, $data['password'])) {
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        if ($data['role'] === 'admin') {
            header("Location: admin/index.php");
        } else {
            header("Location: user/index.php");
        }
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Studio Musik Master</title>

    <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="assets/plugins/bootstrap/css/bootstrap.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            background:
                linear-gradient(rgba(8, 12, 25, 0.82), rgba(8, 12, 25, 0.90)),
                url('assets/img/fotostudiomusik.jpg') center/cover no-repeat fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-container {
            width: 100%;
            max-width: 950px;
            min-height: 530px;
            display: flex;
            overflow: hidden;
            border-radius: 22px;
            background: #151b2b;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
        }

        .login-info {
            flex: 1;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            background: linear-gradient(145deg, rgba(18, 28, 55, 0.95), rgba(65, 45, 105, 0.9));
        }

        .login-info .music-icon {
            font-size: 55px;
            color: #51e2f5;
            margin-bottom: 25px;
        }

        .login-info h1 {
            font-size: 36px;
            font-weight: 800;
            line-height: 1.2;
        }

        .login-info h1 span {
            color: #51e2f5;
        }

        .login-info p {
            color: #c5c9d8;
            font-size: 15px;
            line-height: 1.8;
            margin-top: 18px;
        }

        .login-form {
            flex: 0.85;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
        }

        .login-form h2 {
            font-weight: 700;
            font-size: 29px;
            margin-bottom: 8px;
        }

        .login-subtitle {
            color: #aeb6ca;
            margin-bottom: 30px;
        }

        .form-group label {
            color: #e4e8f2;
            font-size: 14px;
            font-weight: 600;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .form-control {
            height: 48px;
            background: #222b40;
            border: 1px solid #39445e;
            color: white;
            border-radius: 8px 0 0 8px;
        }

        .form-control:focus {
            background: #222b40;
            color: white;
            border-color: #51e2f5;
            box-shadow: 0 0 0 0.15rem rgba(81, 226, 245, 0.15);
        }

        .form-control::placeholder {
            color: #929bb0;
        }

        .input-group-text {
            background: #222b40;
            color: #51e2f5;
            border: 1px solid #39445e;
            border-radius: 0 8px 8px 0;
        }

        .btn-login {
            height: 48px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(90deg, #3678e8, #8052d6);
            color: white;
            font-weight: 700;
            font-size: 16px;
            transition: 0.3s;
        }

        .btn-login:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(70, 110, 220, 0.3);
        }

        .register-text {
            color: #aeb6ca;
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
        }

        .register-text a {
            color: #51e2f5;
            font-weight: 600;
            text-decoration: none;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        .alert {
            border-radius: 8px;
        }

        @media (max-width: 768px) {
            .login-container {
                max-width: 430px;
                flex-direction: column;
            }

            .login-info {
                padding: 35px 30px;
                text-align: center;
            }

            .login-info .music-icon {
                font-size: 38px;
                margin-bottom: 12px;
            }

            .login-info h1 {
                font-size: 27px;
            }

            .login-info p {
                font-size: 13px;
                margin-bottom: 0;
            }

            .login-form {
                padding: 35px 30px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="login-info">
        <div class="music-icon">
            <i class="fas fa-music"></i>
        </div>

        <h1>
            STUDIO MUSIK<br>
            <span>MASTER</span>
        </h1>

        <p>
            Musik Adalah Jiwa dan Nafasku.
            Temukan ruang terbaik untuk berkarya,
            berlatih, dan menciptakan musik bersama kami.
        </p>
    </div>

    <div class="login-form">

        <h2>Selamat Datang!</h2>
        <p class="login-subtitle">
            Silakan masuk ke akun Anda.
        </p>

        <?php if (isset($error)) { ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="form-group">
                <label>Username</label>
                <div class="input-group">
                    <input type="text"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        required>

                    <div class="input-group-append">
                        <div class="input-group-text">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-group">
                    <input type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required>

                    <div class="input-group-append">
                        <div class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" name="login" class="btn btn-login btn-block">
                <i class="fas fa-sign-in-alt mr-2"></i>
                Masuk Sekarang
            </button>

        </form>

        <div class="register-text">
            Belum punya akun?
            <a href="register.php">Daftar sekarang</a>
        </div>

    </div>
</div>

</body>
</html>
