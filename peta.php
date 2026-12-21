<?php
require_once 'koneksi.php';

$result = mysqli_query($conn, "SELECT * FROM lokasi_pengungsian ORDER BY kabupaten_kota, nama_lokasi");
$lokasiData = [];
while ($row = mysqli_fetch_assoc($result)) {
    $row['id'] = (int)$row['id'];
    $row['latitude'] = (float)$row['latitude'];
    $row['longitude'] = (float)$row['longitude'];
    $lokasiData[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Interaktif — SIAGA DIY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Plugin 1: Leaflet.markercluster CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />
    <!-- Plugin 2: Leaflet.Locate CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet.locatecontrol@0.81.1/dist/L.Control.Locate.min.css" />

    <style>
        html, body { height: 100%; margin: 0; }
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
        .map-wrapper {
            position: relative;
            height: calc(100vh - 56px);
            width: 100%;
        }
        #map {
            height: 100%;
            width: 100%;
        }
        .control-panel {
            position: absolute;
            top: 12px;
            left: 55px;
            z-index: 1000;
            width: 310px;
            max-height: calc(100vh - 90px);
            overflow-y: auto;
            border: 1px solid #fde68a;
            border-radius: 12px;
        }
        .panel-header-siaga {
            background-color: #d97706;
            color: #ffffff;
        }
        .btn-siaga-primary {
            background-color: #f59e0b;
            border: none;
            color: #2b1d12;
            font-weight: 700;
        }
        .btn-siaga-primary:hover {
            background-color: #d97706;
            color: #ffffff;
        }
        .legend-box {
            background: rgba(255, 252, 245, 0.96);
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #fde68a;
            box-shadow: 0 2px 8px rgba(43, 29, 18, 0.18);
            font-size: 12px;
        }
        .legend-dot {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 6px;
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
                <li class="nav-item"><a class="nav-link active" href="peta.php">Peta Interaktif</a></li>
                <li class="nav-item"><a class="nav-link" href="tabel.php">Data Pengungsian</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="map-wrapper">
    <div id="map"></div>

    <!-- Panel Filter & Deteksi Lokasi Terdekat -->
    <div class="card shadow control-panel">
        <div class="card-header panel-header-siaga py-2 d-flex justify-content-between align-items-center">
            <span class="fw-semibold small"><i class="bi bi-funnel-fill me-1"></i>Filter &amp; Deteksi Terdekat</span>
            <button class="btn btn-sm btn-light py-0 px-2" type="button" data-bs-toggle="collapse" data-bs-target="#panelBody">
                <i class="bi bi-chevron-down"></i>
            </button>
        </div>
        <div id="panelBody" class="collapse show">
            <div class="card-body p-3">
                <div class="mb-2">
                    <label class="form-label small fw-semibold mb-1">Kabupaten / Kota</label>
                    <select id="filterWilayah" class="form-select form-select-sm">
                        <option value="">Semua Wilayah DIY</option>
                        <option value="Kota Yogyakarta">Kota Yogyakarta</option>
                        <option value="Sleman">Sleman</option>
                        <option value="Bantul">Bantul</option>
                        <option value="Kulon Progo">Kulon Progo</option>
                        <option value="Gunungkidul">Gunungkidul</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold mb-1">Kategori</label>
                    <select id="filterKategori" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        <option value="Barak Pengungsian">Barak Pengungsian</option>
                        <option value="Titik Kumpul">Titik Kumpul</option>
                        <option value="Posko BPBD">Posko BPBD</option>
                    </select>
                </div>

                <div class="d-grid gap-2 mb-2">
                    <button id="btnCariTerdekat" class="btn btn-siaga-primary btn-sm">
                        <i class="bi bi-crosshair me-1"></i>Deteksi 3 Lokasi Terdekat
                    </button>
                </div>
                <div class="form-text small mb-2">
                    Atau klik di mana saja pada peta untuk mencari 3 lokasi terdekat dari titik tersebut.
                </div>

                <div id="hasilTerdekat" class="small"></div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script src="https://cdn.jsdelivr.net/npm/leaflet.locatecontrol@0.81.1/dist/L.Control.Locate.min.js"></script>

<script>
    // =========================================================================
    // KONFIGURASI GEOSERVER (Sesuaikan nama workspace:layer dengan GeoServer)
    // =========================================================================
    const GEOSERVER_WMS_URL = 'http://localhost:8080/geoserver/wms';
    const GEOSERVER_LAYER_NAME = 'pgweb:ADMIN_DIY_4326'; // Sesuaikan dengan Layer Preview GeoServer kamu

    // Data dari MySQL (PHP -> JSON)
    const semuaLokasi = <?= json_encode($lokasiData, JSON_UNESCAPED_UNICODE); ?>;

    // Inisialisasi Peta (Pusat DIY)
    const map = L.map('map').setView([-7.8300, 110.3700], 10);

    // Basemap
    const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const esriSatelit = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 19,
        attribution: 'Tiles &copy; Esri'
    });

    // Layer WMS GeoServer
    const wmsAdmin = L.tileLayer.wms(GEOSERVER_WMS_URL, {
        layers: GEOSERVER_LAYER_NAME,
        format: 'image/png',
        transparent: true,
        attribution: 'GeoServer WMS'
    }).addTo(map);

    // Plugin 1: MarkerClusterGroup
    const markerCluster = L.markerClusterGroup();
    map.addLayer(markerCluster);

    // Layer Control & Scale Bar
    const baseMaps = {
        "OpenStreetMap": osm,
        "Citra Satelit (Esri)": esriSatelit
    };
    const overlayMaps = {
        "Batas Administrasi (GeoServer WMS)": wmsAdmin,
        "Lokasi Pengungsian (MySQL)": markerCluster
    };
    L.control.layers(baseMaps, overlayMaps).addTo(map);
    L.control.scale({ imperial: false }).addTo(map);

    // Plugin 2: Leaflet.Locate (Deteksi Lokasi GPS Pengguna)
    const locateControl = L.control.locate({
        position: 'topleft',
        strings: { title: "Deteksi Lokasi Saya" },
        locateOptions: { enableHighAccuracy: true }
    }).addTo(map);

    // Warna ikon marker per kategori (selaras tema oren-kuning)
    function getColorByKategori(kategori) {
        if (kategori === 'Barak Pengungsian') return '#ea580c'; // Oren tua
        if (kategori === 'Titik Kumpul') return '#f59e0b';      // Kuning amber
        return '#7c2d12';                                        // Cokelat bata (Posko BPBD)
    }

    function createColoredIcon(color) {
        return L.divIcon({
            className: 'custom-pin',
            html: `<div style="background:${color};width:18px;height:18px;border-radius:50%;border:2px solid #fff;box-shadow:0 2px 5px rgba(0,0,0,0.4);"></div>`,
            iconSize: [18, 18],
            iconAnchor: [9, 9]
        });
    }

    // Render marker berdasarkan filter
    function renderMarkers() {
        markerCluster.clearLayers();
        const wilayah = document.getElementById('filterWilayah').value;
        const kategori = document.getElementById('filterKategori').value;

        semuaLokasi.forEach(item => {
            if (wilayah && item.kabupaten_kota !== wilayah) return;
            if (kategori && item.kategori !== kategori) return;

            const badgeColor = item.status === 'Siap Pakai' ? 'success' : (item.status === 'Penuh' ? 'danger' : 'warning');
            const popupHtml = `
                <div style="min-width:210px">
                    <h6 class="fw-bold mb-1" style="color:#c2410c">${item.nama_lokasi}</h6>
                    <span class="badge bg-${badgeColor} mb-2">${item.status}</span>
                    <div class="small"><strong>Kategori:</strong> ${item.kategori}</div>
                    <div class="small"><strong>Wilayah:</strong> ${item.kabupaten_kota}</div>
                    <div class="small text-muted mt-1">${item.alamat}</div>
                </div>
            `;

            const marker = L.marker([item.latitude, item.longitude], {
                icon: createColoredIcon(getColorByKategori(item.kategori))
            }).bindPopup(popupHtml);

            markerCluster.addLayer(marker);
        });
    }

    document.getElementById('filterWilayah').addEventListener('change', renderMarkers);
    document.getElementById('filterKategori').addEventListener('change', renderMarkers);
    renderMarkers();

    // Rumus Haversine (jarak dalam km)
    function hitungJarakKm(lat1, lon1, lat2, lon2) {
        const R = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon / 2) * Math.sin(dLon / 2);
        return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
    }

    let userRefMarker = null;

    function tampilkanTerdekat(lat, lng, labelSumber) {
        if (userRefMarker) map.removeLayer(userRefMarker);
        userRefMarker = L.circleMarker([lat, lng], {
            radius: 8, color: '#2b1d12', weight: 2, fillColor: '#fbbf24', fillOpacity: 0.95
        }).addTo(map).bindPopup(labelSumber).openPopup();

        const urut = semuaLokasi
            .map(item => ({
                ...item,
                jarak: hitungJarakKm(lat, lng, item.latitude, item.longitude)
            }))
            .sort((a, b) => a.jarak - b.jarak)
            .slice(0, 3);

        let html = `<div class="fw-semibold mb-1" style="color:#c2410c">3 Lokasi Terdekat:</div><div class="list-group">`;
        urut.forEach((u, idx) => {
            html += `
                <button type="button" class="list-group-item list-group-item-action py-2 px-2"
                    onclick="zoomKeTitik(${u.latitude}, ${u.longitude})">
                    <div class="d-flex justify-content-between">
                        <strong class="text-truncate" style="max-width:170px">${idx + 1}. ${u.nama_lokasi}</strong>
                        <span class="badge" style="background:#ea580c">${u.jarak.toFixed(2)} km</span>
                    </div>
                    <div class="text-muted" style="font-size:11px">${u.kategori} &bull; ${u.kabupaten_kota}</div>
                </button>
            `;
        });
        html += `</div>`;
        document.getElementById('hasilTerdekat').innerHTML = html;
    }

    window.zoomKeTitik = function(lat, lng) {
        map.setView([lat, lng], 16);
    };

    document.getElementById('btnCariTerdekat').addEventListener('click', () => {
        locateControl.start();
    });

    map.on('locationfound', function(e) {
        tampilkanTerdekat(e.latlng.lat, e.latlng.lng, 'Lokasi Anda Saat Ini');
    });

    map.on('click', function(e) {
        tampilkanTerdekat(e.latlng.lat, e.latlng.lng, 'Titik Pilihan Anda');
    });

    // Jika dibuka dari tabel.php dengan parameter ?lat=...&lng=...
    const params = new URLSearchParams(window.location.search);
    if (params.has('lat') && params.has('lng')) {
        const targetLat = parseFloat(params.get('lat'));
        const targetLng = parseFloat(params.get('lng'));
        if (!isNaN(targetLat) && !isNaN(targetLng)) {
            map.setView([targetLat, targetLng], 16);
        }
    }

    // Legenda Peta
    const legend = L.control({ position: 'bottomright' });
    legend.onAdd = function() {
        const div = L.DomUtil.create('div', 'legend-box');
        div.innerHTML = `
            <div class="fw-bold mb-1" style="color:#c2410c">Legenda</div>
            <div><span class="legend-dot" style="background:#ea580c"></span>Barak Pengungsian</div>
            <div><span class="legend-dot" style="background:#f59e0b"></span>Titik Kumpul</div>
            <div><span class="legend-dot" style="background:#7c2d12"></span>Posko BPBD</div>
        `;
        return div;
    };
    legend.addTo(map);
</script>
</body>
</html>
