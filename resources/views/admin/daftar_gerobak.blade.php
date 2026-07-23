<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Armada Gerobak - Kopi Ajoe</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 p-8 min-h-screen">

    <div class="max-w-4xl mx-auto space-y-6">
        
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <h1 class="text-2xl font-bold text-gray-800">Master Data Armada Gerobak Keliling</h1>
            <p class="text-sm text-gray-500 mt-1">Menampilkan daftar seluruh unit kendaraan Kopi Ajoe yang terdaftar aktif di dalam database.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="bg-gray-50 text-gray-700 uppercase text-xs border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 font-bold">ID Kendaraan</th>
                        <th class="px-6 py-4 font-bold">Nama Unit Gerobak Keliling</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($gerobak as $g)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-mono font-medium text-gray-900">{{ $g->id_kendaraan }}</td>
                        <td class="px-6 py-4 text-gray-800 font-semibold">{{ $g->nama_kendaraan }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-start">
            <a href="/admin/dashboard" class="bg-gray-600 hover:bg-gray-700 text-white text-xs font-semibold px-5 py-2.5 rounded-lg transition-colors flex items-center gap-1.5 shadow-sm">
                ⬅️ Kembali ke Dashboard
            </a>
        </div>

    </div>

</body>
</html>