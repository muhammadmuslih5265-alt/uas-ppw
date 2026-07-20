<?php 
// 1. Hubungkan dengan file koneksi database
include 'koneksi.php';

// 2. Validasi parameter ID film yang dikirim dari halaman utama
if (!isset($_GET['id']) || $_GET['id'] == "") {
    header("Location: index.php");
    exit;
}

// 3. Mengamankan input ID dari SQL Injection
$id = mysqli_real_escape_string($koneksi, $_GET['id']);

// 4. Mengambil data film yang sesuai dari database[cite: 1]
$query = "SELECT * FROM film WHERE id = '$id'";
$result = mysqli_query($koneksi, $query);
$film = mysqli_fetch_assoc($result);

// 5. Jika film tidak ditemukan di database, kembalikan ke beranda[cite: 1]
if (!$film) {
    echo "<script>alert('Film tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($film['judul']); ?> - Detail Film</title>
    <!-- Bootstrap 5 CSS -->
     <!-- Hapus tag link Bootstrap lama, ganti dengan ini -->
<link rel="stylesheet" href="assets/css/style.css">
    <style>
        .poster-detail {
            width: 100%;
            height: auto;
            max-height: 500px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <!-- Navbar / Sidebar[cite: 1] -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="index.php">🎬 CineTech</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-collapse navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Beranda</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Detail Film[cite: 1] -->
    <div class="container my-5 flex-grow-1">
        <!-- Tombol Kembali ke Halaman Utama -->
        <a href="index.php" class="btn btn-outline-secondary mb-4">&larr; Kembali ke Beranda</a>

        <div class="card shadow-sm border-0 rounded p-4 bg-white">
            <div class="row g-4">
                <!-- Kolom Kiri: Poster Film[cite: 1] -->
                <div class="col-md-4 text-center">
                    <img src="assets/img/<?= htmlspecialchars($film['poster']); ?>" 
                         class="img-fluid shadow-lg poster-detail" 
                         alt="<?= htmlspecialchars($film['judul']); ?>" 
                         onerror="this.src='https://via.placeholder.com/350x500?text=Poster+Tidak+Ada'">
                </div>

                <!-- Kolom Kanan: Informasi Detail Film[cite: 1] -->
                <div class="col-md-8 d-flex flex-column justify-content-between">
                    <div>
                        <h2 class="fw-bold text-dark mb-1"><?= htmlspecialchars($film['judul']); ?></h2>
                        <span class="badge bg-secondary mb-4 py-2 px-3 fs-6"><?= htmlspecialchars($film['genre']); ?></span>
                        
                        <div class="table-responsive">
                            <table class="table table-borderless fs-5">
                                <tbody>
                                    <tr>
                                        <td width="180" class="text-muted ps-0">⏳ Durasi</td>
                                        <td class="fw-semibold">: <?= htmlspecialchars($film['durasi']); ?> Menit</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted ps-0">💵 Harga Tiket</td>
                                        <td class="fw-bold text-danger">: Rp <?= number_format($film['harga'], 0, ',', '.'); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <hr class="my-4">

                        <h5 class="fw-bold text-dark mb-2">Sinopsis</h5>
                        <p class="text-muted lh-lg" style="text-align: justify;">
                            <?= nl2br(htmlspecialchars($film['sinopsis'])); ?>
                        </p>
                    </div>

                    <!-- Tombol Menuju Halaman Reservasi[cite: 1] -->
                    <div class="mt-4">
                        <a href="reservasi.php?id=<?= $film['id']; ?>" class="btn btn-warning btn-lg fw-bold w-100 text-dark py-3 shadow">
                            🎟️ Pesan Tiket Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Sederhana[cite: 1] -->
    <footer class="text-center py-3 bg-dark text-white mt-auto">
        <p class="mb-0">&copy; 2026 STTI NIIT - UAS Perancangan & Pemrograman Web</p>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>