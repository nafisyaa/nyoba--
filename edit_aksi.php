<?php
// FILE: edit_aksi.php
session_start();
include 'api/koneksi.php';

// Cek Admin
if (!isset($_SESSION['is_admin'])) { header("Location: login.php"); exit; }

if (isset($_POST['update'])) {
    $id         = $_POST['id'];
    $nama       = $conn->real_escape_string(trim($_POST['nama']));
    $jenis      = $conn->real_escape_string(trim($_POST['jenis']));
    $alamat     = $conn->real_escape_string(trim($_POST['alamat']));
    $latitude   = $conn->real_escape_string(trim($_POST['latitude']));
    $longitude  = $conn->real_escape_string(trim($_POST['longitude']));
    $foto_lama  = $_POST['foto_lama'];

    // --- LOGIKA PENGGABUNGAN FORMAT ---
    
    // Telepon: (0721) + Input
    $telepon_raw = trim($_POST['telepon_input']);
    $telepon     = "(0721) " . $conn->real_escape_string($telepon_raw);

    // Kapasitas: ± + Input + TT
    $kapasitas_raw = trim($_POST['kapasitas_input']);
    $kapasitas     = "± " . $conn->real_escape_string($kapasitas_raw) . " TT";

    // Validasi Kolom Wajib (Kecuali foto)
    if (empty($nama) || empty($jenis) || empty($alamat) || empty($telepon_raw) || empty($kapasitas_raw) || empty($latitude) || empty($longitude)) {
        echo "<script>alert('Semua kolom data wajib diisi!'); window.history.back();</script>";
        exit;
    }

    // LOGIKA UPLOAD FOTO
    if ($_FILES['foto']['error'] === 4) {
        $nama_foto_baru = $foto_lama; // Pakai foto lama
    } else {
        // User upload foto baru
        $nama_file_asli = $_FILES['foto']['name'];
        $tmp_file       = $_FILES['foto']['tmp_name'];
        $tipe_file      = strtolower(pathinfo($nama_file_asli, PATHINFO_EXTENSION));
        
        if (!in_array($tipe_file, ['jpg', 'jpeg', 'png'])) {
            echo "<script>alert('Format foto harus JPG/PNG!'); window.history.back();</script>";
            exit;
        }

        // Generate nama baru & Upload
        $nama_foto_baru = "rs_" . uniqid() . "." . $tipe_file;
        move_uploaded_file($tmp_file, "images/rs/" . $nama_foto_baru);

        // Hapus foto lama
        if (file_exists("images/rs/" . $foto_lama) && $foto_lama != 'default.jpg') {
            unlink("images/rs/" . $foto_lama);
        }
    }

    // UPDATE DATABASE
    $sql = "UPDATE rumahsakit SET 
            nama='$nama', jenis='$jenis', alamat='$alamat', telepon='$telepon', 
            kapasitas='$kapasitas', latitude='$latitude', longitude='$longitude', foto='$nama_foto_baru' 
            WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: data-rs.php?status=sukses_edit");
    } else {
        echo "Error update: " . $conn->error;
    }
}
?>