
<?php
$data = $db->sql("
    SELECT 
        ruangan.id_ruangan,
        ruangan.nama_ruangan,
        ruangan.kapasitas,
        ruangan.harga_per_jam,
        ruangan.status,
        studio.nama_studio
    FROM ruangan
    JOIN studio ON ruangan.id_studio = studio.id_studio
    WHERE ruangan.status = 'tersedia'
    AND studio.status = 'aktif'
");
?>

<style>
    .studio-card {
        border: none;
        border-radius: 14px;
        overflow: hidden;
        transition: 0.3s;
        box-shadow: 0 3px 15px rgba(0,0,0,0.07);
    }

    .studio-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 22px rgba(0,0,0,0.12);
    }

    .studio-banner {
        background: linear-gradient(135deg, #0d6efd, #6610f2);
        color: white;
        padding: 25px;
        text-align: center;
    }

    .studio-banner i {
        font-size: 45px;
    }

    .studio-price {
        font-size: 21px;
        font-weight: bold;
        color: #0d6efd;
    }

    .studio-info {
        color: #6c757d;
        font-size: 14px;
    }
    
/* TEMA KARTU STUDIO */
.studio-card {
    background: #ffffff !important;
    border: 1px solid #9DF9EF !important;
    border-radius: 16px !important;
    overflow: hidden;
    box-shadow: 0 4px 14px rgba(162, 128, 137, 0.12);
    transition: 0.3s ease;
}

.studio-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 22px rgba(162, 128, 137, 0.22);
}

.studio-banner {
    background: linear-gradient(135deg, #51E2F5, #9DF9EF) !important;
}

.studio-price {
    color: #A28089 !important;
    font-weight: bold;
}

.studio-info {
    color: #5A4650;
}

.studio-card .btn-primary {
    background: linear-gradient(90deg, #FFA8B8, #51E2F5) !important;
    border: none !important;
    color: #ffffff !important;
    border-radius: 10px;
}

/* PERBAIKAN KONTRAS HALAMAN STUDIO */

/* Kartu studio */
.studio-card {
    background: #ffffff !important;
    color: #5A4650 !important;
}

/* Banner studio */
.studio-banner {
    background: linear-gradient(135deg, #51E2F5, #9DF9EF) !important;
    color: #263746 !important;
}

/* Semua tulisan di dalam banner */
.studio-banner h1,
.studio-banner h2,
.studio-banner h3,
.studio-banner h4,
.studio-banner h5,
.studio-banner p,
.studio-banner span,
.studio-banner i {
    color: #263746 !important;
}

/* Nama studio dan informasi */
.studio-card h1,
.studio-card h2,
.studio-card h3,
.studio-card h4,
.studio-card h5,
.studio-card p,
.studio-card span {
    color: #5A4650;
}

/* Harga */
.studio-price {
    color: #A28089 !important;
    font-weight: 700;
}

/* Tombol booking */
.studio-card .btn-primary {
    background: #A28089 !important;
    border: none !important;
    color: #ffffff !important;
}

.studio-card .btn-primary:hover {
    background: #51E2F5 !important;
    color: #263746 !important;
}

</style>

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Jelajahi Studio Musik</h3>
        <p class="text-muted">
            Pilih ruangan studio favoritmu dan lakukan booking dengan mudah.
        </p>
    </div>

    <div class="row">

        <?php if ($data && count($data) > 0): ?>

            <?php foreach ($data as $r): ?>

                <div class="col-md-6 col-lg-4 mb-4">

                    <div class="card studio-card h-100">

                        <div class="studio-banner">
                            <i class="bi bi-music-note-beamed"></i>
                            <h4 class="mt-2 mb-0">
                                <?= htmlspecialchars($r['nama_ruangan']); ?>
                            </h4>
                        </div>

                        <div class="card-body">

                            <span class="badge bg-success mb-3">
                                <i class="bi bi-check-circle"></i>
                                Tersedia
                            </span>

                            <p class="studio-info mb-2">
                                <i class="bi bi-building me-2"></i>
                                <?= htmlspecialchars($r['nama_studio']); ?>
                            </p>

                            <p class="studio-info mb-3">
                                <i class="bi bi-people me-2"></i>
                                Kapasitas <?= htmlspecialchars($r['kapasitas']); ?> orang
                            </p>

                            <hr>

                            <p class="text-muted mb-1">Harga sewa</p>

                            <div class="studio-price">
                                Rp <?= number_format($r['harga_per_jam'], 0, ',', '.'); ?>
                                <small class="text-muted fs-6">/ jam</small>
                            </div>

                            <a href="./?page=booking&id_ruangan=<?= (int) $r['id_ruangan']; ?>"
                               class="btn btn-primary w-100 mt-3">
                                <i class="bi bi-calendar-check me-1"></i>
                                Booking Sekarang
                            </a>

                        </div>
                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Belum ada ruangan studio yang tersedia.
                </div>
            </div>

        <?php endif; ?>

    </div>
</div>
