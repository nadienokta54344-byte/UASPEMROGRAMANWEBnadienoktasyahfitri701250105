<?php
class Transaksi {
    private $nama;
    private $layanan;
    private $berat;

    public function __construct($nama, $layanan, $berat) {
        $this->nama = $nama;
        $this->layanan = $layanan;
        $this->berat = $berat;
    }
    public function getNama() { return $this->nama; }
    public function getLayanan() { return $this->layanan; }
    public function getBerat() { return $this->berat; }

    public function hargaPerKg() {
        switch ($this->layanan) {
            case 'Cuci Kering':  return 5000;
            case 'Cuci Setrika': return 7000;
            case 'Setrika':      return 4000;
            default:             return 0;
        }
    }
    public function diskon() {
        if ($this->berat >= 5) {
            return $this->hargaPerKg() * $this->berat * 0.1;
        }
        return 0;
    }
    public function total() {
        return $this->hargaPerKg() * $this->berat - $this->diskon();
    }
}