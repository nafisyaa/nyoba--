<?php 
// FILE: includes/header.php
// Pastikan session hanya dimulai jika belum ada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek status admin
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;

// Mendapatkan nama file halaman saat ini untuk menu active
$current_page = basename($_SERVER['PHP_SELF']); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RSPoint - SIG Rumah Sakit Bandar Lampung</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        /* TEMA: GRADASI TRANSPARAN DAN WARNA GELAP LOGO */
        :root {
            --primary-color: #00bcd4;     /* Light Cyan/Turquoise (Warna Default) */
            --dark-color: #17215cff;        /* Warna Gelap Logo/Indigo (Warna Aktif & Hover) */
            --bg-color: #f4f7f6;
            
            /* Warna Cokelat Emas untuk Tombol Map */
            --accent-color: #8f5804;      /* Cokelat Emas Utama */
            --accent-hover: #7a4a03;      /* Cokelat Emas Lebih Gelap */
        }
        
        body { 
            background-color: var(--bg-color); 
            /* Memberi jarak agar konten tidak tertutup navbar fixed */
            padding-top: 70px; 
        }
        
        /* Navbar dengan Gradasi Biru Pudar */
        .navbar {
            background: linear-gradient(180deg, rgba(0, 188, 212, 0.7) 0%, rgba(255, 255, 255, 0.2) 100%) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.5); 
            transition: background-color 0.3s;
            backdrop-filter: blur(5px); /* Efek blur di belakang navbar */
        }

        /* WARNA LINK DEFAULT (CYAN) */
        .navbar-light .navbar-nav .nav-link {
            color: var(--primary-color) !important;
            font-weight: 600; 
            padding: 0.8rem 1rem;
            transition: all 0.3s;
        }
        
        /* WARNA LINK HOVER (WARNA GELAP LOGO) */
        .navbar-light .navbar-nav .nav-link:hover {
            color: var(--dark-color) !important;
        }
        
        /* WARNA LINK AKTIF (WARNA GELAP LOGO) */
        .navbar-nav .nav-link.active {
            color: var(--dark-color) !important;
            border-bottom: 3px solid var(--dark-color);
            padding-bottom: 0.5rem;
        }

        /* KHUSUS ADMIN: Override warna agar terlihat beda/serius */
        <?php if($isAdmin): ?>
        .navbar-light .navbar-nav .nav-link {
            color: var(--dark-color) !important; /* Admin langsung warna gelap */
        }
        <?php endif; ?>
        
        /* Styling untuk tombol Map */
        .btn-map-accent {
            background-color: var(--accent-color); 
            color: white !important;
            font-weight: bold;
            border-radius: 50px; 
            padding: 0.5rem 1.5rem;
            box-shadow: 0 4px 10px rgba(143, 88, 4, 0.5);
            transition: all 0.3s;
        }
        .btn-map-accent:hover {
            background-color: var(--accent-hover);
            color: white !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(143, 88, 4, 0.7);
        }

        .fixed-top {
            z-index: 1020 !important;
        }
        
        .navbar-brand img {
            height: 45px; 
            padding: 2px;
        }

        /* POSISI MENU TENGAH (Absolute Center) */
        .centered-menu {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1; 
        }
        
        /* Fix untuk layar HP agar menu tengah tidak berantakan */
        @media (max-width: 991px) {
            .centered-menu {
                position: static;
                transform: none;
                margin-top: 10px;
                margin-bottom: 10px;
                text-align: center;
            }
            .navbar-nav {
                align-items: center; /* Center items on mobile */
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light py-2 fixed-top">
  <div class="container-fluid px-4 position-relative">
    
    <div class="d-flex align-items-center">
        <a class="navbar-brand fw-bold d-flex align-items-center me-2" href="index.php">
            <img src="images/logo_rspoint.png" alt="Logo RSPoint">
        </a>
        
        <?php if($isAdmin): ?>
            <span class="badge bg-danger bg-opacity-75 text-white border border-danger px-2 py-1 rounded-1" style="font-size: 0.7rem; letter-spacing: 1px;">
                ADMIN
            </span>
        <?php endif; ?>
    </div>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      
      <?php if($isAdmin): ?>
        <ul class="navbar-nav centered-menu d-none d-lg-flex">
            <li class="nav-item"><a class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" href="index.php">Beranda</a></li>
            <li class="nav-item"><a class="nav-link <?php echo $current_page == 'data-rs.php' ? 'active' : ''; ?>" href="data-rs.php">Data Rumah Sakit</a></li>
            <li class="nav-item"><a class="nav-link <?php echo $current_page == 'analisis.php' ? 'active' : ''; ?>" href="analisis.php">Analisis</a></li>
        </ul>

        <ul class="navbar-nav d-lg-none text-center">
            <li class="nav-item"><a class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" href="index.php">Beranda</a></li>
            <li class="nav-item"><a class="nav-link <?php echo $current_page == 'data-rs.php' ? 'active' : ''; ?>" href="data-rs.php">Data Rumah Sakit</a></li>
            <li class="nav-item"><a class="nav-link <?php echo $current_page == 'analisis.php' ? 'active' : ''; ?>" href="analisis.php">Analisis</a></li>
        </ul>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="btn btn-danger text-white d-flex align-items-center justify-content-center shadow-sm" 
                   href="logout.php" 
                   title="Keluar"
                   style="width: 40px; height: 40px; border-radius: 8px; padding: 0;">
                    <i class="fa fa-sign-out-alt"></i>
                </a>
            </li>
        </ul>

      <?php else: ?>
        <ul class="navbar-nav centered-menu d-none d-lg-flex">
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'index.php' || $current_page == '') ? 'active' : ''; ?>" href="index.php">Beranda</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page == 'analisis.php' ? 'active' : ''; ?>" href="analisis.php">Analisis</a>
            </li>
        </ul>
        
        <ul class="navbar-nav d-lg-none">
            <li class="nav-item text-center">
                <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">Beranda</a>
            </li>
            <li class="nav-item text-center">
                <a class="nav-link <?php echo $current_page == 'analisis.php' ? 'active' : ''; ?>" href="analisis.php">Analisis</a>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item ms-lg-3 text-center">
                <a class="btn btn-map-accent <?php echo $current_page == 'peta.php' ? 'active-map' : ''; ?>" href="peta.php">
                    <i class="fa fa-map-marked-alt me-1"></i> Map Lokasi
                </a>
            </li>
        </ul>
        
      <?php endif; ?>
    </div>
  </div>
</nav>