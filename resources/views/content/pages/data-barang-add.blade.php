@extends('layouts.app')

@section('content')
<div class="container">
  <h4>Tambah Barang Baru</h4>

  <form action="{{ route('data-barang.store') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label>Kode Barang</label>
      <input type="text" name="kode_barang" class="form-control" value="{{ $kode }}" readonly>
    </div>

    <div class="mb-3">
      <label>Nama Barang</label>
      <input type="text" name="nama_barang" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Stok</label>
      <input type="number" name="stok_barang" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Supplier</label>
      <select name="supplier" class="form-control">
        @foreach ($supplier as $s)
          <option value="{{ $s->id }}">{{ $s->nama }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label>Satuan</label>
      <select name="satuan" class="form-control">
        @foreach ($satuan as $sat)
          <option value="{{ $sat->id }}">{{ $sat->nama }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label>Harga Beli</label>
      <input type="number" name="harga_beli" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Harga Jual</label>
      <input type="number" name="harga_jual" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Posisi Barang</label>
      <input type="text" name="posisi" class="form-control">
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('data-barang.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
