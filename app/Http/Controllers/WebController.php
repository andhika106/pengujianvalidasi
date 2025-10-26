<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Models\TransaksiPembelian;
use App\Models\TransaksiPenjualan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class WebController extends Controller
{
    // ✅ DASHBOARD UTAMA
    public function index(Request $request)
    {
        // Ambil semua supplier untuk dropdown
        $suppliers = Supplier::all();

        // Ambil filter supplier kalau ada
        $supplierId = $request->get('supplier');

        // Barang di bawah safety stock
        $barangSafety = Barang::when($supplierId, function ($query, $supplierId) {
                return $query->where('id_supplier', $supplierId);
            })
            ->whereColumn('stok', '<', 'safety_stock')
            ->with('satuan', 'supplier')
            ->get();

        // Barang terlaris
        $barangTerlaris = TransaksiPenjualan::select('barang_id', DB::raw('SUM(qty) as total_terjual'))
            ->groupBy('barang_id')
            ->orderByDesc('total_terjual')
            ->with('barang')
            ->limit(5)
            ->get();

        // Kirim semua data ke dashboard
        return view('content.dashboard.index', compact(
            'suppliers',
            'barangSafety',
            'barangTerlaris',
            'supplierId'
        ));
    }

    // ✅ BARANG DI BAWAH SAFETY STOCK (Halaman khusus)
    public function barangDiBawahSafetyStock()
    {
        $barang = Barang::whereColumn('stok', '<', 'safety_stock')
            ->with('supplier', 'satuan')
            ->get();

        return view('content.pages.barang-bawah-safety', compact('barang'));
    }

    // ✅ SUPPLIER SEMUA
    public function semuaSupplier()
    {
        $supplier = Supplier::all();
        return view('content.pages.supplier', compact('supplier'));
    }

    // ✅ LAPORAN
    public function showLaporan()
    {
        return view('content.pages.laporan');
    }

    // ✅ CETAK LAPORAN DATA BARANG
    public function reportDataBarang(Request $request)
    {
        $idSupplier = $request->post('supplier');

        $data = Barang::when($idSupplier, function ($query, $idSupplier) {
                return $query->where('id_supplier', $idSupplier);
            })
            ->with('satuan')
            ->get()
            ->map(function ($barang, $index) {
                return (object)[
                    'no' => $index + 1,
                    'nama_barang' => $barang->nama,
                    'satuan' => $barang->satuan->nama ?? '-',
                    'stok' => $barang->stok,
                    'harga_beli' => $barang->harga_beli,
                    'harga_jual' => $barang->harga_jual,
                ];
            });

        $pdf = PDF::loadView('exports.barang_export', compact('data'));
        return $pdf->download('data-barang.pdf');
    }

    // ✅ CETAK LAPORAN TRANSAKSI PENJUALAN
    public function reportTransaksiPenjualan(Request $request)
    {
        $fromDate = $request->post('from_date');
        $toDate = $request->post('to_date');

        $data = TransaksiPenjualan::whereBetween('created_at', [$fromDate, $toDate])
            ->with('barang', 'user')
            ->get();

        $pdf = PDF::loadView('exports.transaksi_penjualan_export', compact('data'));
        return $pdf->download('transaksi_penjualan.pdf');
    }

    // ✅ CETAK LAPORAN TRANSAKSI PEMBELIAN
    public function reportTransaksiPembelian(Request $request)
    {
        $fromDate = $request->post('from_date');
        $toDate = $request->post('to_date');

        $data = TransaksiPembelian::whereBetween('created_at', [$fromDate, $toDate])
            ->with('barang', 'supplier')
            ->get();

        $pdf = PDF::loadView('exports.transaksi_pembelian_export', compact('data'));
        return $pdf->download('transaksi_pembelian.pdf');
    }
}
