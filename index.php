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
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laundry Bersih</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
<nav class="menu">
    <b>🫧 Laundry Bersih</b>
    <span><a href="#layanan">Layanan</a><a href="#pesan">Pesan</a><a href="#daftar">Daftar</a><a href="#faq">FAQ</a></span>
</nav>
<header class="banner">
    <h1>Cucian beres, kamu santai</h1>
    <p>Wangi, rapi, dan tepat waktu</p>
    <a href="#pesan" class="tombol">Pesan sekarang</a>
</header>
<main class="container py-4">
    <div class="row g-3 mb-4" id="layanan">
        <?php foreach ($layananList as $judul => [$harga, $gambar]): ?>
        <div class="col-md-4">
            <div class="kartu layanan">
                <img src="img/<?= $gambar ?>.jpg" alt="<?= $judul ?>">
                <h5 class="mt-2"><?= $judul ?></h5>
                <p class="mb-0"><?= rupiah($harga) ?>/kg</p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <h3 class="text-center">Cara kerja</h3>
    <div class="alur">
        <?php foreach (['📝 Pesan', '⚖️ Timbang', '🫧 Cuci', '✅ Ambil'] as $langkah): ?>
            <div><?= $langkah ?></div>
        <?php endforeach; ?>
    </div>
    <div class="promo">🎉 Diskon 10% untuk cucian 5 kg ke atas</div>

    <div class="ringkasan">
        <div><b><?= count($laundry->getDaftar()) ?></b>Pesanan</div>
        <div><b><?= $laundry->totalBerat() ?> kg</b>Cucian</div>
        <div><b><?= rupiah($laundry->totalPendapatan()) ?></b>Pendapatan</div>
    </div>

    <form method="post" class="kartu mb-4" id="pesan">
        <h4>Pesanan baru</h4>
        <?php foreach ($error as $e): ?>
            <div class="alert alert-danger"><?= $e ?></div>
        <?php endforeach; ?>
        <input name="nama" class="form-control mb-2" placeholder="Nama pelanggan">
        <select name="layanan" class="form-select mb-2">
            <option value="">Pilih layanan</option>
            <?php foreach ($layananList as $judul => $data): ?>
                <option><?= $judul ?></option>
            <?php endforeach; ?>
        </select>
        <input name="berat" type="number" step="0.1" class="form-control mb-2" placeholder="Berat (kg)">
        <button name="simpan" class="btn btn-primary w-100">Simpan pesanan</button>
    </form>

    <div class="kartu table-responsive" id="daftar">
        <h4>Daftar pesanan</h4>
        <table class="table table-hover align-middle">
            <tr><th>Nama</th><th>Layanan</th><th>Berat</th><th>Diskon</th><th>Total</th><th>Aksi</th></tr>
            <?php foreach ($laundry->getDaftar() as $i => $t): ?>
            <tr>
                <td><?= htmlspecialchars($t->getNama()) ?></td>
                <td><?= htmlspecialchars($t->getLayanan()) ?></td>
                <td><?= $t->getBerat() ?> kg</td>
                <td><?= rupiah($t->diskon()) ?></td>
                <td><?= rupiah($t->total()) ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="id" value="<?= $i ?>">
                        <button name="hapus" class="btn btn-outline-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div id="faq" class="kartu mt-4">
        <h4>Tanya jawab</h4>
        <details><summary>Kapan dapat diskon?</summary>Saat berat cucian 5 kg atau lebih.</details>
        <details><summary>Bagaimana menghitung biayanya?</summary>Harga per kg dikali berat, lalu dikurangi diskon.</details>
    </div>
</main>
<footer>Buka setiap hari 08.00 - 20.00 | WhatsApp 0853-1386-4414</footer>
</body>
</html>