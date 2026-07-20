-- ==========================================
-- SCRIPT DATABASE UAS: db_bioskop
-- DOSEN: Anjeng Puspita Ningrum, S.Kom
-- ==========================================

CREATE DATABASE IF NOT EXISTS db_bioskop;
USE db_bioskop;

-- 1. Membuat Tabel Film
CREATE TABLE IF NOT EXISTS film (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    genre VARCHAR(100) NOT NULL,
    durasi INT NOT NULL, -- Durasi disimpan dalam hitungan menit
    harga INT NOT NULL,  -- Harga per satu tiket
    poster VARCHAR(255) NOT NULL, -- Nama file gambar (misal: avengers.jpg)
    sinopsis TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Membuat Tabel Reservasi
CREATE TABLE IF NOT EXISTS reservasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pemesan VARCHAR(255) NOT NULL,
    no_telepon VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    film_id INT NOT NULL,
    jadwal_tayang VARCHAR(50) NOT NULL,
    jumlah_tiket INT NOT NULL,
    total_pembayaran INT NOT NULL,
    FOREIGN KEY (film_id) REFERENCES film(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Memasukkan Data Contoh (Daftar Film Awal)
INSERT INTO film (judul, genre, durasi, harga, poster, sinopsis) VALUES
('Avengers: Endgame', 'Action, Sci-Fi', 181, 50000, 'avengers.jpg', 'Setelah peristiwa menghancurkan di Infinity War, alam semesta hancur. Dengan bantuan sekutu yang tersisa, Avengers berkumpul sekali lagi untuk memulihkan tindakan Thanos.'),
('KKN di Desa Penari', 'Horror, Mystery', 130, 45000, 'kkn.jpg', 'Enam mahasiswa yang melaksanakan KKN di sebuah desa terpencil harus menghadapi serangkaian kejadian mistis akibat melanggar aturan adat setempat.'),
('Inception', 'Sci-Fi, Thriller', 148, 40000, 'inception.jpg', 'Seorang pencuri yang mencuri rahasia perusahaan melalui penggunaan teknologi berbagi mimpi, diberikan tugas terbalik untuk menanamkan ide ke dalam pikiran seorang CEO.');