<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::all();
        return view('dashboard.barang.index', compact('barangs'));
    }

    public function create()
    {
        return view('dashboard.barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'average_daily_demand' => 'required|integer|min:0',
            'lead_time' => 'required|integer|min:0',
            'demand_std_dev' => 'nullable|numeric|min:0'
        ]);

        if(!$request->demand_std_dev){
            $request->merge(['demand_std_dev' => $request->average_daily_demand / 2]);
        }

        Barang::create($request->all());

        return redirect()->route('barang.index')->with('success', 'Barang baru berhasil ditambahkan!');
    }

    public function updateStock(Request $request, $id)
    {
        $request->validate(['stock' => 'required|integer|min:0']);

        $barang = Barang::findOrFail($id);
        $barang->stock = $request->stock;
        $barang->save();

        return redirect()->back()->with('success', 'Stok berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->back()->with('success', 'Barang berhasil dihapus!');
    }
}
