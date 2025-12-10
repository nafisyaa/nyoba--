<?php 
// FILE: analisis.php
session_start();
include 'includes/header.php'; 
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js"></script>

<style>
    /* 1. Animasi Masuk (Fade In Up) */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-up {
        opacity: 0; /* Hidden before animation */
        animation: fadeInUp 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
    }
    /* Delay bertingkat agar muncul berurutan */
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.3s; }
    .delay-3 { animation-delay: 0.5s; }

    /* 2. Efek Hover pada Card (Mengangkat) */
    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(14, 138, 138, 0.15) !important; /* Bayangan Teal halus */
    }

    /* 3. Desain Insight Card Modern */
    .insight-card-modern {
        background: linear-gradient(135deg, #f0f9ff 0%, #dcfce7 100%); /* Gradien Biru-Hijau lembut */
        border: none;
        border-radius: 1rem;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }
    .insight-icon-wrapper {
        background-color: #ffffff;
        width: 60px; height: 60px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 5px 15px rgba(14, 138, 138, 0.1);
    }
    
    /* 4. Sudut Lebih Membulat */
    .rounded-4 { border-radius: 1rem !important; }
    .card-header-rounded { border-top-left-radius: 1rem !important; border-top-right-radius: 1rem !important; }
</style>

<div style="margin-top: 0px;"></div>

<section class="py-5 text-white" style="background: linear-gradient(135deg, #17215c 0%, #0e8a8a 100%);">
    <div class="container text-center animate-fade-up">
        <h1 class="fw-bold mb-2">Analisis Kebutuhan Fasilitas</h1>
        <p class="mb-0 opacity-75 fs-5">
            Insight berbasis data geospasial dan kependudukan.
        </p>
    </div>
</section>

<div class="container py-5" style="min-height: 60vh;">

    <div id="loading" class="text-center py-5 my-5">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status"></div>
        <p class="mt-3 text-muted fs-5">Sedang melakukan analisis spasial...</p>
    </div>

    <div id="errorMsg" class="alert alert-danger animate-fade-up shadow-sm" style="display:none;"></div>

    <div id="mainContent" style="display: none;">
        
        <div class="insight-card-modern p-4 mb-5 animate-fade-up delay-1 d-flex align-items-start">
            <div class="insight-icon-wrapper me-4 flex-shrink-0">
                <i class="fa fa-lightbulb fa-2x text-success"></i>
            </div>
            <div>
                <h5 class="fw-bold text-dark mb-2">Kesimpulan Utama</h5>
                <p class="mb-0 text-secondary" id="textKesimpulan" style="line-height: 1.6; font-size: 1.05rem;">
                    Menghitung data...
                </p>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-lg-8 animate-fade-up delay-2">
                <div class="card border-0 shadow-sm h-100 hover-lift rounded-4">
                    <div class="card-header bg-white py-3 card-header-rounded border-bottom-0">
                        <h6 class="fw-bold m-0 text-primary"><i class="fa fa-chart-bar me-2"></i> Sebaran RS per Kecamatan</h6>
                    </div>
                    <div class="card-body pt-0">
                        <div style="position: relative; height: 350px; width: 100%;">
                            <canvas id="chartWilayah"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 animate-fade-up delay-3">
                <div class="card border-0 shadow-sm h-100 hover-lift rounded-4">
                    <div class="card-header bg-white py-3 card-header-rounded border-bottom-0">
                        <h6 class="fw-bold m-0 text-primary"><i class="fa fa-chart-pie me-2"></i> Top 5 Konsentrasi</h6>
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-center pt-0">
                        <div style="position: relative; height: 300px; width: 100%;">
                            <canvas id="chartPie"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 animate-fade-up delay-3 overflow-hidden">
            <div class="card-header bg-primary text-white py-3">
                <h6 class="mb-0 fw-bold"><i class="fa fa-table me-2"></i> Data Rinci Ketersediaan</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 text-secondary">Kecamatan</th>
                                <th class="text-end text-secondary">Penduduk</th>
                                <th class="text-center text-secondary">Jml RS</th>
                                <th class="text-center text-secondary">Rasio (1 RS : Penduduk)</th>
                                <th class="text-center text-secondary">Status</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody" class="bg-white"></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async function() {
    
    // API Endpoints
    const apiRS = 'api/rumahsakit.php';
    const apiWilayah = 'api/bataswilayah.php';
    
    let hasilAnalisis = [];

    try {
        // 1. Ambil Data Database
        const [resRS, resWilayah] = await Promise.all([
            fetch(apiRS).then(r => r.json()),
            fetch(apiWilayah).then(r => r.json())
        ]);

        // Validasi Data Kosong
        if (!resWilayah.features || resWilayah.features.length === 0) {
            throw new Error("Data Batas Wilayah Kosong. Cek Database/API.");
        }

        // 2. Analisis Spasial (Turf.js)
        resWilayah.features.forEach(poly => {
            if (!poly.geometry || poly.geometry.coordinates.length === 0) return;

            let jumlahRS = 0;
            let props = poly.properties;
            
            let namaWilayah = props.nama || props.NAMOBJ || "Tanpa Nama"; 
            let populasi = parseInt(props.jumlah_penduduk) || parseInt(props.Jumlah_Penduduk) || 0;

            resRS.features.forEach(point => {
                if (point.geometry && point.geometry.coordinates) {
                    if (turf.booleanPointInPolygon(point, poly)) {
                        jumlahRS++;
                    }
                }
            });

            hasilAnalisis.push({
                nama: namaWilayah,
                populasi: populasi,
                jumlah: jumlahRS
            });
        });

        // Urutkan
        hasilAnalisis.sort((a, b) => b.jumlah - a.jumlah);

        // 3. Render (Tunggu sebentar agar loading terasa halus)
        setTimeout(() => {
            renderCharts(hasilAnalisis);
            renderTable(hasilAnalisis);
            generateInsight(hasilAnalisis);

            // Transisi Tampilan
            const loading = document.getElementById('loading');
            const mainContent = document.getElementById('mainContent');
            
            loading.style.opacity = '0';
            loading.style.transition = 'opacity 0.5s ease';
            
            setTimeout(() => {
                loading.style.display = 'none';
                mainContent.style.display = 'block'; // Konten muncul dengan animasi CSS
            }, 500);

        }, 800); // Delay simulasi 0.8 detik

    } catch (error) {
        console.error("Terjadi Error:", error);
        document.getElementById('loading').style.display = 'none';
        const msgBox = document.getElementById('errorMsg');
        msgBox.style.display = 'block';
        msgBox.innerHTML = `<strong><i class="fa fa-exclamation-triangle me-2"></i>Terjadi Kesalahan:</strong> ${error.message}<br><small class="text-muted">Cek Console browser untuk detail teknis.</small>`;
    }
});

