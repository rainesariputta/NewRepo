<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/controllers/MobilController.php';
require_once __DIR__ . '/controllers/CartController.php';

$database = new Database();
$db = $database->connect();

$mobilController = new MobilController($db);
$cartController  = new CartController();

$action = $_GET['action'] ?? $_POST['action'] ?? 'index';

switch ($action) {

    case 'tambah_mobil':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $mobilController->tambah($_POST['nama_mobil'] ?? '');
        }
        header('Location: index.php');
        exit;

    case 'ubah_mobil':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
            $mobilController->ubah($_POST['id'], $_POST['nama_mobil'] ?? '');
        }
        header('Location: index.php');
        exit;

    case 'hapus_mobil':
        if (isset($_GET['id'])) {
            $mobilController->hapus($_GET['id']);
        }
        header('Location: index.php');
        exit;

    case 'tambah_cart':
        if (isset($_GET['id'], $_GET['nama'])) {
            $cartController->tambah($_GET['id'], $_GET['nama']);
        }
        header('Location: index.php');
        exit;

    case 'hapus_cart':
        if (isset($_GET['index'])) {
            $cartController->hapus($_GET['index']);
        }
        header('Location: index.php');
        exit;

    default:
        $daftarMobil = $mobilController->index();
        $daftarCart  = $cartController->index();

        $editId   = null;
        $editNama = '';
        if (isset($_GET['edit_id'])) {
            $mobilEdit = $mobilController->find($_GET['edit_id']);
            if ($mobilEdit) {
                $editId   = $mobilEdit['id'];
                $editNama = $mobilEdit['nama'];
            }
        }

        require_once __DIR__ . '/views/mobil/index.php';
        break;
}
