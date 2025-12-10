<?php
// FILE: tambah_aksi.php
session_start();
include 'api/koneksi.php';

// 1. Cek Apakah User adalah Admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}

// 2. Cek Apakah Tombol Simpan Ditekan
if (isset($_POST['simpan'])) {

    // A. AMBIL DATA FORM
    $nama       = $conn->real_escape_string(trim($_POST['nama']));
    $jenis      = $conn->real_escape_string(trim($_POST['jenis']));
    $alamat     = $conn->real_escape_string(trim($_POST['alamat']));
    $latitude   = $conn->real_escape_string(trim($_POST['latitude']));
    $longitude  = $conn->real_escape_string(trim($_POST['longitude']));

    // --- LOGIKA PENGGABUNGAN FORMAT (PENTING!) ---
    
    // 1. Telepon: Ambil angka mentah dari 'telepon_input', gabung dengan (0721)
    $telepon_raw = trim($_POST['telepon_input']);
    $telepon     = "(0721) " . $conn->real_escape_string($telepon_raw);

    // 2. Kapasitas: Ambil angka mentah dari 'kapasitas_input', gabung dengan ± dan TT
    $kapasitas_raw = trim($_POST['kapasitas_input']);
    $kapasitas     = "± " . $conn->real_escape_string($kapasitas_raw) . " TT";


    // B. VALIDASI DATA (Semua Kolom Wajib Isi)
    // Kita cek variabel '$nama', '$jenis', dll serta variabel mentah '$telepon_raw'
    if (empty($nama) || empty($jenis) || empty($alamat) || empty($telepon_raw) || empty($kapasitas_raw) || empty($latitude) || empty($longitude)) {
        echo "<script>
                alert('GAGAL! Semua kolom data wajib diisi.');
                window.history.back();
              </script>";
        exit;
    }

    // C. VALIDASI FOTO (Wajib Ada)
    if (!isset($_FILES['foto']) || $_FILES['foto']['error'] === 4) {
        echo "<script>
                alert('GAGAL! Foto wajib diupload.');
                window.history.back();
              </script>";
        exit;
    }

    // D. PROSES UPLOAD FOTO
    $nama_foto_baru = "";
    
    if ($_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $nama_file_asli = $_FILES['foto']['name'];
        $tmp_file       = $_FILES['foto']['tmp_name'];
        $ukuran_file    = $_FILES['foto']['size'];
        $tipe_file      = strtolower(pathinfo($nama_file_asli, PATHINFO_EXTENSION));

        // Cek Ekstensi
        if (!in_array($tipe_file, ['jpg', 'jpeg', 'png'])) {
            echo "<script>alert('Format foto harus JPG/PNG!'); window.history.back();</script>";
            exit;
        }

        // Cek Ukuran (2MB)
        if ($ukuran_file > 2000000) {
            echo "<script>alert('Ukuran foto terlalu besar (Max 2MB)!'); window.history.back();</script>";
            exit;
        }

        // Generate Nama Baru Unik
        $nama_foto_baru = "rs_" . uniqid() . "." . $tipe_file;
        $tujuan_upload  = "images/rs/" . $nama_foto_baru;

        // Pindahkan File
        if (!move_uploaded_file($tmp_file, $tujuan_upload)) {
            echo "<script>alert('Gagal upload foto ke server!'); window.history.back();</script>";
            exit;
        }
    } else {
        echo "<script>alert('Terjadi error pada file foto.'); window.history.back();</script>";
        exit;
    }

    // E. SIMPAN KE DATABASE
    // Perhatikan: Kita menyimpan variabel $telepon dan $kapasitas (yang sudah ada formatnya)
    $sql = "INSERT INTO rumahsakit (nama, jenis, alamat, telepon, kapasitas, latitude, longitude, foto) 
            VALUES ('$nama', '$jenis', '$alamat', '$telepon', '$kapasitas', '$latitude', '$longitude', '$nama_foto_baru')";

    if ($conn->query($sql) === TRUE) {
        header("Location: data-rs.php?status=sukses_tambah");
        exit;
    } else {
        echo "Error Database: " . $conn->error;
    }

} else {
    header("Location: index.php");
    exit;
}

$conn->close();
?>