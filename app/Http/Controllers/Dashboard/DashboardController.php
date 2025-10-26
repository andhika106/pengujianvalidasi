<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Contoh data dummy biar tampil (nanti bisa diganti dari database)
        $count = (object)[
            'barang' => 15,
            'transaksi_penjualan' => 25,
            'transaksi_pembelian' => 10,
            'supplier' => 5
        ];

        $total_trx = (object)[
            'total_pembelian' => 2000000,
            'total_penjualan' => 3500000,
            'total_pendapatan_bulanan' => 1500000
        ];

        $barang_terlaris = 'Sabun Lifebuoy';
        $barangs = collect([]);
        $suppliers = collect([]);

        return view('content.dashboard.dashboards-analytics', compact('count', 'total_trx', 'barang_terlaris', 'barangs', 'suppliers'));
    }
}