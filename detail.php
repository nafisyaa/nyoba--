<?php
// FILE: detail.php
session_start();
include 'api/koneksi.php';
include 'includes/header.php';

// 1. Validasi ID
if(!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan!'); window.location='peta.php';</script>";
    exit;
}

$id = $conn->real_escape_string($_GET['id']);

// 2. Query Data
$query = $conn->query("SELECT * FROM rumahsakit WHERE id = '$id'");
$data = $query->fetch_assoc();

// Cek jika data tidak ada
if(!$data) {
    echo "<div class='container py-5' style='margin-top: 100px;'><h3>Data tidak ditemukan.</h3><a href='peta.php' class='btn btn-primary'>Kembali</a></div>";
    include 'includes/footer.php';
    exit;
}

// 3. LOGIKA FOTO & TELEPON
$foto_rs = !empty($data['foto']) ? "images/rs/" . $data['foto'] : "images/default-rs.jpg";
$telepon_rs = !empty($data['telepon']) ? $data['telepon'] : "-";
?>

<div style="margin-top: 5px;"></div>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="peta.php" class="text-decoration-none">Peta</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo $data['nama']; ?></li>
                </ol>
            </nav>

            <div class="card shadow border-0 overflow-hidden rounded-3">
                <div class="row g-0">
                    
                    <div class="col-md-5 bg-light position-relative" style="min-height: 350px;">
                        <img src="<?php echo $foto_rs; ?>" 
                             class="img-fluid w-100 h-100" 
                             style="object-fit: cover;" 
                             alt="<?php echo $data['nama']; ?>"
                             onerror="this.src='images/default-rs.jpg'">
                    </div>
                    
                    <div class="col-md-7">
                        <div class="card-body p-4 d-flex flex-column h-100">
                            
                            <div>
                                <span class="badge bg-info text-dark mb-2"><?php echo $data['jenis']; ?></span>
                                <h2 class="fw-bold text-dark mb-3" style="color: #17215c !important;"><?php echo $data['nama']; ?></h2>
                                
                                <ul class="list-unstyled mb-4 text-secondary">
                                    <li class="mb-3 d-flex">
                                        <i class="fa fa-map-marker-alt text-danger mt-1 me-3" style="width: 20px;"></i> 
                                        <span><?php echo $data['alamat']; ?></span>
                                    </li>
                                    <li class="mb-3 d-flex align-items-center">
                                        <i class="fa fa-bed text-primary me-3" style="width: 20px;"></i> 
                                        <span>Kapasitas: <strong><?php echo $data['kapasitas']; ?></strong></span>
                                    </li>
                                    
                                    <li class="mb-3 d-flex align-items-center">
                                        <i class="fa fa-phone text-success me-3" style="width: 20px;"></i> 
                                        <strong><?php echo $telepon_rs; ?></strong>
                                    </li>
                                </ul>
                            </div>

                            <hr class="mt-auto">
                            
                            <div class="d-flex gap-2">
                                <a href="https://www.google.com/maps/dir/?api=1&destination=<?php echo $data['latitude']; ?>,<?php echo $data['longitude']; ?>" 
                                   target="_blank" 
                                   class="btn btn-primary text-white">
                                    <i class="fa fa-location-arrow me-1"></i> Petunjuk Arah
                                </a>
                                
                                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true): ?>
                                    <a href="edit.php?id=<?php echo $data['id']; ?>" class="btn btn-warning text-dark">
                                        <i class="fa fa-edit me-1"></i> Edit Data
                                    </a>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mt-4 shadow-sm border-0 rounded-3">
                <div class="card-body p-1">
                    <h6 class="card-title px-3 py-2 fw-bold text-muted mb-0">Lokasi Peta</h6>
                    <div id="mini-map" style="height: 350px; border-radius: 8px;"></div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php 
// Include Footer
include 'includes/footer.php'; 
?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var lat = <?php echo $data['latitude']; ?>;
        var lng = <?php echo $data['longitude']; ?>;
        
        if (lat && lng) {
            var miniMap = L.map('mini-map').setView([lat, lng], 16);
            
            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(miniMap);
            
            var redIcon = L.icon({
                iconUrl: 'https://cdn-icons-png.flaticon.com/512/3063/3063176.png',
                iconSize: [38, 38],
                iconAnchor: [19, 38],
                popupAnchor: [0, -38]
            });

            L.marker([lat, lng], {icon: redIcon})
             .addTo(miniMap)
             .bindPopup("<b><?php echo $data['nama']; ?></b>")
             .openPopup();
        }
    });
</script>