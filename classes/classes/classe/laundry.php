<?php
class Laundry {
    private $daftar = [];

    public function validasi($nama, $layanan, $berat) {
        $error = [];
        if ($nama == '') $error[] = 'Nama wajib diisi';
        if ($layanan == '') $error[] = 'Pilih layanan';
        if (!is_numeric($berat) || $berat <= 0) $error[] = 'Berat harus lebih dari 0';
        return $error;
    }
    public function tambah($t) { $this->daftar[] = $t; }
    public function hapus($i) { array_splice($this->daftar, $i, 1); }
    public function getDaftar() { return $this->daftar; }

    public function totalPendapatan() {
        $jumlah = 0;
        foreach ($this->daftar as $t) $jumlah += $t->total();
        return $jumlah;
    }
    public function totalBerat() {
        $jumlah = 0;
        foreach ($this->daftar as $t) $jumlah += $t->getBerat();
        return $jumlah;
    }
}