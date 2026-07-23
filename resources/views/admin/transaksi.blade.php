@extends('layouts.admin') {{-- Sesuaikan dengan layout admin Anda --}}

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Laporan Transaksi</h1>
    
    <!-- FILTER & EXPORT CARD -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4 position-relative" style="z-index: 10;">
        <div class="row g-3 align-items-end">
            
            <!-- FORM FILTER & RESET -->
            <form action="{{ route('admin.transaksi') }}" method="GET" class="col-md-8 row g-3 align-items-end m-0 p-0">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="form-control rounded-3">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" class="form-control rounded-3">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-dark rounded-3 px-3 shadow-sm w-100">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.transaksi') }}" class="btn btn-light border rounded-3 px-3 d-flex align-items-center justify-content-center text-decoration-none" title="Reset Filter">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </form>

            <!-- TOMBOL DOWNLOAD EXCEL (Membawa parameter tanggal jika sedang difilter) -->
            <div class="col-md-4 d-flex align-items-end justify-content-end m-0 p-0">
                <a href="{{ route('admin.transaksi', ['tanggal_mulai' => request('tanggal_mulai'), 'tanggal_selesai' => request('tanggal_selesai'), 'export' => 'excel']) }}" class="btn btn-success rounded-3 px-4 shadow-sm w-100 py-2 text-decoration-none text-center">
                    <i class="bi bi-file-earmark-excel me-1"></i> Download Excel
                </a>
            </div>

        </div>
    </div>

    <!-- TABEL DATA TRANSAKSI -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Nama Unit</th>
                        <th>Area Monitoring</th>
                        <th>Varian Menu</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataTransaksi as $trx)
                    <tr>
                        <td>{{ $trx->id_penjualan }}</td>
                        <td>{{ $trx->created_at }}</td>
                        <td>{{ $trx->nama_kendaraan }}</td>
                        <td>{{ $trx->area_monitoring }}</td>
                        <td>{{ $trx->nama_produk }}</td>
                        <td>Rp {{ number_format($trx->harga, 0, ',', '.') }}</td>
                        <td>{{ $trx->jumlah }}</td>
                        <td>Rp {{ number_format($trx->total_pendapatan, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada data transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="mt-3">
            {{ $dataTransaksi->links() }}
        </div>
    </div>
</div>
@endsection