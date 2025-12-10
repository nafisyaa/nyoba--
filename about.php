<?php
// FILE: about.php
session_start();
include 'api/koneksi.php'; 
include 'includes/header.php'; 

// ==========================================
// DATA ANGGOTA TIM (ROLE DIHAPUS)
// ==========================================
$tim_pengembang = [
    [
        "nama" => "Maura Hellena",
        "nim"  => "NPM. 2317051105",
        "foto" => "images/team/1.jpg"
    ],
    [
        "nama" => "Citra Fardiani",
        "nim"  => "NPM. 2317051101",
        "foto" => "images/team/2.jpg"
    ],
    [
        "nama" => "Nafisya Yagtias",
        "nim"  => "NPM. 2317051111",
        "foto" => "images/team/3.jpg"
    ],
    [
        "nama" => "Purwati Ayu",
        "nim"  => "NPM. 2357051007",
        "foto" => "images/team/4.jpg"
    ],
    [
        "nama" => "Allisya Syakdari",
        "nim"  => "NPM. 2317051017",
        "foto" => "images/team/5.jpg"
    ],
    [
        "nama" => "Zahra Agriphinna",
        "nim"  => "NPM. 2357051022",
        "foto" => "images/team/6.jpg"
    ]
];
?>

<div style="margin-top: 0px;"></div>

<section class="py-4 text-white" style="background: linear-gradient(135deg, #17215c 0%, #0e8a8a 100%);">
    <div class="container text-center">
        <h1 class="fw-bold mb-2">Tentang RSPoint</h1>
        <p class="mb-0 small opacity-75">
            Sistem Informasi Geografis Pemetaan Rumah Sakit di Bandar Lampung.
        </p>
    </div>
</section>

<div class="container py-4">
    
    <div class="row g-4 mb-5 align-items-center">
        <div class="col-lg-6">
            <h3 class="fw-bold text-dark mb-3" style="color: #17215c !important;">
                <i class="fa fa-info-circle me-2 text-warning"></i> Latar Belakang
            </h3>
            <p class="text-muted" style="text-align: justify;">
                Proyek <strong>RSPoint</strong> ini dibuat untuk memenuhi tugas akhir mata kuliah Sistem Informasi Geografis. 
                Website ini membantu masyarakat menemukan lokasi rumah sakit, melihat rute terdekat, 
                serta mengetahui informasi fasilitas kesehatan secara akurat dan <em>real-time</em>.
            </p>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Teknologi:</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-white text-primary border shadow-sm">PHP Native</span>
                        <span class="badge bg-white text-success border shadow-sm">Leaflet JS</span>
                        <span class="badge bg-white text-warning border shadow-sm">MySQL Spatial</span>
                        <span class="badge bg-white text-danger border shadow-sm">Bootstrap 5</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr class="mb-5 opacity-25">

    <div class="text-center mb-4">
        <h3 class="fw-bold" style="color: #17215c;">Tim Pengembang</h3>
        <p class="text-muted">Mahasiswa Ilmu Komputer - Universitas Lampung</p>
    </div>

    <div class="row justify-content-center g-4">
        
        <?php foreach($tim_pengembang as $anggota): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card h-100 border-0 shadow-sm hover-card text-center py-4" style="transition: transform 0.3s;">
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    
                    <div class="mx-auto mb-3 p-1 rounded-circle border border-2 border-primary d-inline-block">
                        <img src="<?php echo $anggota['foto']; ?>" 
                             class="rounded-circle" 
                             width="90" height="90" 
                             style="object-fit: cover;"
                             alt="Foto <?php echo $anggota['nama']; ?>"
                             onerror="this.src='images/default-rs.jpg'">
                    </div>
                    
                    <h6 class="fw-bold mb-1 text-dark"><?php echo $anggota['nama']; ?></h6>
                    <p class="small text-muted mb-0"><?php echo $anggota['nim']; ?></p>
                    
                </div>
            </div>
        </div>
        <?php endforeach; ?>

    </div>

</div>

<style>
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
</style>

<?php 
include 'includes/footer.php'; 
?>