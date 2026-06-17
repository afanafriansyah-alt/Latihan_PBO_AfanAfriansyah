<?php
abstract class Tiket {
    // Atribut dasar sesuai soal latihan bioskop
    protected $id_tiket;
    protected $nama_film;
    protected $jadwal_tayang;
    protected $jumlah_kursi;
    protected $hargaDasarTiket;

    // Constructor untuk mengambil data dari baris database
    public function __construct($row) {
        $this->id_tiket = $row['id_tiket'];
        $this->nama_film = $row['nama_film'];
        $this->jadwal_tayang = $row['jadwal_tayang'];
        $this->jumlah_kursi = $row['jumlah_kursi'];
        $this->hargaDasarTiket = $row['harga_dasar_tiket'];
    }

    // Fungsi Getter agar data bisa ditampilkan di halaman utama
    public function getId() { return $this->id_tiket; }
    public function getNamaFilm() { return $this->nama_film; }
    public function getJadwal() { return $this->jadwal_tayang; }
    public function getJumlahKursi() { return $this->jumlah_kursi; }
    public function getHargaDasar() { return $this->hargaDasarTiket; }

    // Dua Metode Abstrak yang wajib ada di soal
    abstract public function hitungTotalHarga();
    abstract public function tampilkanInfoFasilitas();
}
?>