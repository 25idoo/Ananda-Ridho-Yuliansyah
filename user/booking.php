
<?php
$id_user = (int) $_SESSION['id_user'];

$pelanggan = $db->get('pelanggan', [
    'id_user' => $id_user
]);

$id_ruangan = $_GET['id_ruangan'] ?? '';

$daftar = $db->sql("
    SELECT ruangan.*, studio.nama_studio
    FROM ruangan
    JOIN studio ON ruangan.id_studio = studio.id_studio
    WHERE ruangan.status = 'tersedia'
    AND studio.status = 'aktif'
");

$riwayat = [];

if ($pelanggan) {
    $id_pelanggan = (int) $pelanggan['id_pelanggan'];

    $riwayat = $db->sql("
        SELECT booking.*, ruangan.nama_ruangan, studio.nama_studio
        FROM booking
        JOIN ruangan ON booking.id_ruangan = ruangan.id_ruangan
        JOIN studio ON ruangan.id_studio = studio.id_studio
        WHERE booking.id_pelanggan = $id_pelanggan
        ORDER BY booking.id_booking DESC
    ");
}
?>


<style>
/* KARTU BOOKING */
.booking-card {
    background: #ffffff !important;
    border: 1px solid #9DF9EF !important;
    border-radius: 14px !important;
    box-shadow: 0 4px 14px rgba(162, 128, 137, 0.12);
    overflow: hidden;
}

/* HEADER FORM PEMESANAN */
.booking-header {
    background: linear-gradient(135deg, #51E2F5, #9DF9EF) !important;
    color: #5A4650 !important;
    padding: 20px !important;
    border-bottom: 1px solid #9DF9EF;
}

.booking-header h5 {
    color: #5A4650 !important;
    margin: 0 0 5px;
    font-weight: 700;
}

.booking-header h5 i {
    color: #A28089 !important;
}

.booking-header small {
    color: #5A4650 !important;
    font-weight: 500;
}

/* LABEL FORM */
.booking-form label {
    color: #5A4650 !important;
    font-weight: 600;
    margin-bottom: 7px;
}

/* INPUT DAN SELECT */
.booking-form .form-control,
.booking-form .form-select {
    background: #ffffff !important;
    color: #5A4650 !important;
    border: 1px solid #A28089 !important;
    border-radius: 8px !important;
    padding: 10px;
}

/* FOKUS INPUT */
.booking-form .form-control:focus,
.booking-form .form-select:focus {
    border-color: #51E2F5 !important;
    box-shadow: 0 0 0 3px rgba(81, 226, 245, 0.2) !important;
}

/* ALERT INFORMASI */
.booking-form .alert-info {
    background: #EDF7F6 !important;
    border: 1px solid #9DF9EF !important;
    color: #5A4650 !important;
}

/* TOMBOL KIRIM BOOKING */
.booking-form button[type="submit"] {
    background: #A28089 !important;
    border: none !important;
    color: #ffffff !important;
    border-radius: 8px;
    font-weight: 600;
}

.booking-form button[type="submit"]:hover {
    background: #51E2F5 !important;
    color: #263746 !important;
}

/* HEADER RIWAYAT BOOKING */
.booking-card .card-header {
    background: #9DF9EF !important;
    border-bottom: 1px solid #9DF9EF !important;
}

.booking-card .card-header h5 {
    color: #5A4650 !important;
}

.booking-card .card-header i {
    color: #A28089 !important;
}

/* TABEL BOOKING */
.booking-table {
    background: #ffffff !important;
    border: 1px solid #9DF9EF !important;
    border-radius: 10px;
}

.booking-table thead th {
    background: #9DF9EF !important;
    color: #5A4650 !important;
    font-weight: 600;
}

.booking-table tbody td {
    background: #ffffff !important;
    color: #5A4650 !important;
}

.booking-table tbody tr:hover td {
    background: #EDF7F6 !important;
}

/* TOMBOL PRIMARY LAINNYA */
.booking-card .btn-primary {
    background: #51E2F5 !important;
    border-color: #51E2F5 !important;
    color: #263746 !important;
}

/* RESPONSIVE */
@media (max-width: 576px) {
    .booking-header {
        padding: 16px !important;
    }

    .booking-card .card-body {
        padding: 16px !important;
    }
}
</style>

<?php if (!$pelanggan): ?>

    <div class="alert alert-warning">
        Data pelanggan belum ditemukan. Silakan hubungi admin.
    </div>

<?php else: ?>

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Booking Studio</h3>
        <p class="text-muted">
            Pesan ruangan studio musik dengan mudah dan pantau status pemesananmu.
        </p>
    </div>

    <!-- FORM BOOKING -->
    <div class="card booking-card mb-4">

        <div class="booking-header">
            <h5>
                <i class="bi bi-calendar-plus me-2"></i>
                Form Pemesanan Studio
            </h5>
            <small>Lengkapi informasi berikut untuk melakukan booking.</small>
        </div>

        <div class="card-body p-4">

            <?php if ($daftar && count($daftar) > 0): ?>

                <form action="prosesbooking.php" method="POST" class="booking-form">

                    <div class="mb-3">
                        <label class="form-label">Pilih Ruangan</label>

                        <select name="id_ruangan" class="form-select" required>
                            <option value="">-- Pilih Ruangan --</option>

                            <?php foreach ($daftar as $r): ?>
                                <option value="<?= (int) $r['id_ruangan']; ?>"
                                    <?= ($id_ruangan == $r['id_ruangan']) ? 'selected' : ''; ?>>

                                    <?= htmlspecialchars($r['nama_studio']); ?>
                                    -
                                    <?= htmlspecialchars($r['nama_ruangan']); ?>

                                    (Rp <?= number_format($r['harga_per_jam'], 0, ',', '.'); ?>/jam)

                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tanggal Booking</label>

                            <input type="date"
                                name="tanggal_booking"
                                class="form-control"
                                min="<?= date('Y-m-d'); ?>"
                                required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Jam Mulai</label>

                            <input type="time"
                                name="jam_mulai"
                                class="form-control"
                                required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Jam Selesai</label>

                            <input type="time"
                                name="jam_selesai"
                                class="form-control"
                                required>
                        </div>

                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        Pastikan tanggal dan jam pemesanan sesuai dengan jadwal operasional studio.
                    </div>

                    <button type="submit" name="booking" class="btn btn-primary px-4">
                        <i class="bi bi-send me-1"></i>
                        Kirim Booking
                    </button>

                </form>

            <?php else: ?>

                <div class="alert alert-warning mb-0">
                    Belum ada ruangan yang tersedia untuk dipesan.
                </div>

            <?php endif; ?>

        </div>
    </div>

    <!-- RIWAYAT BOOKING -->
    <div class="card booking-card">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-dark">
		    <i class="bi bi-clock-history me-2 text-primary"></i>
		    Riwayat Booking Saya
			</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover table-bordered booking-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Studio</th>
                            <th>Ruangan</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($riwayat): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($riwayat as $b): ?>

                                <?php
                                $warna = [
                                    'menunggu' => 'warning',
                                    'dikonfirmasi' => 'success',
                                    'selesai' => 'primary',
                                    'dibatalkan' => 'danger'
                                ];

                                $status = $b['status_booking'];
                                $badge = $warna[$status] ?? 'secondary';
                                ?>

                                <tr>
                                    <td><?= $no++; ?></td>

                                    <td>
                                        <?= htmlspecialchars($b['nama_studio']); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($b['nama_ruangan']); ?>
                                    </td>

                                    <td>
                                        <?= date('d-m-Y', strtotime($b['tanggal_booking'])); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(substr($b['jam_mulai'], 0, 5)); ?>
                                        -
                                        <?= htmlspecialchars(substr($b['jam_selesai'], 0, 5)); ?>
                                    </td>

                                    <td class="fw-bold">
                                        Rp <?= number_format($b['total_harga'], 0, ',', '.'); ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-<?= $badge; ?>">
                                            <?= htmlspecialchars(ucfirst($status)); ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                                    Belum ada riwayat booking.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

<?php endif; ?>
