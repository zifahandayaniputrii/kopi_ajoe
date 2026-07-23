<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Kopi Ajoe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-ajoe-black { background-color: #1a1a1a; }
        .text-ajoe-red { color: #d32f2f; }
        .bg-ajoe-red { background-color: #d32f2f; }
        .border-ajoe-red { border-color: #d32f2f; }
    </style>
</head>
<body class="relative flex items-center justify-center min-h-screen p-4 overflow-hidden bg-black">
    
    <!-- Background Full Logo Kopi Ajoe (Dibuat Bentuk Bulat/Lingkaran Agar Bagian Putih Kotaknya Hilang) -->
    <div class="absolute inset-0 z-0 flex items-center justify-center overflow-hidden">
        <div class="relative w-[150vw] h-[150vw] sm:w-[90vh] sm:h-[90vh] rounded-full overflow-hidden shadow-2xl flex items-center justify-center">
            <img src="{{ asset('img/logo.png') }}" onerror="this.src='{{ asset('img/logo-ajoe.jpeg') }}'" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/60"></div>
        </div>
    </div>

    <!-- Card Login di Atas Background -->
    <div class="relative z-10 bg-white p-8 rounded-none shadow-2xl border-t-8 border-ajoe-black w-full max-w-sm">
        <h1 class="text-2xl font-black mb-6 text-center text-ajoe-black uppercase tracking-tight">Login Kopi Ajoe</h1>
        
        @if($errors->any())
            <div class="bg-red-100 text-red-600 p-3 rounded mb-4 text-sm font-bold">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST" class="space-y-4">
            @csrf
            
            <!-- Pilihan Role Menggunakan Dropdown Select (Panah Ke Bawah) -->
            <div>
                <label class="block text-sm font-bold text-gray-700">Pilih Role</label>
                <div class="relative mt-1">
                    <select name="role" class="w-full p-2.5 border-2 border-gray-300 focus:border-ajoe-black outline-none bg-white appearance-none font-bold text-gray-700 cursor-pointer rounded-none" required>
                        <option value="admin">Admin</option>
                        <option value="barista">Barista</option>
                    </select>
                    <!-- Icon Panah Custom di Kanan Select -->
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-700">
                        <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700">Email</label>
                <input type="email" name="email" class="w-full mt-1 p-2 border-2 border-gray-300 focus:border-ajoe-black outline-none" required>
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700">Password</label>
                <input type="password" name="password" class="w-full mt-1 p-2 border-2 border-gray-300 focus:border-ajoe-black outline-none" required>
            </div>
            
            <button type="submit" class="w-full bg-ajoe-black text-white p-2 font-bold hover:bg-gray-800 transition uppercase">
                Masuk
            </button>
        </form>

        <!-- Tombol Kembali -->
        <a href="/" class="block text-center mt-4 text-sm font-bold text-ajoe-red hover:underline uppercase tracking-widest">
            ← Kembali ke Beranda
        </a>
    </div>
</body>
</html>