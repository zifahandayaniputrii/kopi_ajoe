@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    
    <!-- HEADER HALAMAN -->
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h3 class="fw-bold mb-1">Peta Monitoring Armada Kopi Ajoe</h3>
            <p class="text-muted small mb-0">Cari lokasi via input pencarian, klik peta, dan perbarui titik koordinat armada gerobak/barista.</p>
        </div>
        <button type="button" class="btn btn-dark shadow-sm px-4 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#modalTambahLokasi">
            <i class="bi bi-geo-alt-fill me-2"></i>Atur Titik Koordinat
        </button>
    </div>

    <!-- NOTIFIKASI BERHASIL -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- KOTAK PETA & SEARCH BAR MANUAL -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-3 mb-4">
        
        <div class="row mb-3 position-relative">
            <div class="col-md-6">
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-light border-end-0 rounded-start-3">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" id="searchInput" class="form-control border-start-0 bg-light" placeholder="Ketik nama jalan/tempat (Contoh: Ulak Karang)..." autocomplete="off">
                    <button class="btn btn-dark rounded-end-3 px-3" type="button" id="searchBtn">Cari</button>
                </div>
                <!-- Kotak Dropdown Hasil Pencarian -->
                <div id="searchResults" class="list-group position-absolute w-100 shadow-lg rounded-3 mt-1" style="z-index: 1050; max-height: 250px; overflow-y: auto; display: none;"></div>
            </div>
            <div class="col-md-6 d-flex align-items-center">
                <small class="text-muted">
                    <i class="bi bi-info-circle-fill text-primary me-1"></i> Pilih hasil pencarian atau <strong>klik langsung pada peta</strong> untuk mengisi koordinat otomatis.
                </small>
            </div>
        </div>

        <div id="map" style="height: 500px; border-radius: 12px; z-index: 1;"></div>
    </div>

</div>

<!-- MODAL UPDATE TITIK LOKASI ARMADA -->
<div class="modal fade" id="modalTambahLokasi" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <!-- Sesuaikan action route update koordinat gerobak Anda di sini -->
            <form action="{{ route('admin.gerobak.updateKoordinat') }}" method="POST">
                @csrf
                @method('PUT') 
                
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Perbarui Titik Koordinat Armada</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Pilih Armada / Kendaraan</label>
                        <select name="id_kendaraan" id="selectKendaraan" class="form-select rounded-3" required>
                            <option value="">-- Pilih Kendaraan --</option>
                            @foreach($gerobak as $g)
                                <option value="{{ $g->id_kendaraan }}">{{ $g->nama_kendaraan }} ({{ $g->area_monitoring }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Latitude</label>
                            <input type="text" id="latitude" name="latitude" class="form-control rounded-3 bg-light" placeholder="Otomatis terisi" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Longitude</label>
                            <input type="text" id="longitude" name="longitude" class="form-control rounded-3 bg-light" placeholder="Otomatis terisi" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark rounded-3 px-4">Simpan Koordinat</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- LEAFLET CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // 1. Inisialisasi Peta (Titik tengah default Padang)
        var map = L.map('map').setView([-0.9471, 100.3543], 13);

        // 2. Tile Layer OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var tempMarker = null;

        // 3. Tampilkan data gerobak yang sudah ada dari database
        var gerobakData = @json($gerobak);

        gerobakData.forEach(function(item) {
            if (item.latitude && item.longitude) {
                var popupContent = `<b>${item.nama_kendaraan}</b><br>Area: ${item.area_monitoring}<br>Status: ${item.status}`;
                L.marker([item.latitude, item.longitude]).addTo(map).bindPopup(popupContent);
            }
        });

        // 4. Fungsi Bersama: Set Koordinat, Munculkan Pop-up, dan Buka Modal Otomatis
        function handlePilihLokasi(lat, lng, labelNama) {
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;

            if (tempMarker) {
                tempMarker.setLatLng([lat, lng]);
            } else {
                tempMarker = L.marker([lat, lng], {draggable: true}).addTo(map);
                
                tempMarker.on('dragend', function(event) {
                    var position = tempMarker.getLatLng();
                    document.getElementById('latitude').value = position.lat;
                    document.getElementById('longitude').value = position.lng;
                });
            }

            // Langsung buka pop-up pada marker
            tempMarker.bindPopup(`<b>Lokasi Dipilih:</b><br>${labelNama}`).openPopup();
            map.setView([lat, lng], 16);

            // Langsung buka modal input form secara otomatis
            var modalElement = document.getElementById('modalTambahLokasi');
            var myModal = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
            myModal.show();
        }

        // 5. Fitur Klik Peta Langsung
        map.on('click', function(e) {
            handlePilihLokasi(e.latlng.lat, e.latlng.lng, "Titik Peta Dipilih Manual");
        });

        // 6. Fitur Pencarian Dinamis dengan Dropdown List
        var searchInput = document.getElementById('searchInput');
        var searchResults = document.getElementById('searchResults');
        var searchBtn = document.getElementById('searchBtn');

        function prosesPencarian() {
            var keyword = searchInput.value.trim();
            if (!keyword) return;

            var query = keyword.toLowerCase().includes('padang') ? keyword : keyword + ', Padang, West Sumatra';

            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    searchResults.innerHTML = '';
                    if (data && data.length > 0) {
                        searchResults.style.display = 'block';
                        data.forEach(item => {
                            var btnItem = document.createElement('button');
                            btnItem.type = 'button';
                            btnItem.className = 'list-group-item list-group-item-action small py-2';
                            btnItem.innerText = item.display_name;
                            
                            // Ketika item hasil pencarian diklik:
                            btnItem.addEventListener('click', function() {
                                var lat = parseFloat(item.lat);
                                var lon = parseFloat(item.lon);
                                handlePilihLokasi(lat, lon, item.display_name);
                                searchResults.style.display = 'none';
                                searchInput.value = item.display_name;
                            });

                            searchResults.appendChild(btnItem);
                        });
                    } else {
                        searchResults.style.display = 'block';
                        searchResults.innerHTML = '<div class="list-group-item small text-muted py-2">Lokasi tidak ditemukan.</div>';
                    }
                })
                .catch(err => {
                    console.error(err);
                });
        }

        searchBtn.addEventListener('click', prosesPencarian);
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                prosesPencarian();
            }
        });

        // Sembunyikan dropdown jika klik di luar
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.style.display = 'none';
            }
        });

        // 7. Cek parameter URL jika diarahkan dari Manajemen Akun
        const urlParams = new URLSearchParams(window.location.search);
        const targetIdKendaraan = urlParams.get('id_kendaraan');

        if (targetIdKendaraan) {
            var selectKendaraan = document.getElementById('selectKendaraan');
            if (selectKendaraan) {
                selectKendaraan.value = targetIdKendaraan;
            }
        }
    });
</script>
@endsection