// FUNGSI TABEL
function renderTable(data) {
    let html = '';
    data.forEach(item => {
        let rasio = item.jumlah > 0 ? Math.round(item.populasi / item.jumlah) : item.populasi;
        let rasioText = item.jumlah > 0 ? `1 : <strong>${new Intl.NumberFormat('id-ID').format(rasio)}</strong>` : "<span class='text-muted'>-</span>";
        
        let status = '';
        if (item.jumlah >= 3) status = '<span class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-2 rounded-pill">Sangat Baik</span>';
        else if (item.jumlah >= 1) status = '<span class="badge bg-warning bg-opacity-10 text-warning border border-warning px-3 py-2 rounded-pill">Cukup</span>';
        else status = '<span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-3 py-2 rounded-pill">Kurang</span>';

        html += `
            <tr>
                <td class="ps-4 fw-semibold text-dark py-3">${item.nama}</td>
                <td class="text-end font-monospace text-secondary">${new Intl.NumberFormat('id-ID').format(item.populasi)}</td>
                <td class="text-center fw-bold fs-5 text-primary">${item.jumlah}</td>
                <td class="text-center small text-dark">${rasioText}</td>
                <td class="text-center">${status}</td>
            </tr>
        `;
    });
    document.getElementById('tableBody').innerHTML = html;
}

