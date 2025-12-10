<?php 
// FILE: includes/footer.php
// REVISI: Sembunyikan 'Data Rumah Sakit' untuk pengguna umum

// Warna Dasar Cokelat Gelap
$main_color = '#8f5804'; 
// Warna untuk memisahkan copyright
$copyright_color = '#7a4a03'; 
// Warna Aksen Emas/Gold
$accent_color = '#ffc107'; 

// Cek Status Admin (Agar variabel aman meski header tidak terload sempurna)
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
?>

<footer class="mt-0 pt-4" style="background-color: <?php echo $main_color; ?>; color: white; box-shadow: 0 -3px 10px rgba(0,0,0,0.1);">
    
    <div class="container py-3">
        <div class="row">
            
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3 d-flex align-items-center" style="font-size: 1.1rem;">
                    <img src="images/logo_rspoint.png" 
                         alt="Logo RSPoint" 
                         style="height: 30px; margin-right: 10px; filter: invert(1) brightness(1.5);">
                    RSPoint Bandar Lampung
                </h5>
                <p style="font-size: 0.9rem; opacity: 0.9; line-height: 1.5;">
                    Sistem Informasi Geografis pemetaan rumah sakit modern di Bandar Lampung. Memudahkan akses informasi kesehatan bagi masyarakat.
                </p>
            </div>
            
            <div class="col-md-3 offset-md-1 mb-4">
                <h5 class="fw-bold mb-3" style="font-size: 1.1rem; border-bottom: 2px solid <?php echo $accent_color; ?>; display: inline-block; padding-bottom: 2px;">Navigasi</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="index.php" class="text-white footer-link"><i class="fa fa-chevron-right me-2 arrow-icon"></i> Beranda</a>
                    </li>
                    
                    <?php if ($isAdmin): ?>
                    <li class="mb-2">
                        <a href="data-rs.php" class="text-white footer-link"><i class="fa fa-chevron-right me-2 arrow-icon"></i> Data Rumah Sakit</a>
                    </li>
                    <?php endif; ?>
                    
                    <li class="mb-2">
                        <a href="analisis.php" class="text-white footer-link"><i class="fa fa-chevron-right me-2 arrow-icon"></i> Analisis</a>
                    </li>
                    <li class="mb-2">
                        <a href="about.php" class="text-white footer-link"><i class="fa fa-chevron-right me-2 arrow-icon"></i> Tentang Kami</a>
                    </li>
                </ul>
            </div>
            
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3" style="font-size: 1.1rem; border-bottom: 2px solid <?php echo $accent_color; ?>; display: inline-block; padding-bottom: 2px;">Kontak</h5>
                <ul class="list-unstyled" style="font-size: 0.9rem;">
                    <li class="mb-2"><i class="fa fa-envelope me-2"></i> info@rspoint.id</li>
                    <li class="mb-2"><i class="fa fa-phone me-2"></i> (0721) 123-4567</li>
                </ul>
            </div>
        </div>
    </div>
    
    <div style="background-color: <?php echo $copyright_color; ?>; padding: 10px 0;">
        <div class="container">
            <div class="text-center">
                <small style="color: rgba(255, 255, 255, 0.8);">
                    &copy; <?php echo date("Y"); ?> <strong>RSPoint</strong> Bandar Lampung. All rights reserved.
                </small>
            </div>
        </div>
    </div>
    
    <style>
        .footer-link {
            text-decoration: none; 
            display: inline-block; /* Wajib agar bisa di-transform */
            transition: all 0.3s ease-in-out; /* Animasi halus */
        }
        
        .footer-link:hover {
            color: <?php echo $accent_color; ?> !important; /* Berubah jadi Emas */
            transform: translateX(10px); /* Geser ke kanan 10px */
            text-shadow: 0 0 5px rgba(255, 193, 7, 0.5); /* Sedikit efek menyala */
        }
        
        /* Ikon panah ikut berubah saat link dihover */
        .footer-link:hover .arrow-icon {
            color: <?php echo $accent_color; ?>;
        }
    </style>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script src="assets/js/map.js"></script>

</body>
</html>