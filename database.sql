-- =========================================================
-- Database: db_saw_juara
-- Sistem Pengambilan Keputusan Pemilihan Juara Umum
-- Menggunakan Metode SAW (Simple Additive Weighting)
-- =========================================================

CREATE DATABASE IF NOT EXISTS db_saw_juara;
USE db_saw_juara;

-- Tabel Kriteria
CREATE TABLE IF NOT EXISTS kriteria (
    id_kriteria INT AUTO_INCREMENT PRIMARY KEY,
    nama_kriteria VARCHAR(100) NOT NULL,
    bobot DECIMAL(5,2) NOT NULL,
    jenis ENUM('Benefit','Cost') NOT NULL
) ENGINE=InnoDB;

-- Tabel Alternatif (Peserta)
CREATE TABLE IF NOT EXISTS alternatif (
    id_alternatif INT AUTO_INCREMENT PRIMARY KEY,
    nama_alternatif VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Tabel Penilaian (Nilai setiap alternatif pada setiap kriteria)
CREATE TABLE IF NOT EXISTS penilaian (
    id_penilaian INT AUTO_INCREMENT PRIMARY KEY,
    id_alternatif INT NOT NULL,
    id_kriteria INT NOT NULL,
    nilai DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_alternatif) REFERENCES alternatif(id_alternatif) ON DELETE CASCADE,
    FOREIGN KEY (id_kriteria) REFERENCES kriteria(id_kriteria) ON DELETE CASCADE,
    UNIQUE KEY unik_nilai (id_alternatif, id_kriteria)
) ENGINE=InnoDB;

-- Tabel Hasil (menyimpan hasil akhir perhitungan SAW & ranking)
CREATE TABLE IF NOT EXISTS hasil (
    id_hasil INT AUTO_INCREMENT PRIMARY KEY,
    id_alternatif INT NOT NULL,
    nilai_preferensi DECIMAL(10,4) NOT NULL,
    ranking INT NOT NULL,
    FOREIGN KEY (id_alternatif) REFERENCES alternatif(id_alternatif) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =========================================================
-- Data contoh (opsional, boleh dihapus / diganti dengan data asli)
-- Kasus: Pemilihan Juara Umum antar kelas VII-A s.d. VII-E
-- =========================================================

-- ---------------------------------------------------------
-- 1. DATA KRITERIA
-- ---------------------------------------------------------
INSERT INTO kriteria (nama_kriteria, bobot, jenis) VALUES
('Nilai Akademik', 0.30, 'Benefit'),
('Nilai Non-Akademik', 0.25, 'Benefit'),
('Kedisiplinan', 0.25, 'Benefit'),
('Jumlah Pelanggaran', 0.20, 'Cost');
-- Total bobot = 0.30 + 0.25 + 0.25 + 0.20 = 1.00

-- ---------------------------------------------------------
-- 2. DATA ALTERNATIF (Peserta / Kelas)
-- ---------------------------------------------------------
INSERT INTO alternatif (nama_alternatif) VALUES
('Kelas VII-A'),
('Kelas VII-B'),
('Kelas VII-C'),
('Kelas VII-D'),
('Kelas VII-E');

-- ---------------------------------------------------------
-- 3. DATA PENILAIAN (nilai tiap alternatif pada tiap kriteria)
-- Urutan kriteria: 1=Nilai Akademik, 2=Nilai Non-Akademik,
--                  3=Kedisiplinan, 4=Jumlah Pelanggaran
-- ---------------------------------------------------------
INSERT INTO penilaian (id_alternatif, id_kriteria, nilai) VALUES
(1, 1, 85), (1, 2, 80), (1, 3, 90), (1, 4, 2),
(2, 1, 78), (2, 2, 88), (2, 3, 85), (2, 4, 1),
(3, 1, 90), (3, 2, 75), (3, 3, 80), (3, 4, 3),
(4, 1, 82), (4, 2, 84), (4, 3, 88), (4, 4, 0),
(5, 1, 75), (5, 2, 70), (5, 3, 78), (5, 4, 4);

-- ---------------------------------------------------------
-- 4. HASIL PERHITUNGAN SAW & RANKING
-- (Dihasilkan otomatis oleh perhitungan.php dari data di atas,
--  disertakan di sini agar menu "Hasil Ranking" langsung terisi
--  begitu database ini diimpor. Boleh dihapus/dihitung ulang
--  kapan saja lewat menu "Perhitungan SAW".)
-- ---------------------------------------------------------
INSERT INTO hasil (id_alternatif, nilai_preferensi, ranking) VALUES
(1, 0.7606, 1),
(4, 0.7564, 2),
(2, 0.7461, 3),
(3, 0.7353, 4),
(5, 0.6655, 5);
