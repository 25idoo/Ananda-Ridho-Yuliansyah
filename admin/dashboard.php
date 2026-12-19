
<?php
$statistik = $db->sql("
    SELECT
        (SELECT COUNT(*) FROM pelanggan) AS total_pelanggan,
        (SELECT COUNT(*) FROM studio) AS total_studio,
        (SELECT COUNT(*) FROM ruangan) AS total_ruangan,
        (SELECT COUNT(*) FROM booking) AS total_booking
");

$data = $statistik[0] ?? [
    'total_pelanggan' => 0,
    'total_studio' => 0,
    'total_ruangan' => 0,
    'total_booking' => 0
];
?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="fw-bold">Dashboard Admin</h3>
            <p class="text-muted mb-0">
                Ringkasan informasi Sistem Booking Studio Musik.
            </p>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="row">

                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-primary">
                        <div class="inner">
                            <h3><?= $data['total_pelanggan']; ?></h3>
                            <p>Total Pelanggan</p>
                        </div>
                        <div class="small-box-icon">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-success">
                        <div class="inner">
                            <h3><?= $data['total_studio']; ?></h3>
                            <p>Total Studio</p>
                        </div>
                        <div class="small-box-icon">
                            <i class="bi bi-music-note-beamed"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-warning">
                        <div class="inner">
                            <h3><?= $data['total_ruangan']; ?></h3>
                            <p>Total Ruangan</p>
                        </div>
                        <div class="small-box-icon">
                            <i class="bi bi-door-open"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-danger">
                        <div class="inner">
                            <h3><?= $data['total_booking']; ?></h3>
                            <p>Total Booking</p>
                        </div>
                        <div class="small-box-icon">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h4 class="fw-bold">
                        <i class="bi bi-music-note-beamed text-primary me-2"></i>
                        Selamat Datang, Admin!
                    </h4>

                    <p class="text-muted mb-3">
                        Selamat datang di Sistem Informasi Booking Studio Musik.
                        Melalui dashboard ini, kamu dapat mengelola seluruh
                        informasi dan aktivitas pemesanan studio musik.
                    </p>

                    <div class="alert alert-primary mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Gunakan menu di sebelah kiri untuk mengelola
                        data pelanggan, studio, ruangan, jadwal operasional,
                        dan booking yaaaksss 😘💕.
                    </div>
                </div>
            </div>

        </div>
    </div>

</main>
