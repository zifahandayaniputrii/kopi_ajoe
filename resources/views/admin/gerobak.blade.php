@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Manajemen Data Gerobak</h3>
    <!-- Tombol Tambah Gerobak Baru -->
    <button class="btn btn-dark shadow-sm"><i class="bi bi-plus-lg me-2"></i>Tambah Gerobak</button>
</div>

<!-- Tabel Data Gerobak -->
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4 py-3" style="width: 5%">No</th>
                        <th class="py-3" style="width: 15%">Kode Unit</th>
                        <th class="py-3" style="width: 25%">Nama Barista</th>
                        <th class="py-3" style="width: 35%">Lokasi Mangkal (Padang)</th>
                        <th class="py-3 text-center" style="width: 20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data dummy yang ditulis statis berdasarkan data riil Kopi Ajoe -->
                    <script>
                        const dataGerobak = [
                            { no: 1, unit: "Gerobak stand 01", nama: "Alma x Dina", lokasi: "Ampang (didepan Gudang Ajoe)" },
                            { no: 2, unit: "U-Winfly 02", nama: "Sholeh x Syahrul Gunawan", lokasi: "Simpang Dishub" },
                            { no: 3, unit: "U-Winfly 09", nama: "Taufiqur x Luthfi", lokasi: "UIN Lubuk Lintah" },
                            { no: 4, unit: "U-Winfly 10", nama: "M Nuzul x Rifqi", lokasi: "di Depan Teratai Gor/Hermina Khatib" },
                            { no: 5, unit: "U-Winfly 12", nama: "M Hanif x Amy Yuda", lokasi: "di Depan Hotel My All Taplau" },
                            { no: 6, unit: "U-Winfly 11", nama: "Rafi x Zahwa Dani", lokasi: "di Tunggul Hitam/Halte BRI Khatib" },
                            { no: 7, unit: "Selis 13", nama: "Shindu x Fadlika", lokasi: "di Depan Basko Air Tawar/Al-Azhar Khatib" },
                            { no: 8, unit: "Gerobak stand 02", nama: "Mega Purnama S (Bunda Bilal)", lokasi: "di Depan Adelia Gn.Pangilun" },
                            { no: 9, unit: "U-Winfly 17", nama: "Muhammad Ikhsan", lokasi: "di Simp Masjid Al-Hakim" },
                            { no: 10, unit: "U-Winfly 08", nama: "Asril Tanjung", lokasi: "di Depan UNES/PU Khatib" },
                            { no: 11, unit: "U-Winfly 05", nama: "Syahrul Ramadhan", lokasi: "di Aciak Mart Pasar Baru" },
                            { no: 12, unit: "U-Winfly 20", nama: "Asri Maharyudha", lokasi: "di Depan BPOM Gm. Pangilun" },
                            { no: 13, unit: "U-Winfly 23", nama: "Rehan Nuari", lokasi: "di Depan RS BMC/Transmart Khatib" },
                            { no: 14, unit: "U-Winfly 21", nama: "Mario Putra", lokasi: "di Dpean Aciak Mart Balai baru" },
                            { no: 15, unit: "Selis 03", nama: "Randi Ahmat Dani", lokasi: "di Simp Haru/Pengadilan Khatib" },
                            { no: 16, unit: "U-Winfly 19", nama: "Muhammad Risqi", lokasi: "di Jalan Sisingamagaraja" },
                            { no: 17, unit: "Selis 01", nama: "Habbil Juanda Rezky", lokasi: "di Depan Kampus Upi" },
                            { no: 18, unit: "U-Winfly 14", nama: "Rahmat Marta", lokasi: "di Depan Pizza Hut Ayani" },
                            { no: 19, unit: "U-Winfly 04", nama: "Angga Maulana", lokasi: "di Depan RS Siti Rahmah" },
                            { no: 20, unit: "Selis 22", nama: "Nicholas Triananda Siagian", lokasi: "di Depan CFC Ulak Karang" }
                        ];

                        // Looping otomatis menggunakan JavaScript untuk merender baris tabel
                        dataGerobak.forEach(g => {
                            document.write(`
                                <tr>
                                    <td class="px-4 fw-medium text-secondary">${g.no}</td>
                                    <td><span class="badge bg-light text-dark border fw-semibold px-2 py-1">${g.unit}</span></td>
                                    <td class="fw-semibold">${g.nama}</td>
                                    <td class="text-muted"><i class="bi bi-geo-alt-fill text-danger me-1"></i> ${g.lokasi}</td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary me-1" title="Edit Data"><i class="bi bi-pencil-square"></i></button>
                                        <button class="btn btn-sm btn-outline-danger" title="Hapus Data"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                            `);
                        });
                    </script>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection