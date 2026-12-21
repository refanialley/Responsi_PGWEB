<?php
require_once 'koneksi.php';

$pesan = "";

// Tambah Data (tanpa kapasitas & created_at)
if (isset($_POST['aksi']) && $_POST['aksi'] === 'tambah') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lokasi']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $kab = mysqli_real_escape_string($conn, $_POST['kabupaten_kota']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $lat = (float)$_POST['latitude'];
    $lng = (float)$_POST['longitude'];

    $sql = "INSERT INTO lokasi_pengungsian (nama_lokasi, kategori, kabupaten_kota, alamat, status, latitude, longitude)
            VALUES ('$nama', '$kategori', '$kab', '$alamat', '$status', $lat, $lng)";
    if (mysqli_query($conn, $sql)) {
        $pesan = '<div class="alert alert-success alert-dismissible fade show">Data berhasil ditambahkan.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

// Edit Data (tanpa kapasitas)
if (isset($_POST['aksi']) && $_POST['aksi'] === 'edit') {
    $id = (int)$_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lokasi']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $kab = mysqli_real_escape_string($conn, $_POST['kabupaten_kota']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $lat = (float)$_POST['latitude'];
    $lng = (float)$_POST['longitude'];

    $sql = "UPDATE lokasi_pengungsian
            SET nama_lokasi='$nama', kategori='$kategori', kabupaten_kota='$kab', alamat='$alamat',
                status='$status', latitude=$lat, longitude=$lng
            WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        $pesan = '<div class="alert alert-info alert-dismissible fade show">Data berhasil diperbarui.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

// Hapus Data
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM lokasi_pengungsian WHERE id=$id");
    header("Location: tabel.php?status=deleted");
    exit;
}

if (isset($_GET['status']) && $_GET['status'] === 'deleted') {
    $pesan = '<div class="alert alert-warning alert-dismissible fade show">Data berhasil dihapus.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

$filterKab = isset($_GET['kab']) ? mysqli_real_escape_string($conn, $_GET['kab']) : '';
$querySql = "SELECT * FROM lokasi_pengungsian";
if ($filterKab !== '') {
    $querySql .= " WHERE kabupaten_kota = '$filterKab'";
}
$querySql .= " ORDER BY kabupaten_kota, nama_lokasi";
$result = mysqli_query($conn, $querySql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengungsian — SIAGA DIY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fffaf2;
            color: #2b1d12;
        }
        .navbar-siaga {
            background-color: #2b1d12;
        }
        .navbar-siaga .nav-link {
            color: rgba(255, 248, 235, 0.8);
            font-weight: 500;
        }
        .navbar-siaga .nav-link:hover,
        .navbar-siaga .nav-link.active {
            color: #fbbf24;
        }
        .btn-siaga-primary {
            background-color: #d97706;
            border: none;
            color: #ffffff;
            font-weight: 600;
        }
        .btn-siaga-primary:hover {
            background-color: #b45309;
            color: #ffffff;
        }
        .thead-siaga {
            background-color: #2b1d12;
            color: #fde68a;
        }
        .card-siaga {
            border: 1px solid #fde68a;
            border-radius: 14px;
            overflow: hidden;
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
                <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="peta.php">Peta Interaktif</a></li>
                <li class="nav-item"><a class="nav-link active" href="tabel.php">Data Pengungsian</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-4">
    <?= $pesan ?>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="fw-bold mb-0" style="color: #c2410c;">Daftar Lokasi Pengungsian &amp; Titik Kumpul DIY</h3>
        </div>
        <button class="btn btn-siaga-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-circle me-1"></i>Tambah Lokasi
        </button>
    </div>

    <!-- Filter Wilayah -->
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <select name="kab" class="form-select form-select-sm border-warning" onchange="this.form.submit()">
                <option value="">-- Tampilkan Semua Kabupaten/Kota --</option>
                <?php
                $daftarKab = ['Kota Yogyakarta', 'Sleman', 'Bantul', 'Kulon Progo', 'Gunungkidul'];
                foreach ($daftarKab as $k) {
                    $sel = ($filterKab === $k) ? 'selected' : '';
                    echo "<option value=\"$k\" $sel>$k</option>";
                }
                ?>
            </select>
        </div>
    </form>

    <div class="card card-siaga shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="thead-siaga">
                    <tr>
                        <th>No</th>
                        <th>Nama Lokasi</th>
                        <th>Kategori</th>
                        <th>Kabupaten/Kota</th>
                        <th>Status</th>
                        <th>Koordinat</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)):
                        $badge = $row['status'] === 'Siap Pakai' ? 'success' : ($row['status'] === 'Penuh' ? 'danger' : 'warning');
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <div class="fw-semibold"><?= htmlspecialchars($row['nama_lokasi']) ?></div>
                            <div class="small text-muted"><?= htmlspecialchars($row['alamat']) ?></div>
                        </td>
                        <td><?= htmlspecialchars($row['kategori']) ?></td>
                        <td><?= htmlspecialchars($row['kabupaten_kota']) ?></td>
                        <td><span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                        <td class="small"><code><?= $row['latitude'] ?>, <?= $row['longitude'] ?></code></td>
                        <td class="text-center text-nowrap">
                            <a href="peta.php?lat=<?= $row['latitude'] ?>&lng=<?= $row['longitude'] ?>" class="btn btn-sm btn-outline-warning" title="Lihat di Peta">
                                <i class="bi bi-geo-alt"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-primary" title="Edit"
                                onclick='bukaModalEdit(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                <i class="bi bi-pencil"></i>
                            </button>
                            <a href="tabel.php?hapus=<?= (int)$row['id'] ?>" class="btn btn-sm btn-outline-danger" title="Hapus"
                               onclick="return confirm('Yakin ingin menghapus lokasi ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <input type="hidden" name="aksi" value="tambah">
            <div class="modal-header" style="background-color:#fff7ed;">
                <h5 class="modal-title fw-bold" style="color:#c2410c;">Tambah Lokasi Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Nama Lokasi</label>
                    <input type="text" name="nama_lokasi" class="form-control form-control-sm" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Kategori</label>
                        <select name="kategori" class="form-select form-select-sm" required>
                            <option value="Barak Pengungsian">Barak Pengungsian</option>
                            <option value="Titik Kumpul">Titik Kumpul</option>
                            <option value="Posko BPBD">Posko BPBD</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Kabupaten/Kota</label>
                        <select name="kabupaten_kota" class="form-select form-select-sm" required>
                            <option value="Kota Yogyakarta">Kota Yogyakarta</option>
                            <option value="Sleman">Sleman</option>
                            <option value="Bantul">Bantul</option>
                            <option value="Kulon Progo">Kulon Progo</option>
                            <option value="Gunungkidul">Gunungkidul</option>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Alamat</label>
                    <input type="text" name="alamat" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status" class="form-select form-select-sm" required>
                        <option value="Siap Pakai">Siap Pakai</option>
                        <option value="Penuh">Penuh</option>
                        <option value="Perbaikan">Perbaikan</option>
                    </select>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Latitude</label>
                        <input type="number" step="any" name="latitude" class="form-control form-control-sm" placeholder="-7.7956" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Longitude</label>
                        <input type="number" step="any" name="longitude" class="form-control form-control-sm" placeholder="110.3695" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-siaga-primary btn-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <input type="hidden" name="aksi" value="edit">
            <input type="hidden" name="id" id="edit_id">
            <div class="modal-header" style="background-color:#fff7ed;">
                <h5 class="modal-title fw-bold" style="color:#c2410c;">Edit Lokasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Nama Lokasi</label>
                    <input type="text" name="nama_lokasi" id="edit_nama" class="form-control form-control-sm" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Kategori</label>
                        <select name="kategori" id="edit_kategori" class="form-select form-select-sm" required>
                            <option value="Barak Pengungsian">Barak Pengungsian</option>
                            <option value="Titik Kumpul">Titik Kumpul</option>
                            <option value="Posko BPBD">Posko BPBD</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Kabupaten/Kota</label>
                        <select name="kabupaten_kota" id="edit_kab" class="form-select form-select-sm" required>
                            <option value="Kota Yogyakarta">Kota Yogyakarta</option>
                            <option value="Sleman">Sleman</option>
                            <option value="Bantul">Bantul</option>
                            <option value="Kulon Progo">Kulon Progo</option>
                            <option value="Gunungkidul">Gunungkidul</option>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Alamat</label>
                    <input type="text" name="alamat" id="edit_alamat" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status" id="edit_status" class="form-select form-select-sm" required>
                        <option value="Siap Pakai">Siap Pakai</option>
                        <option value="Penuh">Penuh</option>
                        <option value="Perbaikan">Perbaikan</option>
                    </select>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Latitude</label>
                        <input type="number" step="any" name="latitude" id="edit_lat" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Longitude</label>
                        <input type="number" step="any" name="longitude" id="edit_lng" class="form-control form-control-sm" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-siaga-primary btn-sm">Perbarui</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function bukaModalEdit(data) {
        document.getElementById('edit_id').value = data.id;
        document.getElementById('edit_nama').value = data.nama_lokasi;
        document.getElementById('edit_kategori').value = data.kategori;
        document.getElementById('edit_kab').value = data.kabupaten_kota;
        document.getElementById('edit_alamat').value = data.alamat;
        document.getElementById('edit_status').value = data.status;
        document.getElementById('edit_lat').value = data.latitude;
        document.getElementById('edit_lng').value = data.longitude;

        const modal = new bootstrap.Modal(document.getElementById('modalEdit'));
        modal.show();
    }
</script>
</body>
</html>
