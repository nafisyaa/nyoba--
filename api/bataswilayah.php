<?php
// FILE: api/bataswilayah.php
include 'koneksi.php';

header('Content-Type: application/json; charset=utf-8');

// QUERY: Mengambil nama, jumlah penduduk, dan geometri (diubah jadi GeoJSON)
// Sesuai screenshot database Anda: kolom 'nama', 'jumlah_penduduk', 'geom'
$sql = "SELECT nama, jumlah_penduduk, ST_AsGeoJSON(geom) AS geometry FROM bataswilayah";
$result = $conn->query($sql);

$features = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        
        // Decode string geometry dari database
        $geometry_data = json_decode($row['geometry']);
        
        $features[] = [
            'type' => 'Feature',
            'properties' => [
                'nama' => $row['nama'],
                // Pastikan format angka integer
                'jumlah_penduduk' => (int)$row['jumlah_penduduk'] 
            ],
            'geometry' => $geometry_data
        ];
    }
}

$geojson = [
    'type' => 'FeatureCollection',
    'features' => $features
];

echo json_encode($geojson, JSON_NUMERIC_CHECK);
$conn->close();
?>