@extends('layouts.app')

@section('content')
<h1>Daftar Barang</h1>
<a href="{{ route('barang.create') }}">Tambah Barang Baru</a>

@if(session('success'))
    <div style="color:green">{{ session('success') }}</div>
@endif

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>Nama Barang</th>
            <th>Stok</th>
            <th>Safety Stock</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($barangs as $barang)
        <tr @if($barang->is_low_stock) style="background-color:#ffdddd" @endif>
            <td>{{ $barang->name }}</td>
            <td>{{ $barang->stock }}</td>
            <td>{{ $barang->safety_stock }}</td>
            <td>
                @if($barang->is_low_stock)
                    <strong style="color:red">Stok Rendah!</strong>
                @else
                    Aman
                @endif
            </td>
            <td>
                <form action="{{ route('barang.updateStock', $barang->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    <input type="number" name="stock" value="{{ $barang->stock }}" min="0" style="width:60px">
                    <button type="submit">Update Stok</button>
                </form>

                <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus barang ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
