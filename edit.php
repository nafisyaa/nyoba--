<?php
// FILE: edit.php
session_start();
include 'api/koneksi.php';

// Cek Admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}

// Ambil ID
$id = $_GET['id'];
$query = $conn->query("SELECT * FROM rumahsakit WHERE id = '$id'");
$data = $query->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='data-rs.php';</script>";
    exit;
}

// --- LOGIKA PEMECAHAN DATA LAMA ---
// Telepon: Hapus "(0721) " agar tinggal angkanya saja
$telepon_clean = str_replace(["(0721) ", "(0721)"], "", $data['telepon']);

// Kapasitas: Hapus "± " dan " TT" agar tinggal angkanya saja
$kapasitas_clean = str_replace(["± ", " TT"], "", $data['kapasitas']);

include 'includes/header.php';
?>

<div style="margin-top: 70px;"></div>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0 rounded-3">
                <div class="card-header bg-warning text-dark py-3">
                    <h5 class="mb-0 fw-bold"><i class="fa fa-edit me-2"></i> Edit Data Rumah Sakit</h5>
                </div>
                <div class="card-body p-4">
                    
                    <form action="edit_aksi.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                        
                        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                        <input type="hidden" name="foto_lama" value="<?php echo $data['foto']; ?>">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Nama Rumah Sakit</label>
                                <input type="text" name="nama" class="form-control" value="<?php echo $data['nama']; ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Jenis / Tipe</label>
                                <select name="jenis" class="form-select" required>
                                    <option value="<?php echo $data['jenis']; ?>" selected hidden><?php echo $data['jenis']; ?></option>
                                    <option value="RS Umum Tipe A">RS Umum Tipe A</option>
                                    <option value="RS Umum Tipe B">RS Umum Tipe B</option>
                                    <option value="RS Umum Tipe C">RS Umum Tipe C</option>
                                    <option value="RS Umum Tipe D">RS Umum Tipe D</option>
                                    <option value="RSIA">RS Ibu & Anak</option>
                                    <option value="RS Khusus">RS Khusus</option>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="3" required><?php echo $data['alamat']; ?></textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">No. Telepon</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text bg-light text-muted fw-bold">(0721)</span>
                                    <input type="text" name="telepon_input" class="form-control" 
                                           value="<?php echo $telepon_clean; ?>" 
                                           required 
                                           maxlength="6" 
                                           pattern="[0-9]{1,6}"
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                    <div class="invalid-feedback">Wajib isi angka (Maks 6 digit)!</div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Kapasitas</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text bg-light">±</span>
                                    <input type="number" name="kapasitas_input" class="form-control" 
                                           value="<?php echo $kapasitas_clean; ?>" required>
                                    <span class="input-group-text bg-light">TT</span>
                                    <div class="invalid-feedback">Kapasitas wajib diisi angka!</div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-primary">Latitude</label>
                                <input type="text" name="latitude" class="form-control" value="<?php echo $data['latitude']; ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-primary">Longitude</label>
                                <input type="text" name="longitude" class="form-control" value="<?php echo $data['longitude']; ?>" required>
                            </div>

                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-bold">Ganti Foto (Opsional)</label>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="images/rs/<?php echo $data['foto']; ?>" width="80" class="rounded border shadow-sm" onerror="this.src='images/default-rs.jpg'">
                                    <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png">
                                </div>
                                <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="update" class="btn btn-primary px-4"><i class="fa fa-save me-2"></i> Simpan Perubahan</button>
                            <a href="data-rs.php" class="btn btn-secondary px-4">Batal</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
  'use strict'
  var forms = document.querySelectorAll('.needs-validation')
  Array.prototype.slice.call(forms)
    .forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })
})()
</script>

<?php include 'includes/footer.php'; ?>