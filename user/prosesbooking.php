
<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

require_once '../config.php';
$db = new Database();

function gagal($pesan) {
    echo "<script>
        alert(" . json_encode($pesan) . ");
        window.location.href = './?page=booking';
    </script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ./?page=booking");
    exit;
}

// Mengambil data formulir
$id_user = (int) $_SESSION['id_user'];
$id_ruangan = $_POST['id_ruangan'] ?? '';
$tanggal = $_POST['tanggal_booking'] ?? '';
$jam_mulai = $_POST['jam_mulai'] ?? '';
$jam_selesai = $_POST['jam_selesai'] ?? '';

// Validasi input
if (
    !ctype_digit((string)$id_ruangan) ||
    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) ||
    !preg_match('/^\d{2}:\d{2}$/', $jam_mulai) ||
    !preg_match('/^\d{2}:\d{2}$/', $jam_selesai)
) {
    gagal("Data booking tidak valid!");
}

$id_ruangan = (int) $id_ruangan;

$tanggal_obj = DateTime::createFromFormat('!Y-m-d', $tanggal);

if (!$tanggal_obj || $tanggal_obj->format('Y-m-d') !== $tanggal) {
    gagal("Tanggal booking tidak valid!");
}

if ($tanggal < date('Y-m-d')) {
    gagal("Tanggal booking tidak boleh di masa lalu!");
}

if ($jam_mulai >= $jam_selesai) {
    gagal("Jam selesai harus lebih besar dari jam mulai!");
}

// Booking hari ini tidak boleh menggunakan waktu yang sudah lewat
if ($tanggal === date('Y-m-d') && $jam_mulai <= date('H:i')) {
    gagal("Jam mulai booking sudah lewat!");
}

// Mengambil data pelanggan dan ruangan
$pelanggan = $db->get('pelanggan', [
    'id_user' => $id_user
]);

$ruangan = $db->get('ruangan', [
    'id_ruangan' => $id_ruangan
]);

if (!$pelanggan) {
    gagal("Data pelanggan tidak ditemukan!");
}

if (!$ruangan || $ruangan['status'] !== 'tersedia') {
    gagal("Ruangan tidak tersedia!");
}

// Memastikan studio masih aktif
$studio = $db->get('studio', [
    'id_studio' => $ruangan['id_studio']
]);

if (!$studio || $studio['status'] !== 'aktif') {
    gagal("Studio sedang tidak aktif!");
}

// Mengubah nama hari menjadi bahasa Indonesia
$nama_hari = [
    1 => 'Senin',
    2 => 'Selasa',
    3 => 'Rabu',
    4 => 'Kamis',
    5 => 'Jumat',
    6 => 'Sabtu',
    7 => 'Minggu'
];

$hari = $nama_hari[(int)$tanggal_obj->format('N')];

// Mengecek jadwal operasional studio
$jadwal = $db->get('jadwal_operasional', [
    'id_studio' => $ruangan['id_studio'],
    'hari' => $hari
]);

if (!$jadwal) {
    gagal("Studio tidak beroperasi pada hari tersebut!");
}

$jam_buka = substr($jadwal['jam_buka'], 0, 5);
$jam_tutup = substr($jadwal['jam_tutup'], 0, 5);

if ($jam_mulai < $jam_buka || $jam_selesai > $jam_tutup) {
    gagal("Jam booking harus sesuai jam operasional studio!");
}

// Mengecek bentrok dengan booking lain
$id_pelanggan = (int)$pelanggan['id_pelanggan'];

$bentrok = $db->sql("
    SELECT id_booking
    FROM booking
    WHERE id_ruangan = $id_ruangan
    AND tanggal_booking = '$tanggal'
    AND status_booking != 'dibatalkan'
    AND jam_mulai < '$jam_selesai'
    AND jam_selesai > '$jam_mulai'
");

if (count($bentrok) > 0) {
    gagal("Ruangan sudah dibooking pada jam tersebut!");
}

// Menghitung total harga
$jumlah_jam = (
    strtotime($jam_selesai) - strtotime($jam_mulai)
) / 3600;

$total_harga = $jumlah_jam * $ruangan['harga_per_jam'];

// Menyimpan booking
$data = [
    'id_pelanggan' => $id_pelanggan,
    'id_ruangan' => $id_ruangan,
    'tanggal_booking' => $tanggal,
    'jam_mulai' => $jam_mulai,
    'jam_selesai' => $jam_selesai,
    'total_harga' => $total_harga,
    'status_booking' => 'menunggu'
];

if ($db->insert('booking', $data)) {
    echo "<script>
        alert('Booking berhasil dikirim!');
        window.location.href = './?page=booking';
    </script>";
} else {
    gagal("Booking gagal disimpan!");
}
?>
