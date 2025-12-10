<?php
// Pastikan path koneksi ke database sudah benar
include 'api/koneksi.php';

// Fungsi Helper untuk Mengubah Array Koordinat GeoJSON menjadi WKT (Well-Known Text)
// WKT adalah format teks yang bisa dipahami oleh fungsi spasial MySQL (ST_GeomFromText)
function coordsToWKTMultiPolygon($coords_array) {
    if (!is_array($coords_array) || empty($coords_array)) {
        return 'MULTIPOLYGON EMPTY';
    }

    $polygons_wkt = [];
    
    // Iterasi melalui setiap Poligon utama dalam MultiPolygon
    foreach ($coords_array as $polygon) {
        $rings_wkt = [];
        
        // Iterasi melalui setiap ring (outer ring dan inner holes) dalam Poligon
        foreach ($polygon as $ring) {
            $points_wkt = [];
            
            // Iterasi melalui setiap koordinat (lon, lat) dalam ring
            foreach ($ring as $coord) {
                // GeoJSON format: [longitude, latitude]
                $points_wkt[] = (float)$coord[0] . ' ' . (float)$coord[1];
            }
            
            // Gabungkan titik-titik menjadi satu string WKT ring
            $rings_wkt[] = '(' . implode(', ', $points_wkt) . ')';
        }
        
        // Gabungkan semua ring (termasuk holes) untuk satu Poligon
        $polygons_wkt[] = '(' . implode(', ', $rings_wkt) . ')';
    }

    // Gabungkan semua Poligon menjadi format MultiPolygon final
    return 'MULTIPOLYGON(' . implode(', ', $polygons_wkt) . ')';
}


// ----------------------------------------------------
// 1. DATA INPUT
// ----------------------------------------------------
$geojson_file = 'data/bataswilayah.geojson'; // Pastikan nama file dan path sudah benar

if (!file_exists($geojson_file)) {
    die("Error: File GeoJSON tidak ditemukan di path: " . $geojson_file);
}

$geojson_data = file_get_contents($geojson_file);
$data = json_decode($geojson_data, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    die("Error: Gagal mengurai (decode) file GeoJSON. Pastikan formatnya valid.");
}

// ----------------------------------------------------
// 2. CREATE TABLE DENGAN KOLOM SPASIAL
// ----------------------------------------------------
$koneksi->query("DROP TABLE IF EXISTS `batas_wilayah`");
$sql_create_table = "
CREATE TABLE `bataswilayah` (
    `id` INT(11) NOT NULL PRIMARY KEY,
    `nama` VARCHAR(100) NOT NULL,
    `laki_laki` INT(11) DEFAULT NULL,
    `perempuan` INT(11) DEFAULT NULL,
    `jumlah_penduduk` INT(11) DEFAULT NULL,
    
    -- KOLOM SPASIAL WAJIB DITAMBAHKAN
    `geom` MULTIPOLYGON NOT NULL, 
    
    SPATIAL KEY (`geom`) -- Index spasial untuk performa query
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";
if (!$koneksi->query($sql_create_table)) {
    die("Error membuat tabel: " . $koneksi->error);
}

// ----------------------------------------------------
// 3. INSERT DATA TERMASUK KOLOM GEOM
// ----------------------------------------------------
$count = 0;
foreach ($data['features'] as $feature) {
    $props = $feature['properties'];
    $coords = $feature['geometry']['coordinates']; 

    // Sesuaikan nama kolom properti GeoJSON Anda
    $id = $koneksi->real_escape_string($props['id']);
    $nama = $koneksi->real_escape_string($props['nama']);
    $laki_laki = $props['laki-laki'] ? (int)$props['laki-laki'] : 0;
    $perempuan = $props['perempuan'] ? (int)$props['perempuan'] : 0;
    $jumlah_penduduk = $props['Jumlah_Penduduk'] ? (int)$props['Jumlah_Penduduk'] : 0;
    
    // Konversi array koordinat ke format WKT
    $wkt_polygon = coordsToWKTMultiPolygon($coords);
    
    // Pastikan WKT bukan string kosong sebelum insert
    if (empty($wkt_polygon) || $wkt_polygon === 'MULTIPOLYGON EMPTY') {
         echo "Skip data ID $id: Geometri kosong.<br>";
         continue;
    }

    $sql_insert = "
        INSERT INTO `bataswilayah` 
        (`id`, `nama`, `laki_laki`, `perempuan`, `jumlah_penduduk`, `geom`) 
        VALUES 
        (
            '$id', 
            '$nama', 
            '$laki_laki', 
            '$perempuan', 
            '$jumlah_penduduk', 
            ST_GeomFromText('$wkt_polygon') -- PENTING: Gunakan fungsi ST_GeomFromText()
        )
    ";

    if ($koneksi->query($sql_insert)) {
        $count++;
    } else {
        echo "Gagal memasukkan data ID $id: " . $koneksi->error . "<br>";
    }
}

echo "<h2>Import Selesai!</h2>";
echo "Total $count data Batas Wilayah berhasil diimpor ke database 'webgis_rs' dengan data spasial MULTIPOLYGON.";

$koneksi->close();
?>