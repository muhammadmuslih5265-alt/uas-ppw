<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
// 1. Hubungkan dengan berkas koneksi database
include 'koneksi.php';

// 2. Validasi apakah ada parameter ID film yang dikirim
if (!isset($_GET['id']) || $_GET['id'] == "") {
    header("Location: index.php");
    exit;
}

$film_id = mysqli_real_escape_string($koneksi, $_GET['id']);

// 3. Ambil data film yang dipilih untuk ditampilkan di form[cite: 1]
$query = "SELECT * FROM film WHERE id = '$film_id'";
$result = mysqli_query($koneksi, $query);
$film = mysqli_fetch_assoc($result);

// Jika film tidak ditemukan, lempar kembali ke index
if (!$film) {
    echo "<script>alert('Film tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// 4. Proses ketika pengguna menekan Button Pemesanan (Submit Form)[cite: 1]
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_pemesan   = mysqli_real_escape_string($koneksi, $_POST['nama_pemesan']);
    $no_telepon     = mysqli_real_escape_string($koneksi, $_POST['no_telepon']);
    $email          = mysqli_real_escape_string($koneksi, $_POST['email']);
    $jadwal_tayang  = mysqli_real_escape_string($koneksi, $_POST['jadwal_tayang']);
    $jumlah_tiket   = intval($_POST['jumlah_tiket']);
    
    // Sistem menghitung Total Pembayaran otomatis (Harga Film x Jumlah Tiket)[cite: 1]
    $total_pembayaran = $film['harga'] * $jumlah_tiket;

    // Simpan data pemesanan ke tabel reservasi
    $insert_query = "INSERT INTO reservasi (nama_pemesan, no_telepon, email, film_id, jadwal_tayang, jumlah_tiket, total_pembayaran) 
                     VALUES ('$nama_pemesan', '$no_telepon', '$email', '$film_id', '$jadwal_tayang', '$jumlah_tiket', '$total_pembayaran')";
    
    if (mysqli_query($koneksi, $insert_query)) {
        // Ambil ID reservasi yang baru saja dibuat
        $id_reservasi = mysqli_insert_id($koneksi);
        // Arahkan ke Halaman Konfirmasi dengan membawa ID reservasi[cite: 1]
        header("Location: konfirmasi.php?id=$id_reservasi");
        exit;
    } else {
        echo "<script>alert('Gagal memproses transaksi reservasi! Silakan coba lagi.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Tiket - <?= htmlspecialchars($film['judul']); ?></title>
    <!-- Bootstrap 5 CSS -->
     <!-- Hapus tag link Bootstrap lama, ganti dengan ini -->
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <!-- Navbar[cite: 1] -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="index.php">🎬 CineTech</a>
        </div>
    </nav>

    <!-- Formulir Reservasi Tiket[cite: 1] -->
    <div class="container my-5 flex-grow-1">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <a href="detail.php?id=<?= $film['id']; ?>" class="btn btn-outline-secondary btn-sm mb-3">&larr; Batal</a>
                
                <div class="card shadow-sm border-0 rounded p-4 bg-white">
                    <h3 class="fw-bold text-dark text-center mb-1">Formulir Reservasi Tiket</h3>[cite: 1]
                    <p class="text-muted text-center small mb-4">Isi data diri Anda untuk melakukan pemesanan tiket online.</p>
                    <hr>

                    <form action="" method="POST" id="formReservasi">
                        <!-- Informasi Film Terpilih (Read-Only)[cite: 1] -->
                        <div class="mb-3 bg-light p-3 rounded border">
                            <label class="form-label text-muted small fw-bold mb-1">Film Pilihan</label>
                            <h5 class="fw-bold text-primary mb-1"><?= htmlspecialchars($film['judul']); ?></h5>[cite: 1]
                            <p class="text-danger fw-bold m-0 small" id="hargaTiket" data-harga="<?= $film['harga']; ?>">
                                Harga: Rp <?= number_format($film['harga'], 0, ',', '.'); ?> / tiket
                            </p>
                        </div>

                        <!-- 3. Field Formulir Input[cite: 1] -->
                        <div class="mb-3">
                            <label for="nama_pemesan" class="form-label fw-semibold">Nama Pemesan</label>[cite: 1]
                            <input type="text" class="form-control" id="nama_pemesan" name="nama_pemesan" placeholder="Nama Lengkap Anda" required>
                        </div>

                        <div class="mb-3">
                            <label for="no_telepon" class="form-label fw-semibold">Nomor Telepon</label>[cite: 1]
                            <input type="tel" class="form-control" id="no_telepon" name="no_telepon" placeholder="Contoh: 08123456789" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>[cite: 1]
                            <input type="email" class="form-control" id="email" name="email" placeholder="nama@email.com" required>
                        </div>

                        <div class="mb-3">
                            <label for="jadwal_tayang" class="form-label fw-semibold">Jadwal Tayang</label>[cite: 1]
                            <select class="form-select" id="jadwal_tayang" name="jadwal_tayang" required>
                                <option value="" disabled selected>-- Pilih Jadwal Jam Tayang --</option>
                                <option value="Senin - 13:00 WIB">Senin - 13:00 WIB</option>
                                <option value="Senin - 16:15 WIB">Senin - 16:15 WIB</option>
                                <option value="Senin - 19:00 WIB">Senin - 19:00 WIB</option>
                                <option value="Senin - 21:30 WIB">Senin - 21:30 WIB</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="jumlah_tiket" class="form-label fw-semibold">Jumlah Tiket</label>[cite: 1]
                            <input type="number" class="form-control" id="jumlah_tiket" name="jumlah_tiket" min="1" max="10" placeholder="0" required>
                        </div>

                        <!-- Tampilan Estimasi Total Realtime (Menggunakan JavaScript Sederhana) -->
                        <div class="alert alert-secondary d-flex justify-content-between align-items-center py-2 px-3 mb-4">
                            <span class="small fw-semibold text-muted">Estimasi Pembayaran:</span>
                            <span class="fw-bold text-dark fs-5" id="totalRealtime">Rp 0</span>
                        </div>

                        <!-- 3. Button Pemesanan[cite: 1] -->
                        <button type="submit" class="btn btn-success btn-lg w-100 fw-bold py-2 shadow-sm">
                            🎟️ Konfirmasi & Proses Tiket
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- Footer[cite: 1] -->
    <footer class="text-center py-3 bg-dark text-white mt-auto">
        <p class="mb-0">&copy; 2026 STTI NIIT - UAS Perancangan & Pemrograman Web</p>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- JavaScript Pendukung untuk Kalkulasi Realtime di Tampilan Sebelum Dikirim -->
    <script>
        const inputTiket = document.getElementById('jumlah_tiket');
        const elementTotal = document.getElementById('totalRealtime');
        const hargaSatuan = parseInt(document.getElementById('hargaTiket').getAttribute('data-harga'));

        inputTiket.addEventListener('input', function() {
            const jumlah = parseInt(this.value) || 0;
            const total = jumlah * hargaSatuan;
            
            // Format Rupiah standar
            elementTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
        });
    </script>
</body>
</html>