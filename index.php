<?php
require 'classes/Transaksi.php';
require 'classes/Laundry.php';
session_start();

if (!isset($_SESSION['laundry'])) $_SESSION['laundry'] = new Laundry();
$laundry = $_SESSION['laundry'];
$error = [];

if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama']);
    $layanan = $_POST['layanan'];
    $berat = $_POST['berat'];
    $error = $laundry->validasi($nama, $layanan, $berat);
    if (empty($error)) {
        $laundry->tambah(new Transaksi($nama, $layanan, (float) $berat));
        header('Location: index.php#daftar');
        exit;
    }
}
if (isset($_POST['hapus'])) {
    $laundry->hapus((int) $_POST['id']);
    header('Location: index.php#daftar');
    exit;
}

function rupiah($angka) { return 'Rp ' . number_format($angka, 0, ',', '.'); }
$layananList = ['Cuci Kering' => [5000, 'cuci-kering'], 'Cuci Setrika' => [7000, 'cuci-setrika'], 'Setrika' => [4000, 'setrika']];
?>