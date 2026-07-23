<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kopi Ajoe - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        body { background: #f9f7f2; font-family: sans-serif; }
        #map { height: 350px; width: 100%; border-radius: 20px; z-index: 1; }
        
        .leaflet-popup-content-wrapper {
            background: #18181b;
            color: white;
            border-radius: 20px;
            padding: 0;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
        }
        .leaflet-popup-content {
            margin: 0;
            line-height: normal;
            width: 260px !important;
        }
        .leaflet-popup-tip {
            background: #18181b;
        }
    </style>
</head>
<body class="pb-24">

    <!-- Header dengan Teks Sapaan "Selamat datang, teman ajoe" yang Lebih Besar & Jelas -->
    <div class="relative bg-[#18181b] text-white rounded-b-3xl shadow-xl overflow-hidden border-b-4 border-red-600">
        <!-- Aksen Elemen Background Abstrak (Watermark/Glow Khas) -->
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-red-600/20 rounded-full blur-2xl pointer-events-none"></div>
        <div class="absolute left-1/3 -bottom-10 w-32 h-32 bg-amber-600/10 rounded-full blur-xl pointer-events-none"></div>

        <div class="relative p-6 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <!-- Logo dengan Bingkai Merah Khas Ajoe -->
                <div class="relative p-0.5 bg-gradient-to-tr from-red-600 to-amber-500 rounded-2xl shadow-md">
                    <img src="{{ asset('img/logo.png') }}" onerror="this.src='{{ asset('img/logo-ajoe.jpeg') }}'" class="w-16 h-16 object-cover rounded-[14px] bg-black">
                </div>
                <div>
                    <h1 class="text-2xl font-black tracking-tight text-white">Kopi Ajoe</h1>
                    <p class="text-xs text-red-400 font-semibold mt-0.5 tracking-wide">Selamat datang, teman ajoe</p>
                </div>
            </div>
            <a href="/login" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold shadow-lg shadow-red-600/30 transition transform active:scale-95 flex items-center gap-1.5">
                <span>Login</span>
            </a>
        </div>
    </div>

    <div class="p-4 space-y-4">
        <!-- 1. Banner Info Kopi Ajoe Terdekat (Radius 0 - 2000 meter) -->
        <div class="bg-gradient-to-r from-gray-900 to-zinc-800 text-white p-4 rounded-2xl shadow-sm border border-zinc-700">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[10px] bg-red-600 px-2 py-0.5 rounded-full font-bold uppercase tracking-wider">RADIUS 0 - 2000 METER</span>
                <span id="count-badge" class="text-xs text-emerald-400 font-bold">Mendeteksi lokasi...</span>
            </div>
            <h2 id="nearest-title" class="font-bold text-sm tracking-tight text-white">Mencari Kopi Ajoe terdekat...</h2>
            <p id="nearest-area" class="text-xs text-gray-400 mt-0.5">Mohon izinkan akses lokasi (GPS) pada browser Anda.</p>
            
            <!-- Tombol Interaktif Daftar Kopi Ajoe Terdekat -->
            <button onclick="toggleNearestList()" id="btn-toggle-list" class="mt-3 w-full bg-zinc-800 hover:bg-zinc-700 text-zinc-200 border border-zinc-600 text-xs font-bold py-2 px-3 rounded-xl transition flex items-center justify-center gap-1 hidden">
                <span>Lihat Daftar Kopi Ajoe Terdekat dari Lokasimu</span> <span>▼</span>
            </button>
        </div>

        <!-- 2. Container Daftar List Kopi Ajoe Terdekat -->
        <div id="container-nearest-list" class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 hidden">
            <h3 class="font-bold text-xs text-gray-700 mb-3 uppercase tracking-wider">Daftar Kopi Ajoe dalam Radius 2000m:</h3>
            <div id="list-nearest-items" class="space-y-2">
                <!-- Javascript mengisi list secara dinamis -->
            </div>
        </div>

        <!-- 3. Peta Monitoring -->
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="font-bold mb-2 text-sm text-gray-700">Lokasi Armada Kopi Ajoe</h2>
            <p class="text-xs text-gray-400 mb-2">Klik ikon gerobak di peta untuk melihat detail stok</p>
            <div id="map"></div>
        </div>

        <!-- 4. Menu Produk -->
        <div>
            <h3 class="font-bold mb-3 text-gray-800">Menu Tersedia</h3>
            <div class="flex gap-4 overflow-x-auto pb-2 scrollbar-hide">
                @php
                    $fotoMap = [
                        "Kopi Susu Strong"        => "kopi-susu-strong.png",
                        "Kopi Susu Butter"        => "kopi-susu-butter.png",
                        "Kopi Susu Soft"          => "kopi-susu-soft.png",
                        "Americano Mixed Berry"   => "americano-mixed-berry.png",
                        "Es Mangga Ajoe"          => "es-mangga-ajoe.png",
                        "Greentea Ice"            => "greentea-ice.png",
                        "Chocolate Ice"           => "chocolate-ice.png"
                    ];
                @endphp

                @foreach($stokData->unique('nama_produk') as $item)
                    @php
                        $namaFile = $fotoMap[$item->nama_produk] ?? 'default.jpg';
                    @endphp
                    <div class="min-w-[120px] bg-white p-3 rounded-2xl shadow-sm border border-gray-100 flex-shrink-0">
                        <img src="{{ asset('img/' . $namaFile) }}" 
                             onerror="this.src='{{ asset('img/default.jpg') }}'"
                             class="w-full h-20 object-cover rounded-xl mb-2">
                        <h4 class="text-xs font-bold text-gray-800 truncate">{{ $item->nama_produk }}</h4>
                        <p class="text-red-600 font-bold text-xs mt-1">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const gerobaks = {!! json_encode($gerobaks) !!};
        const stokData = {!! json_encode($stokData ?? []) !!};

        const map = L.map('map', { zoomControl: false }).setView([-0.9492, 100.3543], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        const gerobakIcon = L.icon({
            iconUrl: '{{ asset("img/gerobak.png") }}',
            iconSize: [40, 40],
            iconAnchor: [20, 40]
        });

        const userIcon = L.icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/512/149/149059.png',
            iconSize: [30, 30],
            iconAnchor: [15, 15]
        });

        let markerList = {};

        function calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371; 
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = 
                Math.sin(dLat/2) * Math.sin(dLat/2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * 
                Math.sin(dLon/2) * Math.sin(dLon/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return R * c; 
        }

        // Render Marker Gerobak ke Peta
        gerobaks.forEach(g => {
            if(g.latitude && g.longitude) {
                const filtered = stokData.filter(s => String(s.id_kendaraan) === String(g.id_kendaraan));
                
                let menuHtml = `
                    <div style="font-family: sans-serif; overflow: hidden; border-radius: 20px;">
                        <div style="background: #27272a; padding: 12px 14px; display: flex; align-items: center; gap: 8px; border-bottom: 1px solid #3f3f46;">
                            <span style="font-size: 10px; font-weight: bold; padding: 3px 8px; border-radius: 9999px; background: #059669; color: white;">
                                Aktif
                            </span>
                            <span style="color: #f4f4f5; font-size: 11px; font-weight: bold; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                ${g.area_monitoring ?? 'Jalan Operasional'}
                            </span>
                        </div>
                        <div style="padding: 12px; background: #18181b; color: white;">
                            <div style="font-weight: 900; font-size: 14px; margin-bottom: 2px; color: #fff;">${g.nama_kendaraan}</div>
                            <p style="font-size: 10px; color: #a1a1aa; margin-bottom: 10px;">Daftar Stok Produk Tersedia:</p>
                            <div style="max-height: 150px; overflow-y: auto; display: flex; flex-direction: column; gap: 6px; padding-right: 4px;">
                `;

                if(filtered.length > 0) {
                    filtered.forEach(i => {
                        const hargaFormat = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(i.harga || 0);
                        menuHtml += `
                            <div style="display: flex; align-items: center; justify-content: space-between; background: #27272a; padding: 6px 10px; border-radius: 10px;">
                                <div>
                                    <div style="font-weight: bold; font-size: 11px; color: #f4f4f5;">${i.nama_produk}</div>
                                    <div style="color: #f87171; font-weight: bold; font-size: 10px;">${hargaFormat}</div>
                                </div>
                                <div style="text-align: right; font-size: 10px; font-weight: bold; background: #3f3f46; color: #fff; padding: 2px 6px; border-radius: 6px;">
                                    ${i.jumlah ?? 0} Cup
                                </div>
                            </div>
                        `;
                    });
                } else {
                    menuHtml += `<p style="font-size: 11px; color: #ef4444; text-align: center; margin: 10px 0; font-weight: bold;">Yah, stok kosong di gerobak ini :(</p>`;
                }

                menuHtml += `
                            </div>
                            <a href="https://www.google.com/maps/dir/?api=1&destination=${g.latitude},${g.longitude}" target="_blank" style="display: block; text-align: center; background: #2563eb; color: white; padding: 8px; border-radius: 12px; font-size: 11px; font-weight: bold; text-decoration: none; margin-top: 12px;">
                                Buka Petunjuk Arah 📍
                            </a>
                        </div>
                    </div>
                `;

                let marker = L.marker([g.latitude, g.longitude], { icon: gerobakIcon })
                              .addTo(map)
                              .bindPopup(menuHtml);
                
                markerList[g.id_kendaraan] = marker;
            }
        });

        function toggleNearestList() {
            const container = document.getElementById('container-nearest-list');
            container.classList.toggle('hidden');
        }

        function focusToGerobak(lat, lng, idKendaraan) {
            map.setView([lat, lng], 16); 
            if (markerList[idKendaraan]) {
                markerList[idKendaraan].openPopup(); 
            }
            document.getElementById('map').scrollIntoView({ behavior: 'smooth' });
        }

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(position => {
                const userLat = position.coords.latitude;
                const userLng = position.coords.longitude;

                L.marker([userLat, userLng], { icon: userIcon })
                 .addTo(map)
                 .bindPopup("<b>Lokasi Anda Sekarang</b>")
                 .openPopup();

                let gerobakList = [];

                gerobaks.forEach(g => {
                    if(g.latitude && g.longitude) {
                        const dist = calculateDistance(userLat, userLng, g.latitude, g.longitude);
                        gerobakList.push({ ...g, distance: dist });
                    }
                });

                gerobakList.sort((a, b) => a.distance - b.distance);

                const nearbyList = gerobakList.filter(g => g.distance <= 2.0);
                const closestAny = nearbyList.length > 0 ? nearbyList[0] : (gerobakList.length > 0 ? gerobakList[0] : null);

                if (nearbyList.length > 0) {
                    const nearest = nearbyList[0];
                    const distText = nearest.distance < 1 
                        ? Math.round(nearest.distance * 1000) + " meter darimu" 
                        : nearest.distance.toFixed(1) + " km darimu";

                    document.getElementById('count-badge').innerText = `Ada ${nearbyList.length} Kopi Ajoe`;
                    document.getElementById('nearest-title').innerText = `${nearest.nama_kendaraan} (${distText})`;
                    document.getElementById('nearest-area').innerText = `Area: ${nearest.area_monitoring || 'Jalan Operasional'}`;
                    
                    document.getElementById('btn-toggle-list').classList.remove('hidden');
                    
                    let htmlList = '';
                    nearbyList.forEach(item => {
                        const dText = item.distance < 1 ? Math.round(item.distance * 1000) + " m" : item.distance.toFixed(1) + " km";
                        htmlList += `
                            <div onclick="focusToGerobak(${item.latitude}, ${item.longitude}, '${item.id_kendaraan}')" class="flex items-center justify-between p-3 bg-gray-50 hover:bg-red-50 rounded-xl cursor-pointer border border-gray-100 transition shadow-sm">
                                <div>
                                    <h4 class="font-bold text-xs text-gray-800">${item.nama_kendaraan}</h4>
                                    <p class="text-[10px] text-gray-500">${item.area_monitoring ?? 'Area Operasional'}</p>
                                </div>
                                <div class="text-right">
                                    <span class="text-[10px] bg-red-100 text-red-600 font-bold px-2 py-0.5 rounded-full">${dText}</span>
                                </div>
                            </div>
                        `;
                    });
                    document.getElementById('list-nearest-items').innerHTML = htmlList;

                    map.setView([userLat, userLng], 14);
                } else if (closestAny) {
                    const distText = closestAny.distance < 1 
                        ? Math.round(closestAny.distance * 1000) + " meter darimu" 
                        : closestAny.distance.toFixed(1) + " km darimu";

                    document.getElementById('count-badge').innerText = "0 Kopi Ajoe";
                    document.getElementById('nearest-title').innerText = `Terdekat: ${closestAny.nama_kendaraan} (${distText})`;
                    document.getElementById('nearest-area').innerText = "Diluar radius 2000 meter dari lokasimu saat ini.";
                    map.setView([userLat, userLng], 13);
                } else {
                    document.getElementById('count-badge').innerText = "0 Kopi Ajoe";
                    document.getElementById('nearest-title').innerText = "Yah, tidak ada Kopi Ajoe di dekatmu :(";
                    document.getElementById('nearest-area').innerText = "Belum ada armada yang aktif saat ini.";
                }

            }, error => {
                document.getElementById('count-badge').innerText = "GPS Nonaktif";
                document.getElementById('nearest-title').innerText = "Akses Lokasi Ditolak";
                document.getElementById('nearest-area').innerText = "Aktifkan GPS/Lokasi untuk melihat Kopi Ajoe terdekat.";
            });
        } else {
            document.getElementById('count-badge').innerText = "Tidak Didukung";
            document.getElementById('nearest-title').innerText = "GPS Tidak Didukung";
            document.getElementById('nearest-area').innerText = "Browser Anda tidak mendukung deteksi lokasi.";
        }
    </script>
</body>
</html>