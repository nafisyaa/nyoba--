<?php
// FILE: login.php
session_start();

// 1. CEK SESSION: Jika sudah login, lempar ke Dashboard (Index)
if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) {
    header('Location: index.php'); // Ganti index.php dengan halaman tujuan utama
    exit;
}

$error = '';

// 2. Logika Login (Jika belum login)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Hardcode User (Bisa diganti database nanti)
    $admin_user = 'admin';
    $admin_pass = 'webgis123'; 

    if ($username === $admin_user && $password === $admin_pass) {
        $_SESSION['is_admin'] = true;
        header('Location: index.php'); 
        exit;
    } else {
        $error = 'Username atau Password tidak valid.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RSPoint - Login Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            /* Background Image sama dengan Hero Section agar selaras */
            background: linear-gradient(135deg, rgba(23, 33, 92, 0.9), rgba(14, 138, 138, 0.8)), url('images/rumahsakit.jpg');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
            animation: fadeIn Up 0.5s ease-out;
        }

        .card-header-custom {
            background-color: white;
            padding: 30px 20px 10px;
            text-align: center;
        }

        .brand-logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
            margin-bottom: 10px;
            /* Filter agar logo hitam jadi warna Indigo (opsional) */
            /* filter: invert(13%) sepia(60%) saturate(4422%) hue-rotate(228deg) brightness(92%) contrast(101%); */
        }

        .form-control {
            height: 45px;
            border-radius: 8px;
            padding-left: 40px; /* Space untuk icon */
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: #0e8a8a;
            box-shadow: 0 0 0 0.2rem rgba(14, 138, 138, 0.25);
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 14px;
            color: #aaa;
            z-index: 10;
        }

        .btn-login {
            background-color: #17215c; /* Warna Indigo */
            color: white;
            height: 45px;
            border-radius: 8px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s;
        }

        .btn-login:hover {
            background-color: #0e8a8a; /* Hover jadi Teal */
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(14, 138, 138, 0.3);
        }

        .back-link {
            color: #888;
            text-decoration: none;
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .back-link:hover {
            color: #17215c;
        }

        /* Animasi Masuk */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="login-card">
        
        <div class="card-header-custom">
            <img src="images/logo_rspoint.png" alt="Logo" class="brand-logo" onerror="this.style.display='none'">
            <h4 class="fw-bold" style="color: #17215c;">Admin Portal</h4>
            <p class="text-muted small">Masuk untuk mengelola data GIS</p>
        </div>

        <div class="p-4 pt-2">
            
            <?php if ($error): ?>
                <div class="alert alert-danger d-flex align-items-center py-2" role="alert">
                    <i class="fa fa-exclamation-circle me-2"></i> 
                    <small><?php echo $error; ?></small>
                </div>
            <?php endif; ?>

            <form method="POST">
                
                <div class="mb-3 position-relative">
                    <i class="fa fa-user input-icon"></i>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Username" required autofocus>
                </div>
                
                <div class="mb-4 position-relative">
                    <i class="fa fa-lock input-icon"></i>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                </div>

                <button type="submit" class="btn btn-login w-100 mb-3">
                    MASUK <i class="fa fa-sign-in-alt ms-2"></i>
                </button>

                <div class="text-center border-top pt-3">
                    <a href="index.php" class="back-link">
                        <i class="fa fa-arrow-left me-1"></i> Kembali ke Halaman Utama
                    </a>
                </div>

            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>