# SIAGA DIY — WebGIS Barak Pengungsian & Titik Kumpul Bencana DIY

## 1. Nama dan Deskripsi Produk
**SIAGA DIY** adalah aplikasi WebGIS tematik kebencanaan yang memetakan sebaran barak pengungsian, titik kumpul evakuasi, dan posko BPBD di Daerah Istimewa Yogyakarta (Kota Yogyakarta, Sleman, Bantul, Kulon Progo, dan Gunungkidul). Aplikasi ini dilengkapi fitur deteksi lokasi pengguna untuk menemukan 3 titik pengungsian terdekat serta halaman tabel berbasis database MySQL dengan fitur tambah, ubah, dan hapus data.

## 2. Teknologi Pembangun Produk
- **HTML & CSS** — Struktur dan tata letak halaman web
- **Bootstrap 5 & Bootstrap Icons** — Antarmuka responsif, navbar, modal, card, dan tabel
- **PHP & MySQL** — Pengambilan data dinamis dan operasi CRUD (`koneksi.php`, `index.php`, `peta.php`, `tabel.php`)
- **Leaflet JS** — Visualisasi peta interaktif web
- **Plugin Leaflet JS:**
  - `Leaflet.markercluster` — Pengelompokan marker lokasi pengungsian
  - `Leaflet.Locate` — Deteksi lokasi GPS pengguna
- **GeoServer (WMS)** — Publikasi layer batas administrasi wilayah sebagai layanan WMS

## 3. Sumber Data
- **Batas Administrasi Wilayah:** Shapefile batas administrasi DIY / Kecamatan Ngaglik (Geoportal DIY / INA-Geoportal / data praktikum PGWEB) yang dipublikasikan melalui GeoServer.
- **Data Lokasi Pengungsian & Titik Kumpul:** Data koordinat titik barak pengungsian, titik kumpul, dan posko BPBD di 5 kabupaten/kota DIY (OpenStreetMap / Google Maps / BPBD DIY).

## 4. Tangkapan Layar Komponen Penting Produk
> *(Ganti bagian ini dengan screenshot proyekmu setelah dijalankan di localhost)*

1. **Halaman Landing Page (`index.php`)**
   `![Landing Page](screenshots/landing_page.png)`
2. **Halaman Peta Interaktif (`peta.php`)**
   `![Peta Interaktif](screenshots/peta_webgis.png)`
3. **Halaman Tabel Database (`tabel.php`)**
   `![Tabel Database](screenshots/tabel_database.png)`
