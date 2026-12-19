
<?php
$username = htmlspecialchars($_SESSION['username']);
?>

<style>
/* BANNER SELAMAT DATANG */
.dashboard-banner {
    background: linear-gradient(135deg, #51E2F5, #9DF9EF) !important;
    border: none !important;
    border-radius: 16px !important;
    color: #5A4650 !important;
    box-shadow: 0 4px 15px rgba(162, 128, 137, 0.12);
}

.dashboard-banner h2 {
    color: #5A4650 !important;
    font-weight: 700;
}

.dashboard-banner p {
    color: #5A4650 !important;
}

/* TOMBOL BANNER */
.dashboard-banner .btn {
    background: #A28089 !important;
    border: none !important;
    color: #ffffff !important;
    border-radius: 8px;
    font-weight: 600;
}

.dashboard-banner .btn:hover {
    background: #ffffff !important;
    color: #A28089 !important;
}

/* KARTU MENU */
.dashboard-menu {
    background: #ffffff !important;
    border: 1px solid #9DF9EF !important;
    border-radius: 14px !important;
    box-shadow: 0 4px 14px rgba(162, 128, 137, 0.10);
    transition: 0.3s ease;
}

.dashboard-menu:hover {
    transform: translateY(-4px);
    box-shadow: 0 7px 18px rgba(162, 128, 137, 0.18);
}

.dashboard-menu h5 {
    color: #5A4650 !important;
    font-weight: 700;
}

.dashboard-menu p {
    color: #A28089 !important;
}

/* IKON STUDIO */
.icon-studio {
    color: #51E2F5 !important;
}

/* IKON BOOKING */
.icon-booking {
    color: #FFA8B8 !important;
}

/* TOMBOL MENU */
.btn-studio {
    background: #51E2F5 !important;
    border: none !important;
    color: #263746 !important;
    border-radius: 8px;
}

.btn-booking {
    background: #FFA8B8 !important;
    border: none !important;
    color: #5A4650 !important;
    border-radius: 8px;
}

/* KARTU INFORMASI */
.dashboard-info {
    background: #ffffff !important;
    border: 1px solid #9DF9EF !important;
    border-radius: 14px !important;
    overflow: hidden;
    box-shadow: 0 4px 14px rgba(162, 128, 137, 0.10);
}

.dashboard-info .card-header {
    background: linear-gradient(135deg, #51E2F5, #9DF9EF) !important;
    border-bottom: 1px solid #9DF9EF !important;
}

.dashboard-info .card-title,
.dashboard-info .card-title i {
    color: #5A4650 !important;
    font-weight: 700;
}

.dashboard-info .card-body {
    color: #5A4650 !important;
}

/* RESPONSIVE */
@media (max-width: 576px) {
    .dashboard-banner .card-body {
        padding: 20px !important;
    }

    .dashboard-banner h2 {
        font-size: 22px;
    }
}
</style>

<div class="row">

    <!-- BANNER SELAMAT DATANG -->
    <div class="col-12">
        <div class="card dashboard-banner">
            <div class="card-body p-4">
                <h2>
                    Selamat Datang, <?= $username; ?> 🎵!
                </h2>

                <p class="mt-3">
                    Selamat datang di Website Booking Studio Musik.
                    Temukan studio musik yang sesuai dan lakukan pemesanan
                    dengan mudah melalui website ini 🎸🔥
                </p>

                <a href="./?page=studio" class="btn mt-2">
                    <i class="bi bi-music-note-beamed"></i>
                    Lihat Daftar Studio 🎶
                </a>

            </div>
        </div>
    </div>

    <!-- MENU DAFTAR STUDIO -->
    <div class="col-md-6">
        <div class="card dashboard-menu">
            <div class="card-body">
                <div class="d-flex align-items-center">

                    <div class="me-3">
                        <i class="bi bi-music-note-list fs-1 icon-studio"></i>
                    </div>

                    <div>
                        <h5>Daftar Studio</h5>

                        <p class="mb-2">
                            Lihat studio dan ruangan yang tersedia.
                        </p>

                        <a href="./?page=studio" class="btn btn-studio btn-sm">
                            Lihat Studio
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- MENU BOOKING -->
    <div class="col-md-6">
        <div class="card dashboard-menu">
            <div class="card-body">
                <div class="d-flex align-items-center">

                    <div class="me-3">
                        <i class="bi bi-calendar-check fs-1 icon-booking"></i>
                    </div>

                    <div>
                        <h5>Booking Saya</h5>

                        <p class="mb-2">
                            Lakukan booking dan lihat riwayat pemesanan.
                        </p>

                        <a href="./?page=booking" class="btn btn-booking btn-sm">
                            Buka Booking
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- INFORMASI LAYANAN -->
    <div class="col-12">
        <div class="card dashboard-info">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-info-circle me-2"></i>
                    ℹInformasi Layanan🔎
                </h3>
            </div>

            <div class="card-body">

                <p>
                    ✨Gunakan layanan Web Studio Musik untuk melakukan pemesanan
                    studio musik secara online😎.
                </p>

                <p class="mb-0">
                    Pastikan tanggal dan jam booking sesuai dengan jadwal
                    operasional studio. Status pemesanan dapat dilihat
                    melalui menu Booking Saya.
                </p>

            </div>
        </div>
    </div>

</div>
