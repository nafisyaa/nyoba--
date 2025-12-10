<?php
// FILE: tambah.php
session_start();

// 1. Cek Login Admin
if (!isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit;
}

if (file_exists('includes/header.php')) {
    include 'includes/header.php';
}
?>

<div style="margin-top: 10px;"></div>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0 rounded-3">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fa fa-plus-circle me-2"></i> Tambah Data Rumah Sakit</h5>
                </div>
                <div class="card-body p-4">
                    
                    <form action="tambah_aksi.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Nama Rumah Sakit <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control" required placeholder="Contoh: RSUD Abdul Moeloek">
                                <div class="invalid-feedback">Nama RS wajib diisi!</div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Jenis / Tipe <span class="text-danger">*</span></label>
                                <select name="jenis" class="form-select" required>
                                    <option value="" selected disabled>-- Pilih Tipe --</option>
                                    <option value="RS Umum Tipe A">RS Umum Tipe A</option>
                                    <option value="RS Umum Tipe B">RS Umum Tipe B</option>
                                    <option value="RS Umum Tipe C">RS Umum Tipe C</option>
                                    <option value="RS Umum Tipe D">RS Umum Tipe D</option>
                                    <option value="RSIA">RS Ibu & Anak</option>
                                    <option value="RS Khusus">RS Khusus</option>
                                </select>
                                <div class="invalid-feedback">Pilih salah satu tipe RS!</div>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea name="alamat" class="form-control" rows="3" required placeholder="Jl. Nama Jalan No. XX, Kecamatan..."></textarea>
                                <div class="invalid-feedback">Alamat tidak boleh kosong!</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">No. Telepon <span class="text-danger">*</span></label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text bg-light text-secondary fw-bold" id="addon-telp">(0721)</span>
                                    
                                    <input type="text" name="telepon_input" class="form-control" required 
                                           placeholder="123456" 
                                           maxlength="6" 
                                           pattern="[0-9]{1,6}"
                                           aria-describedby="addon-telp helpTelp"
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                    <div class="invalid-feedback">Wajib isi angka (Maks 6 digit)!</div>
                                </div>
                                <div id="helpTelp" class="form-text text-muted small">
                                    Cukup ketik 6 digit terakhir.
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Kapasitas <span class="text-danger">*</span></label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text bg-light text-secondary" id="addon-cap-1">±</span>
                                    
                                    <input type="number" name="kapasitas_input" class="form-control" required 
                                           placeholder="150" 
                                           aria-describedby="addon-cap-1 addon-cap-2 helpCap">
                                    
                                    <span class="input-group-text bg-light text-secondary" id="addon-cap-2">TT</span>
                                    <div class="invalid-feedback">Kapasitas wajib diisi angka!</div>
                                </div>
                                <div id="helpCap" class="form-text text-muted small">
                                    Masukkan estimasi jumlah Tempat Tidur.
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-primary">Latitude <span class="text-danger">*</span></label>
                                <input type="text" name="latitude" class="form-control bg-light" required placeholder="-5.xxxxxx" readonly title="Klik Peta untuk mengisi ini">
                                <div class="form-text text-muted">Terisi otomatis saat klik peta.</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-primary">Longitude <span class="text-danger">*</span></label>
                                <input type="text" name="longitude" class="form-control bg-light" required placeholder="105.xxxxxx" readonly title="Klik Peta untuk mengisi ini">
                                <div class="form-text text-muted">Terisi otomatis saat klik peta.</div>
                            </div>

                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-bold">Upload Foto <span class="text-danger">*</span></label>
                                <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png" required>
                                <div class="invalid-feedback">Wajib upload foto rumah sakit!</div>
                                <div class="form-text text-muted">Format: JPG, JPEG, PNG (Maks 2MB).</div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="simpan" class="btn btn-primary px-4"><i class="fa fa-save me-2"></i> Simpan Data</button>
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

<?php 
if (file_exists('includes/footer.php')) {
    include 'includes/footer.php';
}
?>