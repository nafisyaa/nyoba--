<?php
// FILE: data-rs.php
session_start();
include 'api/koneksi.php'; 
include 'includes/header.php'; // Gunakan Header Pusat

// Ambil semua data (termasuk kolom foto dan telepon)
$sql = "SELECT * FROM rumahsakit ORDER BY nama ASC";
$result = $conn->query($sql);

// Cek status notifikasi (dari proses tambah/edit/hapus)
$status = $_GET['status'] ?? '';
?>

<div style="margin-top: 10px;"></div>

<div class="container py-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #17215c;">Data Rumah Sakit</h2>
            <p class="text-muted">Daftar lengkap fasilitas kesehatan di Bandar Lampung.</p>
        </div>
        
        <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true): ?>
            <a href="tambah.php" class="btn btn-primary shadow-sm">
                <i class="fa fa-plus-circle me-2"></i> Tambah Data
            </a>
        <?php endif; ?>
    </div>

    <?php if ($status == 'sukses_hapus'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle me-2"></i> Data berhasil dihapus!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow border-0 rounded-3 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="text-white" style="background-color: #17215c;">
                        <tr>
                            <th class="py-3 ps-4" width="5%">No</th>
                            <th class="py-3">Foto</th>
                            <th class="py-3">Nama Rumah Sakit</th>
                            <th class="py-3">Telepon</th> <th class="py-3">Jenis / Tipe</th>
                            <th class="py-3">Alamat</th>
                            <th class="py-3 text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php $no = 1; while($row = $result->fetch_assoc()): ?>
                                <?php 
                                    // Cek foto
                                    $foto = !empty($row['foto']) ? "images/rs/".$row['foto'] : "images/default-rs.jpg";
                                    // Cek telepon
                                    $telp = !empty($row['telepon']) ? $row['telepon'] : "-";
                                ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary"><?php echo $no++; ?></td>
                                    
                                    <td>
                                        <img src="<?php echo $foto; ?>" 
                                             alt="Foto RS" 
                                             class="rounded shadow-sm"
                                             style="width: 50px; height: 50px; object-fit: cover;"
                                             onerror="this.src='images/default-rs.jpg'">
                                    </td>
                                    
                                    <td class="fw-semibold text-dark"><?php echo $row['nama']; ?></td>
                                    
                                    <td class="small text-nowrap"><i class="fa fa-phone text-success me-1"></i> <?php echo $telp; ?></td>
                                    
                                    <td><span class="badge bg-info text-dark"><?php echo $row['jenis']; ?></span></td>
                                    
                                    <td class="small text-muted text-truncate" style="max-width: 200px;">
                                        <?php echo $row['alamat']; ?>
                                    </td>
                                    
                                    <td class="text-center">
                                        <a href="detail.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary" title="Lihat Detail">
                                            <i class="fa fa-eye"></i>
                                        </a>

                                        <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true): ?>
                                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning text-dark ms-1" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a href="hapus.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger ms-1" onclick="return confirm('Yakin ingin menghapus data ini?');" title="Hapus">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa fa-folder-open fa-3x mb-3 opacity-25"></i><br>
                                    Belum ada data rumah sakit.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php 
$conn->close();
include 'includes/footer.php'; // Gunakan Footer Pusat
?>