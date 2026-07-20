<?php 
// 1. Hubungkan dengan file koneksi database
include 'koneksi.php';

// 2. Validasi parameter ID reservasi yang dikirim setelah proses submit
if (!isset($_GET['id']) || $_GET['id'] == "") {
    header("Location: index.php");
    exit;
}

// 3. Mengamankan input ID dari SQL Injection[cite: 1]
$id = mysqli_real_escape_string($koneksi, $_GET['id']);

// 4. Mengambil data reservasi beserta informasi film dengan metode JOIN tabel[cite: 1]
$query = "SELECT r.*, f.judul, f.harga, f.poster FROM reservasi r 
          JOIN film f ON r.film_id = f.id 
          WHERE r.id = '$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

// 5. Jika data reservasi tidak ditemukan di database, kembalikan ke beranda[cite: 1]
if (!$data) {
    echo "<script>alert('Data reservasi tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Konfirmasi Reservasi - CineTech</title>
    <!-- Bootstrap 5 CSS -->
     <!-- Hapus tag link Bootstrap lama, ganti dengan ini -->
<link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .ticket-card {
            border: 2px dashed #ccc;
            border-radius: 12px;
            background-color: #ffffff;
        }
        .ticket-header {
            background-color: #198754;
            color: white;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            padding: 20px;
        }
        /* CSS Tambahan agar tombol tidak ikut tercetak saat struk diprint */
        @media print {
            .d-print-none {
                display: none !important;
            }
            body {
                background-color: #ffffff;
            }
            .ticket-card {
                border: none;
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navbar[cite: 1] -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow d-print-none">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="index.php">🎬 CineTech</a>
        </div>
    </nav>

    <!-- Konten Utama Halaman Konfirmasi[cite: 1] -->
    <div class="container my-5 flex-grow-1">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                
                <!-- Tampilan Struk / Ringkasan Pemesanan[cite: 1] -->
                <div class="card ticket-card shadow-lg">
                    <div class="ticket-header text-center">
                        <h4 class="fw-bold mb-0">🎟️ STRUK RESERVASI TIKET</h4>
                        <small class="text-white-50">CineTech Online Ticketing</small>
                    </div>
                    
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <span class="badge bg-success px-3 py-2 rounded-pill fs-6">Pemesanan Sukses</span>
                            <h5 class="mt-3 text-muted small">Kode Booking: <strong class="text-dark">#CT-00<?= htmlspecialchars($data['id']); ?></strong></h5>
                        </div>
                        
                        <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">DATA PEMESAN</h6>
                        <div class="row mb-2">
                            <div class="col-5 text-muted small">Nama</div>
                            <div class="col-7 fw-semibold text-end"><?= htmlspecialchars($data['nama_pemesan']); ?></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-5 text-muted small">Nomor Telepon</div>
                            <div class="col-7 text-end"><?= htmlspecialchars($data['no_telepon']); ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-5 text-muted small">Email</div>
                            <div class="col-7 text-end text-truncate"><?= htmlspecialchars($data['email']); ?></div>
                        </div>

                        <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">DETAIL TIKET</h6>
                        <div class="row mb-2">
                            <div class="col-5 text-muted small">Judul Film</div>
                            <div class="col-7 fw-bold text-primary text-end"><?= htmlspecialchars($data['judul']); ?></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-5 text-muted small">Jadwal Tayang</div>
                            <div class="col-7 text-end"><?= htmlspecialchars($data['jadwal_tayang']); ?></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-5 text-muted small">Harga Satuan</div>
                            <div class="col-7 text-end">Rp <?= number_format($data['harga'], 0, ',', '.'); ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-5 text-muted small">Jumlah Tiket</div>
                            <div class="col-7 fw-semibold text-end"><?= htmlspecialchars($data['jumlah_tiket']); ?> Tiket</div>
                        </div>

                        <!-- Ringkasan Total Pembayaran[cite: 1] -->
                        <div class="p-3 bg-light rounded border d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark small">TOTAL BAYAR</span>
                            <span class="fw-bold text-danger h4 mb-0">Rp <?= number_format($data['total_pembayaran'], 0, ',', '.'); ?></span>
                        </div>
                        
                        <!-- Navigasi Aksi Ekstra (Disembunyikan saat dicetak) -->
                        <div class="mt-4 d-print-none text-center">
                            <button onclick="window.print()" class="btn btn-outline-success w-100 mb-2 fw-semibold">
                                🖨️ Cetak Struk / Simpan PDF
                            </button>
                            <a href="index.php" class="btn btn-dark w-100 fw-semibold">
                                Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Footer[cite: 1] -->
    <footer class="text-center py-3 bg-dark text-white mt-auto d-print-none">
        <p class="mb-0">&copy; 2026 STTI NIIT - UAS Perancangan & Pemrograman Web</p>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>