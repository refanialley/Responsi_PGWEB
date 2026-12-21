<?php
require_once 'koneksi.php';

// Statistik keseluruhan (tanpa kolom kapasitas)
$qTotal = mysqli_query($conn, "SELECT COUNT(*) AS total FROM lokasi_pengungsian");
$stat = mysqli_fetch_assoc($qTotal);

$qSiap = mysqli_query($conn, "SELECT COUNT(*) AS siap FROM lokasi_pengungsian WHERE status = 'Siap Pakai'");
$statSiap = mysqli_fetch_assoc($qSiap);

$qBarak = mysqli_query($conn, "SELECT COUNT(*) AS jml_barak FROM lokasi_pengungsian WHERE kategori = 'Barak Pengungsian'");
$statBarak = mysqli_fetch_assoc($qBarak);

// Statistik per Kabupaten/Kota
$qWilayah = mysqli_query($conn, "SELECT kabupaten_kota, COUNT(*) AS jumlah FROM lokasi_pengungsian GROUP BY kabupaten_kota ORDER BY jumlah DESC");
$wilayahList = [];
while ($row = mysqli_fetch_assoc($qWilayah)) {
    $wilayahList[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAGA DIY — Deteksi Lokasi Pengungsian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --siaga-orange: #ea580c;
            --siaga-orange-dark: #c2410c;
            --siaga-amber: #f59e0b;
            --siaga-yellow: #fbbf24;
            --siaga-cream: #fffaf2;
            --siaga-ink: #2b1d12;
        }
        body {
            background-color: var(--siaga-cream);
            color: var(--siaga-ink);
        }
        .navbar-siaga {
            background-color: #2b1d12;
        }
        .navbar-siaga .nav-link {
            color: rgba(255, 248, 235, 0.8);
            font-weight: 500;
            transition: color 0.2s ease;
        }
        .navbar-siaga .nav-link:hover,
        .navbar-siaga .nav-link.active {
            color: var(--siaga-yellow);
        }
        .hero-section {
            position: relative;
            background:
                linear-gradient(rgba(30, 20, 12, 0.62), rgba(30, 20, 12, 0.62)),
                url('assets/hero-bnpb.jpg') center center / cover no-repeat;
            color: #ffffff;
            padding: 5.5rem 0 4.5rem;
            overflow: hidden;
        }
        .photo-credit {
            position: absolute;
            right: 16px;
            bottom: 10px;
            font-size: 11px;
            color: rgba(255, 255, 255, 0.78);
            background: rgba(0, 0, 0, 0.35);
            padding: 3px 9px;
            border-radius: 6px;
        }
        .photo-credit a {
            color: #fde68a;
            text-decoration: underline;
        }
        .btn-siaga-primary {
            background-color: #f59e0b;
            border: none;
            color: #2b1d12;
            font-weight: 700;
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
        }
        .btn-siaga-primary:hover {
            background-color: #d97706;
            color: #ffffff;
        }
        .stat-card {
            border: 1px solid #fde68a;
            border-radius: 16px;
            background-color: #ffffff;
            box-shadow: 0 8px 24px rgba(194, 65, 12, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(194, 65, 12, 0.12);
        }
        .icon-box-orange {
            background: #ffedd5;
            color: #ea580c;
        }
        .icon-box-amber {
            background: #fef3c7;
            color: #d97706;
        }
        .icon-box-yellow {
            background: #fef9c3;
            color: #ca8a04;
        }
        .badge-siaga-count {
            background-color: #d97706;
            color: #ffffff;
            min-width: 32px;
        }
        .info-pill {
            background: #fff7ed;
            border-left: 4px solid #f59e0b;
            border-radius: 8px;
            padding: 0.75rem 1rem;
        }
        .footer-siaga {
            background: #2b1d12;
            color: #fde68a;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-siaga sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
            <i class="bi bi-shield-fill-check text-warning me-2 fs-5"></i>
            <span>SIAGA DIY</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto gap-lg-1">
                <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="peta.php">Peta Interaktif</a></li>
                <li class="nav-item"><a class="nav-link" href="tabel.php">Data Pengungsian</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero-section">
    <div class="container position-relative">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">Deteksi Lokasi Pengungsian</h1>
                <p class="lead mb-4" style="color: rgba(255, 250, 240, 0.94); max-width: 640px;">
                    Temukan barak pengungsian, titik kumpul evakuasi, dan posko BPBD terdekat di Daerah Istimewa Yogyakarta secara cepat untuk mendukung kesiapsiagaan bencana.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="peta.php" class="btn btn-siaga-primary btn-lg px-4">
                        <i class="bi bi-geo-alt-fill me-2"></i>Buka Peta Interaktif
                    </a>
                    <a href="tabel.php" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-table me-2"></i>Lihat Data Tabel
                    </a>
                </div>
            </div>
            <div class="col-lg-4 text-center d-none d-lg-block">
                <div class="p-4 rounded-4 border border-warning border-opacity-50" style="background: rgba(43, 29, 18, 0.48); backdrop-filter: blur(4px);">
                    <i class="bi bi-compass-fill text-warning" style="font-size: 3.75rem;"></i>
                    <h5 class="mt-3 mb-1 fw-bold">Cakupan 5 Wilayah DIY</h5>
                    <p class="small mb-0 text-white-50">Kota Yogyakarta, Sleman, Bantul, Kulon Progo, dan Gunungkidul</p>
                </div>
            </div>
        </div>
    </div>
    <div class="photo-credit">
        Foto: <a href="https://www.bnpb.go.id/berita/kepala-bnpb-pastikan-kebutuhan-pengungsi-gempa-m-77-flores-di-manggarai-terpenuhi" target="_blank" rel="noopener noreferrer">BNPB (bnpb.go.id)</a>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <!-- Kartu Statistik Ringkas -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card stat-card p-4 h-100">
                    <div class="d-flex align-items-center">
                        <div class="icon-box-orange rounded-3 p-3 me-3">
                            <i class="bi bi-geo-fill fs-2"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Total Lokasi Terdata</div>
                            <h2 class="fw-bold mb-0"><?= (int)$stat['total'] ?> Titik</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card p-4 h-100">
                    <div class="d-flex align-items-center">
                        <div class="icon-box-amber rounded-3 p-3 me-3">
                            <i class="bi bi-check-circle-fill fs-2"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Lokasi Siap Pakai</div>
                            <h2 class="fw-bold mb-0"><?= (int)$statSiap['siap'] ?> Titik</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card p-4 h-100">
                    <div class="d-flex align-items-center">
                        <div class="icon-box-yellow rounded-3 p-3 me-3">
                            <i class="bi bi-house-heart-fill fs-2"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Barak Pengungsian</div>
                            <h2 class="fw-bold mb-0"><?= (int)$statBarak['jml_barak'] ?> Titik</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris Tabel Sebaran & Panduan Kesiapsiagaan -->
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card stat-card p-4 h-100">
                    <h5 class="fw-bold mb-3" style="color: var(--siaga-orange-dark);">
                        <i class="bi bi-bar-chart-fill me-2 text-warning"></i>Sebaran per Kabupaten/Kota
                    </h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background-color: #fff7ed;">
                                <tr>
                                    <th>Wilayah</th>
                                    <th class="text-end">Jumlah Lokasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($wilayahList as $w): ?>
                                <tr>
                                    <td class="fw-medium"><?= htmlspecialchars($w['kabupaten_kota']) ?></td>
                                    <td class="text-end">
                                        <span class="badge badge-siaga-count rounded-pill px-3 py-2"><?= (int)$w['jumlah'] ?> Titik</span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card stat-card p-4 h-100">
                    <h5 class="fw-bold mb-3" style="color: var(--siaga-orange-dark);">
                        <i class="bi bi-exclamation-triangle-fill me-2 text-warning"></i>Panduan Jenis Lokasi Evakuasi
                    </h5>
                    <div class="d-flex flex-column gap-3">
                        <div class="info-pill">
                            <div class="fw-bold mb-1">Titik Kumpul</div>
                            <div class="small text-muted">Area terbuka sementara (lapangan atau alun-alun) untuk berkumpul segera setelah bencana guna memastikan keselamatan dan pendataan awal.</div>
                        </div>
                        <div class="info-pill" style="border-left-color: #ea580c;">
                            <div class="fw-bold mb-1">Barak Pengungsian</div>
                            <div class="small text-muted">Fasilitas permanen atau semi-permanen untuk menampung warga dalam jangka waktu lebih lama lengkap dengan kebutuhan dasar darurat.</div>
                        </div>
                        <div class="info-pill" style="border-left-color: #d97706;">
                            <div class="fw-bold mb-1">Posko BPBD</div>
                            <div class="small text-muted">Pusat koordinasi informasi, logistik, dan penanganan darurat bencana di tingkat kabupaten/kota.</div>
                        </div>
                        <div class="small text-muted pt-1">
                            <i class="bi bi-telephone-fill text-danger me-1"></i>
                            <strong>Layanan Darurat:</strong> Hubungi <strong>112</strong> (Darurat Terpadu) atau <strong>117</strong> (Call Center BNPB) dalam kondisi mendesak.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="footer-siaga py-3 mt-4">
    <div class="container text-center small">
        SIAGA DIY &copy; 2026 &bull; Sistem Informasi Geospasial Pengungsian DIY
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
