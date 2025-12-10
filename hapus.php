<?php
// FILE: hapus.php
session_start();
include 'api/koneksi.php';

// Cek Admin
if (!isset($_SESSION['is_admin'])) { header("Location: login.php"); exit; }

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Ambil nama foto dulu sebelum dihapus
    $query = $conn->query("SELECT foto FROM rumahsakit WHERE id = '$id'");
    $data = $query->fetch_assoc();
    
    // 2. Hapus datanya
    $sql = "DELETE FROM rumahsakit WHERE id = '$id'";
    
    if ($conn->query($sql) === TRUE) {
        // 3. Hapus file fisiknya jika ada
        if ($data['foto'] && file_exists("images/rs/" . $data['foto'])) {
            unlink("images/rs/" . $data['foto']);
        }
        
        header("Location: data-rs.php?status=sukses_hapus");
    } else {
        echo "Error hapus: " . $conn->error;
    }
}
?>