// FUNGSI GRAFIK
function renderCharts(data) {
    // Warna Tema (Teal & Indigo)
    const primaryColor = '#0e8a8a';
    const secondaryColor = '#17215c';
    const accentColors = ['#0e8a8a', '#17215c', '#f59e0b', '#ef4444', '#10b981'];

    // BAR CHART
    const ctxBar = document.getElementById('chartWilayah').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: data.map(d => d.nama),
            datasets: [{
                label: 'Jumlah Rumah Sakit',
                data: data.map(d => d.jumlah),
                backgroundColor: primaryColor + 'BB', // Transparan dikit
                borderColor: primaryColor,
                borderWidth: 1,
                borderRadius: 8, // Bar lebih bulat
                barPercentage: 0.7
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false,
            animation: { duration: 2000, easing: 'easeOutQuart' }, // Animasi grafik lebih halus
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: secondaryColor,
                    titleFont: { size: 14 },
                    bodyFont: { size: 16, weight: 'bold' },
                    padding: 12,
                    cornerRadius: 8,
                    displayColors: false
                }
            },
            scales: { 
                y: { 
                    beginAtZero: true, 
                    ticks: { stepSize: 1, font: { family: "'Segoe UI', sans-serif" } },
                    grid: { color: '#f0f0f0' }
                },
                x: {
                    ticks: { font: { family: "'Segoe UI', sans-serif" } },
                    grid: { display: false }
                }
            } 
        }
    });

    // PIE CHART
    const ctxPie = document.getElementById('chartPie').getContext('2d');
    const top5 = data.slice(0, 5);
    new Chart(ctxPie, {
        type: 'doughnut',
        data: {
            labels: top5.map(d => d.nama),
            datasets: [{
                data: top5.map(d => d.jumlah),
                backgroundColor: accentColors,
                borderWidth: 3,
                borderColor: '#ffffff',
                hoverOffset: 10 // Efek mekar saat di-hover
            }]
        },
        options: { 
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 2000, easing: 'easeOutQuart', delay: 500 }, // Delay dikit biar gantian sama bar chart
            layout: { padding: 20 },
            plugins: { 
                legend: { position: 'bottom', labels: { padding: 20, font: { family: "'Segoe UI', sans-serif" }, usePointStyle: true } },
                tooltip: {
                    backgroundColor: secondaryColor,
                    bodyFont: { size: 16, weight: 'bold' },
                    padding: 12,
                    cornerRadius: 8
                }
            } 
        }
    });
}

// FUNGSI INSIGHT
function generateInsight(data) {
    if(data.length === 0) return;
    const max = data[0];
    const totalRS = data.reduce((a, b) => a + b.jumlah, 0);
    const emptyRegions = data.filter(d => d.jumlah === 0).length;

    let insightHtml = `
        Berdasarkan analisis spasial, wilayah dengan konsentrasi fasilitas kesehatan tertinggi adalah 
        <strong class="text-primary">${max.nama}</strong> dengan total <strong>${max.jumlah} RS</strong>. 
        Secara keseluruhan terdapat <strong>${totalRS} fasilitas</strong> kesehatan yang terdata.
    `;

    if (emptyRegions > 0) {
        insightHtml += `<br><span class="text-danger mt-2 d-block"><i class="fa fa-exclamation-circle me-1"></i> Perhatian: Masih ada ${emptyRegions} wilayah yang belum memiliki fasilitas kesehatan terdata.</span>`;
    }

    document.getElementById('textKesimpulan').innerHTML = insightHtml;
}
</script>

<?php include 'includes/footer.php'; ?>