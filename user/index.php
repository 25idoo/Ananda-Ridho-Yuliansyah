
<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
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

    <title>Studio Musik | Pelanggan</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/adminlte.css">


<style>
/* WARNA DASAR DASHBOARD PELANGGAN */
.user-theme {
    background-color: #EDF7F6 !important;
}

/* NAVBAR */
.user-theme .app-header {
    background: #51E2F5 !important;
    border-bottom: 1px solid #9DF9EF;
}

.user-theme .app-header .nav-link {
    color: #263746 !important;
}

/* SIDEBAR */
.user-theme .app-sidebar {
    background: #A28089 !important;
}

.user-theme .sidebar-brand {
    background: #A28089 !important;
}

.user-theme .sidebar-brand .brand-link,
.user-theme .sidebar-menu .nav-link {
    color: #ffffff !important;
}

/* MENU AKTIF */
.user-theme .sidebar-menu .nav-link.active {
    background: #9DF9EF !important;
    color: #263746 !important;
    border-radius: 8px;
}

/* EFEK HOVER MENU */
.user-theme .sidebar-menu .nav-link:hover {
    background: #9DF9EF !important;
    color: #263746 !important;
    border-radius: 8px;
}

/* LATAR KONTEN */
.user-theme .app-main {
    background: #EDF7F6 !important;
}

/* BAGIAN JUDUL */
.user-theme .app-content-header {
    background: linear-gradient(120deg, #EDF7F6, #9DF9EF);
    padding: 20px 0;
}

/* TOMBOL UTAMA */
.user-theme .btn-primary {
    background: #51E2F5 !important;
    border-color: #51E2F5 !important;
    color: #263746 !important;
}

.user-theme .btn-primary:hover {
    background: #9DF9EF !important;
    border-color: #9DF9EF !important;
}

/* FOOTER */
.user-theme .app-footer {
    background: #FFA8B8 !important;
    color: #5A4650 !important;
    border-top: 1px solid #A28089;
}

.user-theme .app-footer a {
    color: #A28089 !important;
}

/* PERBAIKAN TULISAN SELAMAT DATANG */
.user-theme .app-content-header h1 {
    color: #5A4650 !important;
    font-weight: 700;
}

/* Breadcrumb */
.user-theme .app-content-header .breadcrumb,
.user-theme .app-content-header .breadcrumb-item,
.user-theme .app-content-header .breadcrumb-item.active {
    color: #5A4650 !important;
}

.user-theme .app-content-header .breadcrumb-item a {
    color: #A28089 !important;
}

/* Tulisan konten dashboard */
.user-theme .app-main h1,
.user-theme .app-main h2,
.user-theme .app-main h3,
.user-theme .app-main h4,
.user-theme .app-main h5,
.user-theme .app-main p {
    color: #5A4650;
}

/* JUDUL PILIH STUDIO FAVORITMU */
.app-content h1,
.app-content h2,
.app-content h3,
.app-content h4,
.app-content h5 {
    color: #5A4650 !important;
}

/* PARAGRAF DESKRIPSI */
.app-content p {
    color: #5A4650 !important;
}

/* IKON JUDUL */
.app-content .text-primary {
    color: #A28089 !important;
}


</style>

</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary user-theme">

<div class="app-wrapper">

    <!-- NAVBAR -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">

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

            <!-- PROFIL PELANGGAN -->
            <ul class="navbar-nav ms-auto">

                <li class="nav-item dropdown user-menu">

                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">

                        <img
                            src="../assets/img/avatar.png"
                            class="user-image rounded-circle shadow"
                            alt="Foto Pelanggan"
                        >

                        <span class="d-none d-xl-inline">
                            <?= htmlspecialchars($_SESSION['username']); ?>
                        </span>

                    </a>

                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">

                        <li class="user-header text-bg-primary">

                            <img
                                src="../assets/img/avatar.png"
                                class="rounded-circle shadow"
                                alt="Foto Pelanggan"
                            >

                            <p>
                                <?= htmlspecialchars($_SESSION['username']); ?>
                                <small>Pelanggan Studio Musik</small>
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
                    src="../assets/img/logoukmmaster.png"
                    alt="Logo Studio Musik Master"
                    class="brand-image"
                />

                <span class="brand-text fw-light">
                    Studio Musik Master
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
                            <i class="nav-icon bi bi-house-door"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="./?page=studio" class="nav-link">
                            <i class="nav-icon bi bi-music-note-beamed"></i>
                            <p>Daftar Studio</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="./?page=booking" class="nav-link">
                            <i class="nav-icon bi bi-calendar-check"></i>
                            <p>Booking Saya</p>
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
    <main class="app-main">

        <div class="app-content-header">

            <div class="container-fluid">

                <div class="row">

                    <div class="col-sm-6">
                        <h1 class="mb-0 fs-3">
                            Musik Adalah Jiwa dan Nafasku!
                        </h1>
                    </div>

                    <div class="col-sm-6">
                        
                    </div>

                </div>

            </div>

        </div>

        <div class="app-content">

            <div class="container-fluid">

                <?php include 'route.php'; ?>

            </div>

        </div>

    </main>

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
