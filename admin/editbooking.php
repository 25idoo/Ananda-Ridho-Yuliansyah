
<?php
$id = $_GET['id'];

$data = $db->get('booking', ['id_booking' => $id]);

if (!$data) {
    echo "Data booking tidak ditemukan!";
    exit;
}

$pelanggan = $db->get('pelanggan', [
    'id_pelanggan' => $data['id_pelanggan']
]);

$ruangan = $db->get('ruangan', [
    'id_ruangan' => $data['id_ruangan']
]);

if (isset($_POST['simpan'])) {
    $db->save('booking', [
        'status_booking' => $_POST['status_booking']
    ], [
        'id_booking' => $id
    ]);

    echo "<script>
    window.location.href = './?page=booking';
</script>";
exit;
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Edit Status Booking</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-body">

                    <p>
                        <strong>Pelanggan:</strong>
                        <?= htmlspecialchars($pelanggan['nama']); ?>
                    </p>

                    <p>
                        <strong>Ruangan:</strong>
                        <?= htmlspecialchars($ruangan['nama_ruangan']); ?>
                    </p>

                    <p>
                        <strong>Tanggal:</strong>
                        <?= $data['tanggal_booking']; ?>
                    </p>

                    <p>
                        <strong>Jam:</strong>
                        <?= $data['jam_mulai']; ?>
                        sampai
                        <?= $data['jam_selesai']; ?>
                    </p>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">
                                Status Booking
                            </label>

                            <select name="status_booking"
                                    class="form-control"
                                    required>

                                <option value="menunggu"
                                    <?= $data['status_booking'] == 'menunggu' ? 'selected' : ''; ?>>
                                    Menunggu
                                </option>

                                <option value="dikonfirmasi"
                                    <?= $data['status_booking'] == 'dikonfirmasi' ? 'selected' : ''; ?>>
                                    Dikonfirmasi
                                </option>

                                <option value="selesai"
                                    <?= $data['status_booking'] == 'selesai' ? 'selected' : ''; ?>>
                                    Selesai
                                </option>

                                <option value="dibatalkan"
                                    <?= $data['status_booking'] == 'dibatalkan' ? 'selected' : ''; ?>>
                                    Dibatalkan
                                </option>

                            </select>
                        </div>

                        <button type="submit"
                                name="simpan"
                                class="btn btn-primary">
                            Simpan
                        </button>

                        <a href="./?page=booking"
                           class="btn btn-secondary">
                            Kembali
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>
</main>
