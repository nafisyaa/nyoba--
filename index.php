<?php
// FILE: index.php
session_start();
include 'api/koneksi.php'; 

// Cek apakah user adalah Admin
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;

// Ambil Data Statistik
$total_rs = 0;
$sql_total_rs = "SELECT COUNT(id) AS total_rs FROM rumahsakit"; 
$result_total_rs = $conn->query($sql_total_rs);

if ($result_total_rs && $result_total_rs->num_rows > 0) {
    $stats_total_rs = $result_total_rs->fetch_assoc();
    $total_rs = $stats_total_rs['total_rs'];
}
$conn->close();

include 'includes/header.php'; 
?>

<style>
    /* 1. Style Tombol Utama */
    .btn-cta-hero {
        background-color: white;
        color: #17215c;
        padding: 1rem 3rem;
        font-size: 1.1rem;
        border-radius: 50px;
        transition: all 0.3s ease-in-out;
        border: 2px solid white; 
    }

    .btn-cta-hero:hover {
        background-color: #00bcd4;
        color: #ffffff;
        border-color: #ffffff; 
        transform: translateY(-5px); 
        box-shadow: 0 10px 20px #067b8aff;
    }

    /* 2. Style Tombol Kecil */
    .btn-about-hero:hover {
        background-color: white !important;
        color: #17215c !important;
        border-color: white !important;
        transform: scale(1.05);
    }
</style>

<section class="hero-section text-white d-flex align-items-center" 
         style="text-shadow: 0 1px 3px #17215c;">
    
    <div class="container text-center">
        
        <div style="max-width: 850px; margin: 0 auto; padding: 20px;">
            
            <?php if ($isAdmin): ?>
                <h1 class="display-4 fw-bolder mb-3" style="line-height: 1.2;">
                    Selamat Datang, <span style="color: #ffc107;">Administrator</span> <br>
                    di Panel Kontrol RSPoint
                </h1>
                
                <p class="fs-5 hero-text-sub mx-auto mb-4" style="line-height: 1.6; opacity: 0.95; font-weight: 300;">
                    Silakan kelola semua titik lokasi rumah sakit. <br>
                    Gunakan peta interaktif untuk menambah lokasi baru secara akurat.
                </p>
                
                <hr class="my-4 border-light opacity-50" style="width: 60%; margin: 0 auto;">

                <a href="peta.php" class="btn btn-lg fw-bold shadow-lg btn-cta-hero">
                    <i class="fa fa-map-location-dot me-2"></i> KELOLA PETA & TITIK
                </a>
                
                <div class="mt-4">
                    <a href="data-rs.php" class="btn btn-sm btn-outline-light fw-bold px-4 rounded-pill btn-about-hero">
                        <i class="fa fa-table me-1"></i> Data Tabel
                    </a>
                </div>

            <?php else: ?>
                <h1 class="display-4 fw-bolder mb-3" style="line-height: 1.2;">
                    <span style="color: #ffc107;">RSPoint:</span> Peta Lokasi Rumah Sakit <br>
                    Bandar Lampung
                </h1>
                
                <p class="fs-5 hero-text-sub mx-auto mb-4" style="line-height: 1.6; opacity: 0.95; font-weight: 300;">
                    Solusi pemetaan digital untuk akses layanan kesehatan yang lebih baik. 
                    Temukan lokasi rumah sakit terdekat dengan data geospasial yang akurat dan terpercaya.
                </p>
                
                <hr class="my-4 border-light opacity-50" style="width: 60%; margin: 0 auto;">

                <a href="peta.php" class="btn btn-lg fw-bold shadow-lg btn-cta-hero">
                    <i class="fa fa-map-marked-alt me-2"></i> LIHAT PETA SEKARANG
                </a>
                
                <div class="mt-4">
                    <a href="about.php" class="btn btn-sm btn-outline-light fw-bold px-4 rounded-pill btn-about-hero">
                        <i class="fa fa-info-circle me-1"></i> Tentang Kami
                    </a>
                </div>

            <?php endif; ?>

        </div>
        
    </div>
</section>

<?php 
include 'includes/footer.php'; 
?>