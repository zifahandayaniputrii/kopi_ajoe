<!DOCTYPE html>
<html>
<head>
    <title>GPS Tracker Barista</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex flex-col items-center justify-center p-6">
    <div class="bg-white p-8 rounded-2xl shadow-xl text-center w-full max-w-sm">
        <div class="text-6xl mb-4">📍</div>
        <h1 class="text-xl font-bold text-gray-800">Sistem Pelacak Barista</h1>
        <p id="status" class="text-sm text-gray-500 mt-2">Menunggu izin lokasi...</p>
        <div id="coords" class="mt-4 font-mono text-xs text-blue-600 break-all"></div>
    </div>

    <script>
        function sendLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition((pos) => {
                    const lat = pos.coords.latitude;
                    const lng = pos.coords.longitude;
                    
                    document.getElementById('status').innerText = "Sedang mengirim lokasi...";
                    document.getElementById('coords').innerText = `Lat: ${lat}, Lng: ${lng}`;

                    fetch('/api/update-lokasi', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                           // 'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ id: 'KD001', lat: lat, lng: lng })
                    }).then(() => {
                        document.getElementById('status').innerText = "Lokasi terkirim!";
                    });
                }, (err) => {
                    document.getElementById('status').innerText = "Error: " + err.message;
                }, { enableHighAccuracy: true });

                // Di dalam script di barista/track.blade.php
const idGerobak = "{{ session('id_kendaraan') }}"; // Otomatis terisi saat login

// Lalu kirim ke API seperti biasa
fetch('/api/update-lokasi', {
    method: 'POST',
    // ... header & body ...
    body: JSON.stringify({
        id: idGerobak, // ID diambil dari session, bukan input manual
        lat: pos.coords.latitude,
        lng: pos.coords.longitude
    })
});
            }
        }

        // Update setiap 15 detik
        setInterval(sendLocation, 15000);
        sendLocation(); // Jalankan sekali di awal
    </script>
</body>
</html>