<?php
// Koneksi ke database
require_once 'koneksi/database.php';
require_once 'classes/Tiket.php';
require_once 'classes/TiketRegular.php';
require_once 'classes/TiketIMAX.php';
require_once 'classes/TiketVelvet.php';

// Inisialisasi database
$database = new Database();
$conn = $database->getConnection();

// Array untuk menampung objek tiket yang sudah diinstansiasi per kategori
$tiketRegular = [];
$tiketIMAX = [];
$tiketVelvet = [];

// Ambil semua data dari tabel_tiket
if ($conn) {
    try {
        $query = "SELECT * FROM tabel_tiket ORDER BY jenis_studio, id_tiket";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Looping data dan lakukan instansiasi dinamis berdasarkan jenis_studio
        foreach ($rows as $row) {
            // Pengecekan kondisi jenis_studio dan instansiasi ke kelas yang sesuai
            switch (strtolower($row['jenis_studio'])) {
                case 'regular':
                    // Instansiasi objek TiketRegular dengan data dari database
                    $tiketRegular[] = new TiketRegular($row);
                    break;
                case 'imax':
                    // Instansiasi objek TiketIMAX dengan data dari database
                    $tiketIMAX[] = new TiketIMAX($row);
                    break;
                case 'velvet':
                    // Instansiasi objek TiketVelvet dengan data dari database
                    $tiketVelvet[] = new TiketVelvet($row);
                    break;
            }
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Tiket & Fasilitas Studio Bioskop</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .page-title {
            color: white;
            font-weight: bold;
            text-align: center;
            margin-bottom: 40px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        .section-container {
            margin-bottom: 40px;
        }
        .section-title {
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
            padding: 15px;
            border-radius: 8px 8px 0 0;
            font-weight: bold;
            font-size: 1.4rem;
            margin-bottom: 0;
        }
        .section-content {
            background: white;
            border-radius: 0 0 8px 8px;
            padding: 20px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }
        .table-custom {
            margin-bottom: 0;
        }
        .table-custom thead {
            background-color: #f8f9fa;
        }
        .table-custom th {
            border-top: 2px solid #dee2e6;
            font-weight: 600;
            color: #495057;
        }
        .table-custom tbody tr:hover {
            background-color: #f8f9fa;
            transition: background-color 0.2s ease;
        }
        .badge-custom {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
        }
        .badge-regular {
            background-color: #0dcaf0;
            color: white;
        }
        .badge-imax {
            background-color: #ffc107;
            color: white;
        }
        .badge-velvet {
            background-color: #d63384;
            color: white;
        }
        .info-fasilitas {
            font-size: 0.95rem;
            color: #6c757d;
            font-style: italic;
        }
        .harga-total {
            font-weight: bold;
            color: #28a745;
            font-size: 1.1rem;
        }
        .empty-message {
            text-align: center;
            color: #6c757d;
            padding: 20px;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Judul Halaman -->
        <h1 class="page-title">🎬 Sistem Manajemen Tiket & Fasilitas Studio Bioskop</h1>

        <!-- Section Studio Regular -->
        <div class="section-container">
            <div class="section-title">
                🎥 Studio Regular
            </div>
            <div class="section-content">
                <?php if (count($tiketRegular) > 0): ?>
                    <table class="table table-custom table-hover">
                        <thead>
                            <tr>
                                <th>ID Tiket</th>
                                <th>Nama Film</th>
                                <th>Jadwal Tayang</th>
                                <th>Jumlah Kursi</th>
                                <th>Harga Dasar</th>
                                <th>Fasilitas</th>
                                <th>Total Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tiketRegular as $tiket): ?>
                                <tr>
                                    <td>
                                        <span class="badge badge-custom badge-regular">
                                            #<?php echo htmlspecialchars($tiket->getId()); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($tiket->getNamaFilm()); ?></td>
                                    <td><?php echo htmlspecialchars($tiket->getJadwal()); ?></td>
                                    <td class="text-center"><?php echo htmlspecialchars($tiket->getJumlahKursi()); ?></td>
                                    <td>Rp<?php echo number_format($tiket->getHargaDasar(), 0, ',', '.'); ?></td>
                                    <td class="info-fasilitas">
                                        <!-- Polimorfisme: Memanggil method tampilkanInfoFasilitas() dari objek TiketRegular -->
                                        <?php echo htmlspecialchars($tiket->tampilkanInfoFasilitas()); ?>
                                    </td>
                                    <td class="harga-total">
                                        <!-- Polimorfisme: Memanggil method hitungTotalHarga() dari objek TiketRegular -->
                                        Rp<?php echo number_format($tiket->hitungTotalHarga(), 0, ',', '.'); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-message">Tidak ada data tiket Studio Regular</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Section Studio IMAX -->
        <div class="section-container">
            <div class="section-title">
                🎞️ Studio IMAX
            </div>
            <div class="section-content">
                <?php if (count($tiketIMAX) > 0): ?>
                    <table class="table table-custom table-hover">
                        <thead>
                            <tr>
                                <th>ID Tiket</th>
                                <th>Nama Film</th>
                                <th>Jadwal Tayang</th>
                                <th>Jumlah Kursi</th>
                                <th>Harga Dasar</th>
                                <th>Teknologi 3D & Efek</th>
                                <th>Total Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tiketIMAX as $tiket): ?>
                                <tr>
                                    <td>
                                        <span class="badge badge-custom badge-imax">
                                            #<?php echo htmlspecialchars($tiket->getId()); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($tiket->getNamaFilm()); ?></td>
                                    <td><?php echo htmlspecialchars($tiket->getJadwal()); ?></td>
                                    <td class="text-center"><?php echo htmlspecialchars($tiket->getJumlahKursi()); ?></td>
                                    <td>Rp<?php echo number_format($tiket->getHargaDasar(), 0, ',', '.'); ?></td>
                                    <td class="info-fasilitas">
                                        <!-- Polimorfisme: Memanggil method tampilkanInfoFasilitas() dari objek TiketIMAX -->
                                        <?php echo htmlspecialchars($tiket->tampilkanInfoFasilitas()); ?>
                                    </td>
                                    <td class="harga-total">
                                        <!-- Polimorfisme: Memanggil method hitungTotalHarga() dari objek TiketIMAX (+ Rp35.000 biaya teknologi) -->
                                        Rp<?php echo number_format($tiket->hitungTotalHarga(), 0, ',', '.'); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-message">Tidak ada data tiket Studio IMAX</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Section Studio Velvet -->
        <div class="section-container">
            <div class="section-title">
                👑 Studio Velvet
            </div>
            <div class="section-content">
                <?php if (count($tiketVelvet) > 0): ?>
                    <table class="table table-custom table-hover">
                        <thead>
                            <tr>
                                <th>ID Tiket</th>
                                <th>Nama Film</th>
                                <th>Jadwal Tayang</th>
                                <th>Jumlah Kursi</th>
                                <th>Harga Dasar</th>
                                <th>Layanan Premium</th>
                                <th>Total Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tiketVelvet as $tiket): ?>
                                <tr>
                                    <td>
                                        <span class="badge badge-custom badge-velvet">
                                            #<?php echo htmlspecialchars($tiket->getId()); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($tiket->getNamaFilm()); ?></td>
                                    <td><?php echo htmlspecialchars($tiket->getJadwal()); ?></td>
                                    <td class="text-center"><?php echo htmlspecialchars($tiket->getJumlahKursi()); ?></td>
                                    <td>Rp<?php echo number_format($tiket->getHargaDasar(), 0, ',', '.'); ?></td>
                                    <td class="info-fasilitas">
                                        <!-- Polimorfisme: Memanggil method tampilkanInfoFasilitas() dari objek TiketVelvet -->
                                        <?php echo htmlspecialchars($tiket->tampilkanInfoFasilitas()); ?>
                                    </td>
                                    <td class="harga-total">
                                        <!-- Polimorfisme: Memanggil method hitungTotalHarga() dari objek TiketVelvet (× 1.50 surcharge premium) -->
                                        Rp<?php echo number_format($tiket->hitungTotalHarga(), 0, ',', '.'); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-message">Tidak ada data tiket Studio Velvet</div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
