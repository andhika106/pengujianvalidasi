@extends('layouts.commonMaster')

@section('content')
<h1 style="color:red">DEBUG: HALAMAN DATA BARANG</h1>
<div class="container">
  <h4>Data Barang</h4>
  <a href="{{ route('data-barang.create') }}" class="btn btn-primary mb-3">+ Tambah Barang</a>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <table class="table table-striped">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Stok</th>
        <th>Supplier</th>
        <th>Harga Jual</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($data as $barang)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $barang->nama }}</td>
        <td>{{ $barang->stok }}</td>
        <td>{{ $barang->nama_supplier }}</td>
        <td>Rp {{ number_format($barang->harga_jual) }}</td>
        <td>
          <a href="{{ route('data-barang.edit', $barang->id) }}" class="btn btn-warning btn-sm">Edit</a>
          <form action="{{ route('data-barang.destroy', $barang->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin mau hapus barang ini?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Hapus</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
