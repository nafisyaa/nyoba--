<?php
// FILE: api/rumahsakit.php
// REVISI FINAL: MENGAMBIL DATA FOTO & TELEPON

include 'koneksi.php';

// Header agar browser tahu ini data JSON
header('Content-Type: application/json; charset=utf-8');

// 1. UPDATE QUERY: Gunakan SELECT * agar kolom 'foto' dan 'telepon' terbawa
$sql = "SELECT * FROM rumahsakit";
$result = $conn->query($sql);

$features = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $features[] = [
            'type' => 'Feature',
            'properties' => [
                'id' => $row['id'],
                'nama' => $row['nama'],
                'alamat' => $row['alamat'],
                'kapasitas' => $row['kapasitas'],
                'jenis' => $row['jenis'],
                
                // 2. BAGIAN PENTING: Tambahkan kolom baru ini
                // Jika kosong di database, kita isi default '-' atau string kosong
                'telepon' => isset($row['telepon']) ? $row['telepon'] : '-',
                'foto' => isset($row['foto']) ? $row['foto'] : '' 
            ],
            'geometry' => [
                'type' => 'Point',
                // Pastikan nama kolom koordinat sesuai database (longitude/latitude)
                'coordinates' => [(float)$row['longitude'], (float)$row['latitude']] 
            ]
        ];
    }
}

$geojson = ['type' => 'FeatureCollection', 'features' => $features];

// JSON_NUMERIC_CHECK agar angka tidak dianggap string
echo json_encode($geojson, JSON_NUMERIC_CHECK | JSON_PRETTY_PRINT);

$conn->close();
?>