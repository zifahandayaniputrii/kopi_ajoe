

<?php $__env->startSection('content'); ?>
<div class="px-4 py-3" style="max-width: 1200px; margin: 0 auto;">
    
    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">🗺️ Peta Pelacakan Gerobak</h4>
            <p class="text-muted small mb-0">Aktifkan pelacakan untuk membagikan posisi real-time gerobak Anda ke pelanggan.</p>
        </div>
    </div>

    <!-- KONTROL & PETA -->
    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
        
        <!-- Tombol Kontrol GPS -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 pb-3 border-bottom">
            <div>
                <h5 class="fw-bold mb-1">Status GPS: <span id="status-gps" class="text-danger">Nonaktif</span></h5>
                <p class="text-muted small mb-0">Gerobak ID: <strong><?php echo e($myGerobak->id_kendaraan ?? '-'); ?></strong></p>
            </div>
            <div class="d-flex gap-2">
                <button id="btn-mulai" class="btn btn-success fw-bold px-4 py-2 shadow-sm">
                    🟢 Mulai Berbagi Lokasi
                </button>
                <button id="btn-berhenti" class="btn btn-danger fw-bold px-4 py-2 shadow-sm" disabled>
                    🔴 Hentikan Lokasi
                </button>
            </div>
        </div>

        <!-- Elemen Peta Leaflet (Dipaksa Tinggi & Lebarnya) -->
        <div style="position: relative; width: 100%; height: 450px;">
            <div id="map" class="rounded-4 shadow-sm border" style="width: 100%; height: 100%; z-index: 1;"></div>
        </div>

    </div>

</div>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

<!-- Leaflet JavaScript -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        let initialLat = <?php echo e($myGerobak->latitude ?? -0.9471); ?>;
        let initialLng = <?php echo e($myGerobak->longitude ?? 100.4172); ?>;

        // Inisialisasi Peta
        let map = L.map('map').setView([initialLat, initialLng], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        let marker = L.marker([initialLat, initialLng]).addTo(map)
            .bindPopup("<b>Posisi Gerobak Anda Saat Ini</b>").openPopup();

        let watchId;
        const btnMulai = document.getElementById('btn-mulai');
        const btnBerhenti = document.getElementById('btn-berhenti');
        const statusGps = document.getElementById('status-gps');

        btnMulai.addEventListener('click', function() {
            if (navigator.geolocation) {
                statusGps.textContent = "Mencari sinyal GPS...";
                statusGps.className = "text-warning fw-bold";

                watchId = navigator.geolocation.watchPosition(function(position) {
                    let lat = position.coords.latitude;
                    let lng = position.coords.longitude;

                    marker.setLatLng([lat, lng]);
                    map.setView([lat, lng], 16);

                    statusGps.textContent = "Aktif (Berbagi Real-time)";
                    statusGps.className = "text-success fw-bold";

                    updateKoordinatServer(lat, lng);

                }, function(error) {
                    alert("Gagal mendeteksi GPS: " + error.message);
                    statusGps.textContent = "Gagal Mendapatkan GPS";
                    statusGps.className = "text-danger fw-bold";
                }, {
                    enableHighAccuracy: true,
                    maximumAge: 0,
                    timeout: 10000
                });

                btnMulai.disabled = true;
                btnBerhenti.disabled = false;
            } else {
                alert("Browser Anda tidak Mendukung Fitur Geolocation.");
            }
        });

        btnBerhenti.addEventListener('click', function() {
            if (watchId) {
                navigator.geolocation.clearWatch(watchId);
            }
            btnMulai.disabled = false;
            btnBerhenti.disabled = true;
            statusGps.textContent = "Nonaktif";
            statusGps.className = "text-danger fw-bold";
        });

        function updateKoordinatServer(lat, lng) {
            fetch("<?php echo e(route('barista.updateLokasi')); ?>", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"
                },
                body: JSON.stringify({ latitude: lat, longitude: lng })
            })
            .then(response => response.json())
            .then(data => {
                console.log("Lokasi diperbarui di server:", data);
            })
            .catch(error => {
                console.error("Error memperbarui lokasi:", error);
            });
        }
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.barista', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xamppp\htdocs\kopi-ajoe-app\resources\views/barista/peta.blade.php ENDPATH**/ ?>