# WebGIS Rumah Sakit Bandar Lampung (PHP Native)

Folder ini adalah contoh project WebGIS sederhana menggunakan PHP Native, MySQL dan Leaflet.js.
- Letakkan folder ini di webroot (misal: /var/www/html/webgis-rumahsakit)
- Import database SQL yang ada di file `sql/webgis_rs.sql`
- Pastikan Leaflet.js/CSS nyata diganti dengan file dari leafletjs.com atau via CDN
- Untuk testing cepat, gunakan data GeoJSON di folder data/

Files:
- index.php - halaman peta utama
- data-rs.php - CRUD sederhana
- analisis.php - contoh chart
- api/ - endpoint untuk peta (koneksi + json)
- data/ - contoh GeoJSON

