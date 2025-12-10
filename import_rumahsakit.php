<?php
// FILE: import_data.php
include 'api/koneksi.php';

$geojson_file = 'data/rumahsakit.geojson';

// 1. Cek keberadaan file
if (!file_exists($geojson_file)) {
    die("Error: File GeoJSON tidak ditemukan di path: " . $geojson_file);
}

// 2. Baca isi file
$geojson_data = file_get_contents($geojson_file);
$data = json_decode($geojson_data, true);

// 3. Cek validitas JSON
if (json_last_error() !== JSON_ERROR_NONE) {
    die("Error: Gagal mengurai (decode) file GeoJSON. Pastikan formatnya valid.");
}

// 4. Hapus tabel lama jika ada (Reset Data)
$koneksi->query("DROP TABLE IF EXISTS `rumahsakit`");

// 5. Buat Tabel Baru (DENGAN KOLOM TELEPON & FOTO)
$sql_create_table = "
CREATE TABLE `rumahsakit` (
    `id` INT(11) NOT NULL,
    `nama` VARCHAR(255) NOT NULL,
    `alamat` TEXT DEFAULT NULL,
    `kapasitas` VARCHAR(50) DEFAULT NULL,
    `jenis` VARCHAR(100) DEFAULT NULL,
    `telepon` VARCHAR(50) DEFAULT NULL,    -- Kolom Baru
    `foto` VARCHAR(255) DEFAULT NULL,       -- Kolom Baru
    `longitude` DECIMAL(11,8) NOT NULL,
    `latitude` DECIMAL(10,8) NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

if (!$koneksi->query($sql_create_table)) {
    die("Error membuat tabel: " . $koneksi->error);
}

// 6. Loop data dari GeoJSON
$count = 0;
foreach ($data['features'] as $feature) {
    $props = $feature['properties'];
    $coords = $feature['geometry']['coordinates']; 

    // Ambil data dasar
    $id = $koneksi->real_escape_string($props['ID']);
    $nama = $koneksi->real_escape_string($props['Nama']);
    $alamat = $koneksi->real_escape_string($props['Alamat']);
    $kapasitas = $koneksi->real_escape_string($props['Kapasitas']);
    $jenis = $koneksi->real_escape_string($props['Jenis']);

    // AMBIL DATA TELEPON & FOTO (PENTING: Pakai pengecekan isset)
    // Jika di JSON tidak ada datanya, diisi default '-' atau kosong
    $telepon = isset($props['Telepon']) ? $koneksi->real_escape_string($props['Telepon']) : '-';
    $foto = isset($props['Foto']) ? $koneksi->real_escape_string($props['Foto']) : '';

    // Ambil Koordinat
    $longitude = (float)$coords[0]; 
    $latitude = (float)$coords[1];

    // Query Insert Data Lengkap
    $sql_insert = "
        INSERT INTO `rumahsakit` 
        (`id`, `nama`, `alamat`, `kapasitas`, `jenis`, `telepon`, `foto`, `longitude`, `latitude`) 
        VALUES 
        ('$id', '$nama', '$alamat', '$kapasitas', '$jenis', '$telepon', '$foto', $longitude, $latitude)
    ";

    if ($koneksi->query($sql_insert)) {
        $count++;
    } else {
        echo "Gagal memasukkan data ID $id (" . $nama . "): " . $koneksi->error . "<br>";
    }
}

echo "<h2>Import Selesai!</h2>";
echo "Total <strong>$count</strong> data Rumah Sakit berhasil diimpor ke database 'webgis_rs'.<br>";
echo "Struktur tabel sudah diperbarui dengan kolom Telepon dan Foto.";

$koneksi->close();
?>