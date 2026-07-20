<?php 
// 1. Hubungkan dengan file koneksi database
include 'koneksi.php';

// 2. Inisialisasi variabel untuk fitur pencarian
$search = "";
$query = "SELECT * FROM film";

// 3. Logika pencarian jika form pencarian disubmit
if (isset($_GET['cari']) && $_GET['cari'] != "") {
    $search = mysqli_real_escape_string($koneksi, $_GET['cari']);
    // Mencari film berdasarkan judul film
    $query = "SELECT * FROM film WHERE judul LIKE '%$search%'";
}

$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineTech - Tiket Bioskop Online</title>
    <!-- Bootstrap 5 CSS -->
     <!-- Hapus tag link Bootstrap lama, ganti dengan ini -->
<link rel="stylesheet" href="assets/css/style.css">
    <style>
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?q=80&w=1920') no-repeat center center;
            background-size: cover;
            color: white;
            padding: 80px 0;
        }
        .card-img-top {
            height: 380px;
            object-fit: cover;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
        }
        .film-card {
            transition: transform 0.2s;
            border: none;
        }
        .film-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <!-- 1.a Navbar atau Sidebar[cite: 1] -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning fs-3" href="index.php">🎬 CineTech</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active fw-semibold" href="index.php">Beranda</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- 1.b Hero Section[cite: 1] -->
    <div class="hero-section text-center mb-5 shadow">
        <div class="container">
            <h1 class="display-4 fw-bold text-warning">CineTech Reservasi</h1>
            <p class="lead fs-4">Temukan film favoritmu dan lakukan pemesanan tiket dengan lebih mudah, cepat, tanpa antre!</p>
        </div>
    </div>

    <div class="container flex-grow-1">
        <!-- 1.d Form Pencarian Judul Film[cite: 1] -->
        <div class="row justify-content-center mb-5">
            <div class="col-md-7">
                <form action="index.php" method="GET" class="d-flex shadow-sm rounded">
                    <input class="form-control form-control-lg me-0 border-end-0 rounded-start rounded-0" 
                           type="search" 
                           name="cari" 
                           placeholder="Cari judul film yang ingin Anda tonton..." 
                           value="<?= htmlspecialchars($search); ?>"
                           aria-label="Search">
                    <button class="btn btn-warning btn-lg text-dark fw-bold rounded-end rounded-0 px-4" type="submit">Cari</button>
                </form>
                <?php if ($search != ""): ?>
                    <div class="text-muted mt-2 small">
                        Menampilkan hasil pencarian untuk: <strong>"<?= htmlspecialchars($search); ?>"</strong> 
                        <a href="index.php" class="text-danger ms-2 text-decoration-none">❌ Reset</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- 1.c Tampilan Daftar Film Menggunakan Card[cite: 1] -->
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
            <h3 class="fw-bold text-dark m-0">🍿 Sedang Tayang di Bioskop</h3>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm film-card">
                            <!-- Poster Film[cite: 1] -->
                            <img src="assets/img/<?= htmlspecialchars($row['poster']); ?>" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($row['judul']); ?>" 
                                 onerror="this.src='https://via.placeholder.com/350x500?text=Poster+Not+Found'">
                            
                            <div class="card-body d-flex flex-column">
                                <!-- Judul Film[cite: 1] -->
                                <h5 class="card-title fw-bold text-dark text-truncate mb-2" title="<?= htmlspecialchars($row['judul']); ?>">
                                    <?= htmlspecialchars($row['judul']); ?>
                                </h5>
                                
                                <!-- Genre, Durasi, Harga[cite: 1] -->
                                <p class="card-text text-muted mb-1 small"><strong>Genre:</strong> <?= htmlspecialchars($row['genre']); ?></p>
                                <p class="card-text text-muted mb-3 small"><strong>Durasi:</strong> <?= htmlspecialchars($row['durasi']); ?> Menit</p>
                                
                                <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                                    <span class="text-danger fw-bold fs-5">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></span>
                                    <!-- Button Lihat Detail[cite: 1] -->
                                    <a href="detail.php?id=<?= $row['id']; ?>" class="btn btn-outline-dark fw-semibold btn-sm px-3">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <!-- Kondisi jika pencarian film kosong -->
                <div class="col-12 text-center py-5">
                    <div class="alert alert-warning d-inline-block px-5 shadow-sm" role="alert">
                        🎥 Maaf, film dengan judul yang Anda cari tidak ditemukan.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer Sederhana -->
    <footer class="text-center py-3 bg-dark text-white mt-5">
        <p class="mb-0">&copy; 2026 STTI NIIT - UAS Perancangan & Pemrograman Web</p>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>