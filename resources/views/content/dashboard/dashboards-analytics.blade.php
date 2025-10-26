@extends('layouts.contentNavbarLayout')

@section('title', 'Dashboard - Analytics')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}">
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
@endsection

@section('page-script')
    <script src="{{ asset('assets/js/dashboards-analytics.js') }}"></script>
    <script src="{{ asset('assets/js/pages/dashboards.js') }}"></script>
@endsection

@section('content')
    <div class="d-none" data-barang-terlaris="{{ $barang_terlaris }}"
        data-bulan="{{ \Carbon\Carbon::now()->translatedFormat('F') }}" id="barang_terlaris"></div>

    {{-- ===== RINGKASAN DATA ===== --}}
    <div class="row">
        <div class="col-lg-3 col-md-3 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="avatar flex-shrink-0 mb-2">
                        <span class="avatar-initial rounded bg-label-primary"><i class="bx bxs-package"></i></span>
                    </div>
                    <span class="fw-semibold d-block mb-1">Barang</span>
                    <h3 class="card-title mb-2">{{ $count->barang }}</h3>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-3 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="avatar flex-shrink-0 mb-2">
                        <span class="avatar-initial rounded bg-label-success"><i class="bx bx-down-arrow-alt"></i></span>
                    </div>
                    <span class="fw-semibold d-block mb-1">Transaksi Penjualan</span>
                    <h3 class="card-title mb-2">{{ $count->transaksi_penjualan }}</h3>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-3 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="avatar flex-shrink-0 mb-2">
                        <span class="avatar-initial rounded bg-label-danger"><i class="bx bx-up-arrow-alt"></i></span>
                    </div>
                    <span class="fw-semibold d-block mb-1">Transaksi Pembelian</span>
                    <h3 class="card-title mb-2">{{ $count->transaksi_pembelian }}</h3>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-3 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="avatar flex-shrink-0 mb-2">
                        <span class="avatar-initial rounded bg-label-info"><i class="fa-solid fa-user-group"></i></span>
                    </div>
                    <span class="fw-semibold d-block mb-1">Supplier</span>
                    <h3 class="card-title mb-2">{{ $count->supplier }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== TOTAL TRX BULANAN ===== --}}
    <div class="row">
        <div class="col-lg-4 col-md-4 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <span class="fw-semibold d-block mb-1">Total Pembelian Bulan Ini</span>
                    <hr>
                    <h3 class="card-title mb-2">
                        Rp. {{ number_format($total_trx->total_pembelian, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <span class="fw-semibold d-block mb-1">Total Penjualan Bulan Ini</span>
                    <hr>
                    <h3 class="card-title mb-2">Rp. {{ number_format($total_trx->total_penjualan, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <span class="fw-semibold d-block mb-1">Pendapatan Bulanan</span>
                    <hr>
                    <h3 class="card-title mb-2">
                        Rp. {{ number_format($total_trx->total_pendapatan_bulanan, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== GRAFIK DAN SAFETY STOCK ===== --}}
    <div class="row">
        {{-- ==== Grafik Barang Terlaris ==== --}}
        <div class="col-md-6 col-12">
            <div class="card">
                <div class="card-body">
                    <span class="fw-semibold d-block mb-1">Barang Terlaris</span>
                    <hr>
                    <div id="totalRevenueChart" class="px-2" style="min-height: 315px;"></div>

                    {{-- Jika tidak ada data tampil teks info --}}
                    @if ($barang_terlaris->isEmpty())
                        <div class="text-center text-muted py-4">
                            <i class="bx bx-line-chart"></i><br>
                            Tidak ada data penjualan bulan ini untuk ditampilkan.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ==== Barang di bawah Safety Stock ==== --}}
        <div class="col-md-6 col-12">
            @if ($barangs->isNotEmpty())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Peringatan!</strong> Persediaan dibawah safety stock. Harap menambahkan persediaan kembali.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @else
                <div class="alert alert-info" role="alert">
                    Semua stok barang berada di atas safety stock ✅
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <span class="fw-semibold d-flex justify-content-between mb-1">
                        <span>Barang Dibawah Safety Stock</span>
                        <select id="supplier" class="select2 form-select w-50" name="supplier">
                            <option value="">All Supplier</option>
                            @foreach ($suppliers as $item)
                                <option value="{{ $item->id }}" @selected(old('supplier') == $item->id)>
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                    </span>
                    <hr>
                    <div class="table-responsive text-nowrap">
                        <table class="table">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Barang</th>
                                    <th>Stok</th>
                                    <th>Safety Stock</th>
                                    <th>Satuan</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @forelse ($barangs as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->barang->nama }}</td>
                                        <td class="text-danger">{{ $item->barang->stok }}</td>
                                        <td>{{ $item->ss }}</td>
                                        <td>{{ $item->barang->satuan->nama }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">Tidak ada barang di bawah safety stock</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection