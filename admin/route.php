
<?php
$p = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

switch ($p) {
    case 'dashboard':
        require_once 'dashboard.php';
        break;

    case 'pelanggan':
        require_once 'pelanggan.php';
        break;

    case 'studio':
        require_once 'studio.php';
        break;

    case 'ruangan':
        require_once 'ruangan.php';
        break;

    case 'jadwal':
        require_once 'jadwal.php';
        break;

    case 'booking':
        require_once 'booking.php';
        break;

    default:
        require_once 'dashboard.php';
        break;

    case 'tambahstudio':
	    require_once 'tambahstudio.php';
	    break;

    case 'editstudio':
        require_once 'editstudio.php';
        break;

    case 'hapusstudio':
        require_once 'hapusstudio.php';
        break;

    case 'ruangan':
        require_once 'ruangan.php';
        break;

    case 'tambahruangan':
        require_once 'tambahruangan.php';
        break;

    case 'editruangan':
        require_once 'editruangan.php';
        break;

    case 'hapusruangan':
        require_once 'hapusruangan.php';
        break;

    case 'tambahjadwal':
        require_once 'tambahjadwal.php';
        break;

    case 'editjadwal':
        require_once 'editjadwal.php';
        break;

    case 'hapusjadwal':
        require_once 'hapusjadwal.php';
        break;

    case 'tambahpelanggan':
        require_once 'tambahpelanggan.php';
        break;

    case 'editpelanggan':
        require_once 'editpelanggan.php';
        break;

    case 'hapuspelanggan':
        require_once 'hapuspelanggan.php';
        break;

    case 'tambahbooking':
        require_once 'tambahbooking.php';
        break;

    case 'editbooking':
        require_once 'editbooking.php';
        break;
}
