<?php
require_once 'Tiket.php';

class TiketRegular extends Tiket {
    // Properti tambahan spesifik untuk Studio Regular
    private $tipeAudio;
    private $lokasiBaris;

    // Constructor untuk memetakan data dasar dan data spesifik
    public function __construct($row) {
        parent::__construct($row); // Memanggil constructor milik Tiket.php
        $this->tipeAudio = $row['tipe_audio'];
        $this->lokasiBaris = $row['lokasi_baris'];
    }

    // Tahap 5: Overriding Total Harga (Tarif standar murni)
    public function hitungTotalHarga() {
        return $this->jumlah_kursi * $this->hargaDasarTiket;
    }

    // Mengimplementasikan metode abstrak dari kelas induk
    public function tampilkanInfoFasilitas() {
        return "Audio: " . $this->tipeAudio . " | Baris: " . $this->lokasiBaris;
    }
}
?>