// FILE: assets/js/map.js (FINAL VERSION)

document.addEventListener('DOMContentLoaded', function() {
    
    // ----------------------------------------------------------------
    // 1. INISIALISASI PETA
    // ----------------------------------------------------------------
    var map = L.map('map').setView([-5.429444, 105.261111], 12);

    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; OpenStreetMap &copy; CARTO',
        subdomains: 'abcd',
        maxZoom: 19
    }).addTo(map);

    // ----------------------------------------------------------------
    // 2. ICON MARKER
    // ----------------------------------------------------------------
    var hospitalIcon = L.icon({
        iconUrl: 'https://cdn-icons-png.flaticon.com/512/3063/3063176.png',
        iconSize: [32, 32],
        iconAnchor: [16, 32],
        popupAnchor: [0, -32]
    });

    // ----------------------------------------------------------------
    // 3. LAYER GROUPS & DATA
    // ----------------------------------------------------------------
    var rsLayer = L.layerGroup().addTo(map);
    var wilayahLayer = L.layerGroup().addTo(map);
    var allRSData = []; 
    var geoJsonWilayah; 
    var highlightedLayer = null;

    // ----------------------------------------------------------------
    // 4. LOAD DATA RUMAH SAKIT (GeoJSON)
    // ----------------------------------------------------------------
   // ----------------------------------------------------------------
    // 4. LOAD DATA RUMAH SAKIT (GeoJSON)
    // ----------------------------------------------------------------
    fetch('api/rumahsakit.php')
        .then(response => response.json())
        .then(data => {
            allRSData = data.features;
            renderRSList(allRSData); 

            L.geoJSON(data, {
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, {icon: hospitalIcon});
                },
                onEachFeature: function(feature, layer) {
                    var p = feature.properties;
                    var imgPath = `images/rs/${p.foto}`; 
                    
                    // --- REVISI: TOMBOL ADMIN LEBIH KECIL & RAPI ---
                    var adminMenu = (typeof isAdmin !== 'undefined' && isAdmin) ? `
                        <div class="mt-2 pt-2 border-top d-flex justify-content-center gap-2">
                            <a href="edit.php?id=${p.id}" 
                               class="btn btn-warning text-white shadow-sm" 
                               title="Edit Data" 
                               style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; padding: 0; border-radius: 6px;">
                                <i class="fa fa-pencil-alt" style="font-size: 11px;"></i>
                            </a>
                            
                            <a href="hapus.php?id=${p.id}" 
                               class="btn btn-danger text-white shadow-sm" 
                               title="Hapus Data" 
                               style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; padding: 0; border-radius: 6px;" 
                               onclick="return confirm('Yakin ingin menghapus data ini?')">
                                <i class="fa fa-trash" style="font-size: 11px;"></i>
                            </a>
                        </div>` : '';

                    var popupContent = `
                        <div class="custom-popup" style="width: 200px;">
                            <img src="${imgPath}" class="popup-img" style="width:100%; height:110px; object-fit:cover; border-radius: 4px 4px 0 0;" onerror="this.src='images/default-rs.jpg'">
                            <div class="p-3">
                                <h6 class="fw-bold text-primary mb-1" style="font-size: 0.95rem;">${p.nama}</h6>
                                <p class="mb-2 small text-muted text-truncate" style="font-size: 0.75rem;"><i class="fa fa-map-marker-alt"></i> ${p.alamat}</p>
                                <span class="badge bg-success mb-3" style="font-size: 0.7rem;">${p.jenis}</span>
                                
                                <a href="detail.php?id=${p.id}" class="btn btn-sm btn-primary w-100 d-block text-center text-white fw-bold shadow-sm py-1" style="font-size: 0.8rem;">
                                    <i class="fa fa-eye me-1"></i> Detail
                                </a>
                                
                                ${adminMenu}
                            </div>
                        </div>
                    `;
                    layer.bindPopup(popupContent);
                }
            }).addTo(rsLayer);
        })
        .catch(err => console.error("Gagal load data RS:", err));

    // ----------------------------------------------------------------
    // 5. LOAD BATAS WILAYAH (INTERAKTIF)
    // ----------------------------------------------------------------
    fetch('api/bataswilayah.php')
        .then(r => r.json())
        .then(data => {
            
            function styleDefault(feature) {
                return {
                    fillColor: '#0e8a8a', 
                    weight: 1,
                    opacity: 1,
                    color: 'white',
                    dashArray: '3',
                    fillOpacity: 0.2
                };
            }

            function styleHighlight(feature) {
                return {
                    fillColor: '#ff9800', 
                    weight: 3,
                    color: '#666',
                    dashArray: '',
                    fillOpacity: 0.6
                };
            }

            function onEachFeature(feature, layer) {
                layer.on({
                    click: function(e) {
                        if (highlightedLayer) {
                            geoJsonWilayah.resetStyle(highlightedLayer);
                        }
                        highlightedLayer = e.target;
                        e.target.setStyle(styleHighlight());

                        var props = feature.properties;
                        var populasi = new Intl.NumberFormat('id-ID').format(props.jumlah_penduduk || 0);
                        
                        var popupContent = `
                            <div class="text-center p-2">
                                <h6 class="fw-bold mb-1" style="color: #17215c;">Kecamatan ${props.nama}</h6>
                                <hr class="my-1">
                                <span class="text-muted small">Jumlah Penduduk:</span><br>
                                <strong class="fs-5 text-success">${populasi}</strong> <small>Jiwa</small>
                            </div>
                        `;
                        layer.bindPopup(popupContent).openPopup();
                    }
                });
            }

            geoJsonWilayah = L.geoJSON(data, {
                style: styleDefault,
                onEachFeature: onEachFeature
            }).addTo(wilayahLayer);

        })
        .catch(err => console.log("Batas wilayah error:", err));

    // ----------------------------------------------------------------
    // 6. FITUR ADMIN: KLIK PETA UNTUK TAMBAH
    // ----------------------------------------------------------------
    if (typeof isAdmin !== 'undefined' && isAdmin) {
        var tempMarker = null;

        map.on('click', function(e) {
            if (tempMarker) map.removeLayer(tempMarker);

            var lat = e.latlng.lat;
            var lng = e.latlng.lng;

            tempMarker = L.marker([lat, lng], {draggable: true}).addTo(map);
            
            var modalElement = document.getElementById('modalTambahRS');
            if (modalElement) {
                if(document.getElementById('input-lat')) document.getElementById('input-lat').value = lat.toFixed(6);
                if(document.getElementById('input-lng')) document.getElementById('input-lng').value = lng.toFixed(6);

                var modal = new bootstrap.Modal(modalElement);
                modal.show();
            }

            tempMarker.on('dragend', function(event) {
                var position = event.target.getLatLng();
                if(document.getElementById('input-lat')) document.getElementById('input-lat').value = position.lat.toFixed(6);
                if(document.getElementById('input-lng')) document.getElementById('input-lng').value = position.lng.toFixed(6);
            });
        });
    }

    // ----------------------------------------------------------------
    // 7. FUNGSI PENCARIAN & SIDEBAR
    // ----------------------------------------------------------------
    const searchInput = document.getElementById('searchRS'); 
    const listContainer = document.getElementById('rs-list-container');

    function renderRSList(features) {
        if (!listContainer) return;
        listContainer.innerHTML = '';
        
        if(!features || features.length === 0) {
            listContainer.innerHTML = '<div class="text-center text-muted p-3"><small>Data tidak ditemukan.</small></div>';
            return;
        }

        features.forEach(f => {
            var p = f.properties;
            var lat = f.geometry.coordinates[1];
            var lng = f.geometry.coordinates[0];

            var item = document.createElement('div');
            item.className = 'p-3 mb-2 bg-white border rounded shadow-sm rs-card-item';
            item.style.cursor = 'pointer';
            
            item.innerHTML = `
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1 fw-bold text-dark" style="font-size: 0.95rem;">${p.nama}</h6>
                        <div class="text-muted small text-truncate" style="max-width: 180px;">
                            <i class="fa fa-map-pin me-1 text-danger"></i> ${p.alamat}
                        </div>
                    </div>
                    <i class="fa fa-chevron-right text-muted small"></i>
                </div>
            `;
            
            item.onmouseover = function() { this.classList.add('bg-light'); };
            item.onmouseout = function() { this.classList.remove('bg-light'); };

            item.addEventListener('click', () => {
                map.setView([lat, lng], 17);
                
                // Gunakan popup yang sama dengan marker
                // Kita trigger click pada marker secara programmatically (agak kompleks di leaflet vanilla)
                // Atau buat popup baru yang mirip:
                L.popup({offset: [0, -30]})
                    .setLatLng([lat, lng])
                    .setContent(`
                        <div class="text-center p-2">
                            <h6 class="fw-bold mb-1">${p.nama}</h6>
                        </div>
                    `)
                    .openOn(map);
            });

            listContainer.appendChild(item);
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            var keyword = e.target.value.toLowerCase();
            var filtered = allRSData.filter(f => {
                var nama = f.properties.nama ? f.properties.nama.toLowerCase() : '';
                var alamat = f.properties.alamat ? f.properties.alamat.toLowerCase() : '';
                return nama.includes(keyword) || alamat.includes(keyword);
            });
            renderRSList(filtered);
        });
    }

});