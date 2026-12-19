
<?php
session_start();

error_reporting(0);
date_default_timezone_set("Asia/Jakarta");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../config.php';
$db = new Database();
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Studio Musik | Admin</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/adminlte.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- NAVBAR -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">

            <!-- Tombol Sidebar -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link"
                       data-lte-toggle="sidebar"
                       href="#"
                       role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>

            <!-- Menu Profil Admin -->
            <ul class="navbar-nav ms-auto">

                <li class="nav-item dropdown user-menu">

                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">

                        <img
                            src="../assets/img/user2-160x160.jpg"
                            class="user-image rounded-circle shadow"
                            alt="Foto Admin"
                        >

                        <span class="d-none d-xl-inline">
                            <?= htmlspecialchars($_SESSION['username']); ?>
                        </span>

                    </a>

                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">

                        <li class="user-header text-bg-primary">

                            <img
                                src="../assets/img/user2-160x160.jpg"
                                class="rounded-circle shadow"
                                alt="Foto Admin"
                            >

                            <p>
                                <?= htmlspecialchars($_SESSION['username']); ?>
                                <small>Administrator Studio Musik</small>
                            </p>

                        </li>

                        <li class="user-footer">
                            <a href="../logout.php" class="btn btn-outline-danger float-end">
                                Logout
                            </a>
                        </li>

                    </ul>

                </li>

            </ul>

        </div>
    </nav>

    <!-- SIDEBAR -->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="./" class="brand-link">

                <img
                    src="../assets/img/AdminLTELogo.png"
                    alt="Logo Studio Musik"
                    class="brand-image opacity-75 shadow"
                >

                <span class="brand-text fw-light">
                    Studio Musik
                </span>

            </a>
        </div>

        <div class="sidebar-wrapper">

            <nav class="mt-2">

                <ul
                    class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    data-accordion="false"
                    id="navigation"
                >

                    <li class="nav-item">
                        <a href="./" class="nav-link">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="./?page=pelanggan" class="nav-link">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Data Pelanggan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="./?page=studio" class="nav-link">
                            <i class="nav-icon bi bi-music-note-beamed"></i>
                            <p>Data Studio</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="./?page=ruangan" class="nav-link">
                            <i class="nav-icon bi bi-door-open"></i>
                            <p>Data Ruangan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="./?page=jadwal" class="nav-link">
                            <i class="nav-icon bi bi-calendar-week"></i>
                            <p>Jadwal Operasional</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="./?page=booking" class="nav-link">
                            <i class="nav-icon bi bi-journal-check"></i>
                            <p>Data Booking</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link">
                            <i class="nav-icon bi bi-box-arrow-right"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>

                <div class="p-3 mt-3 border-top border-secondary border-opacity-25">
                    <label style="color: white;">Ver 1.0</label>
                </div>

            </nav>

        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <?php
    require_once 'route.php';
    ?>

    <!-- FOOTER -->
    <footer class="app-footer">

        <div class="float-end d-none d-sm-inline">
            Sistem Informasi Studio Musik
        </div>

        <strong>
            Copyright &copy; 2026 Studio Musik.
        </strong>

        All rights reserved.

    </footer>

</div>

<!-- JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>
<script src="../assets/js/adminlte.js"></script>

<script>
    const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';

    document.addEventListener('DOMContentLoaded', function () {

        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

        if (
            sidebarWrapper &&
            window.innerWidth > 992 &&
            OverlayScrollbarsGlobal?.OverlayScrollbars
        ) {
            OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                scrollbars: {
                    theme: 'os-theme-light',
                    autoHide: 'leave',
                    clickScroll: true
                }
            });
        }

    });
</script>

</body>
</html>
