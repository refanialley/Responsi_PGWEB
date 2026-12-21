CREATE DATABASE IF NOT EXISTS db_siaga_diy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_siaga_diy;

DROP TABLE IF EXISTS lokasi_pengungsian;

CREATE TABLE lokasi_pengungsian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lokasi VARCHAR(150) NOT NULL,
    kategori ENUM('Barak Pengungsian', 'Titik Kumpul', 'Posko BPBD') NOT NULL,
    kabupaten_kota ENUM('Kota Yogyakarta', 'Sleman', 'Bantul', 'Kulon Progo', 'Gunungkidul') NOT NULL,
    alamat VARCHAR(255) NOT NULL,
    status ENUM('Siap Pakai', 'Penuh', 'Perbaikan') DEFAULT 'Siap Pakai',
    latitude DECIMAL(10, 7) NOT NULL,
    longitude DECIMAL(10, 7) NOT NULL
);

INSERT INTO lokasi_pengungsian (nama_lokasi, kategori, kabupaten_kota, alamat, status, latitude, longitude) VALUES
('Alun-Alun Utara Yogyakarta', 'Titik Kumpul', 'Kota Yogyakarta', 'Jl. Alun-Alun Utara, Gondomanan, Kota Yogyakarta', 'Siap Pakai', -7.8039000, 110.3644000),
('Stadion Mandala Krida', 'Titik Kumpul', 'Kota Yogyakarta', 'Jl. Kemuning, Semaki, Umbulharjo, Kota Yogyakarta', 'Siap Pakai', -7.7956000, 110.3845000),
('Posko BPBD Kota Yogyakarta', 'Posko BPBD', 'Kota Yogyakarta', 'Jl. Kenari No. 14A, Muja Muju, Umbulharjo, Kota Yogyakarta', 'Siap Pakai', -7.7982000, 110.3913000),

('Barak Pengungsian Glagaharjo', 'Barak Pengungsian', 'Sleman', 'Glagaharjo, Cangkringan, Kabupaten Sleman', 'Siap Pakai', -7.6581000, 110.4539000),
('Barak Pengungsian Gayam', 'Barak Pengungsian', 'Sleman', 'Argomulyo, Cangkringan, Kabupaten Sleman', 'Siap Pakai', -7.6695000, 110.4612000),
('Lapangan Denggung Sleman', 'Titik Kumpul', 'Sleman', 'Jl. Magelang KM 10, Tridadi, Kabupaten Sleman', 'Siap Pakai', -7.7197000, 110.3547000),
('Posko Utama BPBD Sleman', 'Posko BPBD', 'Sleman', 'Jl. KRT Pringgodiningrat, Beran, Tridadi, Sleman', 'Siap Pakai', -7.7145000, 110.3568000),

('Lapangan Paseban Bantul', 'Titik Kumpul', 'Bantul', 'Jl. Jend. Sudirman, Bantul, Kabupaten Bantul', 'Siap Pakai', -7.8878000, 110.3289000),
('Stadion Sultan Agung Bantul', 'Barak Pengungsian', 'Bantul', 'Pacar, Timbulharjo, Sewon, Kabupaten Bantul', 'Siap Pakai', -7.8686000, 110.3679000),
('Posko BPBD Kabupaten Bantul', 'Posko BPBD', 'Bantul', 'Jl. Parangtritis KM 10, Sabdodadi, Bantul', 'Siap Pakai', -7.8952000, 110.3354000),

('Alun-Alun Wates', 'Titik Kumpul', 'Kulon Progo', 'Wates, Kabupaten Kulon Progo', 'Siap Pakai', -7.8569000, 110.1602000),
('Stadion Cangkring Wates', 'Barak Pengungsian', 'Kulon Progo', 'Giripeni, Wates, Kabupaten Kulon Progo', 'Siap Pakai', -7.8482000, 110.1538000),
('Posko BPBD Kulon Progo', 'Posko BPBD', 'Kulon Progo', 'Jl. Sugiman, Pengasih, Kabupaten Kulon Progo', 'Siap Pakai', -7.8435000, 110.1651000),

('Alun-Alun Wonosari', 'Titik Kumpul', 'Gunungkidul', 'Jl. Brigjen Katamso, Wonosari, Gunungkidul', 'Siap Pakai', -7.9665000, 110.6024000),
('Stadion Gelora Handayani', 'Barak Pengungsian', 'Gunungkidul', 'Jeruksari, Wonosari, Kabupaten Gunungkidul', 'Siap Pakai', -7.9598000, 110.5945000);
