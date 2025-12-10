<?php
// FILE: peta.php
session_start();
include 'api/koneksi.php'; 

// Include Header
include 'includes/header.php'; 
?>

<div style="margin-top: 70px;"></div>

<div class="container-fluid px-4">
    <div class="row">
        
        <div class="col-lg-8 mb-4">
            <div class="card shadow border-0 rounded-3 h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center border-bottom py-3">
                    <h5 class="mb-0 fw-bold" style="color: #17215c;">
                        <i class="fa fa-map-marked-alt me-2"></i> Peta Lokasi Rumah Sakit
                    </h5>
                    
                    <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true): ?>
                        <div class="alert alert-info py-1 px-3 mb-0 small border-0 bg-opacity-10 text-primary fw-bold">
                            <i class="fa fa-hand-pointer me-1"></i> Klik peta untuk tambah lokasi
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="card-body p-0 position-relative">
                    <div id="map" style="height: 650px; width: 100%; border-radius: 0 0 0.35rem 0.35rem;"></div> 
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 mb-4">
            <div class="card shadow border-0 rounded-3 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 text-dark fw-bold">
                        <i class="fa fa-list me-2"></i> Daftar Rumah Sakit
                    </h5>
                </div>
                <div class="card-body">
                    <div class="input-group mb-3">
                        <span class="input-group-text bg-white border-end-0"><i class="fa fa-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0" placeholder="Cari Nama RS / Alamat..." id="searchRS">
                    </div>
                    
                    <hr class="text-muted opacity-25">
                    
                    <div id="rs-list-container" style="height: 550px; overflow-y: auto; padding-right: 5px;">
                        <div class="text-center mt-5 text-muted">
                            <div class="spinner-border text-primary mb-2" role="status"></div>
                            <p>Sedang memuat data...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>

<script>
    // Variabel untuk JS agar tahu status login
    const isAdmin = <?php echo (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) ? 'true' : 'false'; ?>;
</script>

<?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true): ?>
<div class="modal fade" id="modalTambahRS" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        
        <form action="tambah_aksi.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Tambah Lokasi Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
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
                                <option value="RSIA">RS Ibu & Anak (RSIA)</option>
                                <option value="RS Khusus">RS Khusus</option>
                                <option value="RS TNI/POLRI">RS TNI/POLRI</option>
                            </select>
                            <div class="invalid-feedback">Pilih tipe RS!</div>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea name="alamat" class="form-control" rows="2" required placeholder="Jl. Nama Jalan No. XX, Kecamatan..."></textarea>
                            <div class="invalid-feedback">Alamat tidak boleh kosong!</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">No. Telepon <span class="text-danger">*</span></label>
                            <div class="input-group has-validation">
                                <span class="input-group-text bg-light text-secondary fw-bold">(0721)</span>
                                <input type="text" name="telepon_input" class="form-control" required 
                                       placeholder="123456" 
                                       maxlength="6" 
                                       pattern="[0-9]{1,6}"
                                       oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                <div class="invalid-feedback">Wajib isi angka (Maks 6 digit)!</div>
                            </div>
                            <div class="form-text text-muted small">Cukup ketik 6 digit terakhir.</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kapasitas <span class="text-danger">*</span></label>
                            <div class="input-group has-validation">
                                <span class="input-group-text bg-light text-secondary">±</span>
                                <input type="number" name="kapasitas_input" class="form-control" required placeholder="150">
                                <span class="input-group-text bg-light text-secondary">TT</span>
                                <div class="invalid-feedback">Kapasitas wajib diisi angka!</div>
                            </div>
                            <div class="form-text text-muted small">Masukkan estimasi jumlah Tempat Tidur.</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-danger">Latitude (Otomatis)</label>
                            <input type="text" name="latitude" id="input-lat" class="form-control bg-light" readonly required>
                            <div class="form-text text-muted">Terisi otomatis saat klik peta.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-danger">Longitude (Otomatis)</label>
                            <input type="text" name="longitude" id="input-lng" class="form-control bg-light" readonly required>
                            <div class="form-text text-muted">Terisi otomatis saat klik peta.</div>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Foto Rumah Sakit <span class="text-danger">*</span></label>
                            <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png" required>
                            <div class="invalid-feedback">Wajib upload foto!</div>
                            <div class="form-text text-muted">Format: JPG, JPEG, PNG (Maks 2MB).</div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
                </div>
            </div>
        </form>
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
<?php endif; ?>

<?php 
$conn->close();
// Include Footer
include 'includes/footer.php'; 
?>