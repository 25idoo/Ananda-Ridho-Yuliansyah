
<?php
$page = $_GET['page'] ?? 'dashboard';

switch ($page) {
    case 'studio':
        include 'studio.php';
        break;

    case 'booking':
        include 'booking.php';
        break;

    default:
        include 'dashboard.php';
        break;
}
?>
