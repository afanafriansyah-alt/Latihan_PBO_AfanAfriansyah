<?php
require_once 'Tiket.php';

class TiketVelvet extends Tiket {
    // Properti tambahan spesifik untuk Studio Velvet
    private $bantalSelimutPack;
    private $layananButler;

    public function __construct($row) {
        parent::__construct($row);
        $this->bantalSelimutPack = $row['bantal_selimut_pack'];
        $this->layananButler = $row['layanan_butler'];
    }

    // Tahap 5: Overriding Total Harga (Surcharge kelas premium sebesar 50% atau dikali 1.50)
    public function hitungTotalHarga() {
        return ($this->jumlah_kursi * $this->hargaDasarTiket) * 1.50;
    }

    // Mengimplementasikan metode abstrak dari kelas induk
    public function tampilkanInfoFasilitas() {
        return "Fasilitas: " . $this->bantalSelimutPack . " | Layanan: " . $this->layananButler;
    }
}
?>