<?php
require_once 'Tiket.php';

class TiketIMAX extends Tiket {
    // Properti tambahan spesifik untuk Studio IMAX
    private $kacamata3dId;
    private $efekGerakFitur;

    public function __construct($row) {
        parent::__construct($row);
        $this->kacamata3dId = $row['kacamata_3d_id'];
        $this->efekGerakFitur = $row['efek_gerak_fitur'];
    }

    // Tahap 5: Overriding Total Harga (Ditambah biaya teknologi Rp35.000)
    public function hitungTotalHarga() {
        return ($this->jumlah_kursi * $this->hargaDasarTiket) + 35000;
    }

    // Mengimplementasikan metode abstrak dari kelas induk
    public function tampilkanInfoFasilitas() {
        return "ID Kacamata 3D: " . $this->kacamata3dId . " | Efek: " . $this->efekGerakFitur;
    }
}
?>