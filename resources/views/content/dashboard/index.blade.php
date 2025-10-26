@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">
    <h4 class="mb-4">📊 Dashboard Sistem Persediaan</h4>

    {{-- Barang Di Bawah Safety Stock --}}
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5>Barang Di Bawah Safety Stock</h5>
            <a href="{{ route('barang.bawah.safety') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
        </div>
        <div class="card-body">
            @if($barangSafety->count() > 0)
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th>Stok</th>
                            <th>Safety Stock</th>
                            <th>Posisi</th>
                            <th>Supplier</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($barangSafety as $b)
                            <tr>
                                <td>{{ $b->nama_barang }}</td>
                                <td>{{ $b->stok_barang }}</td>
                                <td>{{ $b->safety_stock }}</td>
                                <td>{{ $b->posisi }}</td>
                                <td>{{ $b->supplier->nama ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted mb-0">✅ Semua barang aman, stok di atas safety stock.</p>
            @endif
        </div>
    </div>

    {{-- Barang Terlaris --}}
    <div class="card">
        <div class="card-header">
            <h5>Barang Terlaris</h5>
        </div>
        <div class="card-body">
            @if($barangTerlaris->count() > 0)
                <ul class="list-group">
                    @foreach($barangTerlaris as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $item->barang->nama_barang ?? '-' }}
                            <span class="badge bg-success">{{ $item->total_terjual }} terjual</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted mb-0">Belum ada data transaksi penjualan.</p>
            @endif
        </div>
    </div>
</div>
@endsection
